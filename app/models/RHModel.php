<?php

require_once __DIR__ . '/../config/connection.php';

class RHModel {

  private $conn;
  private $rhConfig;

  public function __construct($conn) {
    $this->conn = $conn;
    $this->initConfig();
  }

  private function initConfig() {
    $this->rhConfig = [
      'colaboradores' => [
        'table' => 'colaboradores',
        'primary_key' => 'contrato',
        'required' => ['empresa_id', 'contrato', 'colaborador'],
        'unique_check' => true,
        'order_by' => 'data_admissao DESC, colaborador ASC'
      ],
      'vencimentos' => [
        'table' => 'mapa_vencimentos',
        'primary_key' => 'id',
        'required' => ['empresa_id', 'periodo', 'contrato'],
        'unique_check' => false,
        'order_by' => 'periodo DESC, contrato ASC'
      ],
      'processamentos' => [
        'table' => 'processamentos',
        'primary_key' => 'id',
        'required' => ['empresa_id', 'periodo', 'contrato'],
        'unique_check' => false,
        'order_by' => 'periodo DESC, contrato ASC'
      ]
    ];
  }

private function registarLog($acao, $descricao, $tipo = 'info') {
    // Se não existir utilizador na sessão, não registra o log ---
    if (!isset($_SESSION['user_id'])) return;

    // Prepara a query SQL para inserir um novo registo na tabela de logs
    // utilizador, empresa, ação, descrição, tipo, IP e agente de navegação
    $stmt = $this->conn->prepare("
        INSERT INTO system_logs (user_id, empresa_id, acao, descricao, tipo, ip_address, user_agent)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    // Obtém o ID da empresa ativa na sessão
    $empresa_id = $_SESSION['empresa_id'] ?? null;

    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';


    $stmt->bind_param(
        "iisssss",
        $_SESSION['user_id'],
        $empresa_id,
        $acao,
        $descricao,
        $tipo,
        $ip,
        $user_agent
    );

    // Executa o INSERT
    $stmt->execute();

    // Fecha o statement
    $stmt->close();
}

private function getData($entity, $empresa_id = null, $key_value = null) {
    // Verifica se a entidade passada existe na configuração
    if (!isset($this->rhConfig[$entity])) return [];

    // Obtém a configuração específica da entidade
    $config = $this->rhConfig[$entity];

    // "1=1" é usado para facilitar a adição condicional de WHEREs
    $sql = "SELECT * FROM {$config['table']} WHERE 1=1";

    // Inicializa arrays para parâmetros e tipos
    $params = [];  // Valores a passar no bind_param()
    $types = "";   // Tipos correspondentes (i = inteiro, s = string)

    //  Filtro por empresa
    // Se o ID da empresa for fornecido, adiciona condição WHERE empresa_id = ?
    if ($empresa_id) {
        $sql .= " AND empresa_id = ?";
        $params[] = $empresa_id;
        $types .= "i"; // empresa_id é sempre inteiro
    }

    //  Filtro por chave primária (ID ou outro campo configurado)
    // Permite buscar um registo específico
    if ($key_value) {
        $sql .= " AND {$config['primary_key']} = ?";
        $params[] = $key_value;
        // Define o tipo com base na chave primária
        // se chave for 'id' → inteiro, senão → string
        $types .= ($config['primary_key'] === 'id') ? "i" : "s";
    }

    // Define a ordenação dos resultados
    // Baseado no campo configurado em 'order_by' (por exemplo: nome, data, id, etc.)
    $sql .= " ORDER BY {$config['order_by']}";

    // Executa a query
    if (!empty($params)) {
        // Se há parâmetros, usa prepared statement (mais seguro)
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    } else {
        // Se não há filtros, executa diretamente (não há risco de SQL injection)
        $result = $this->conn->query($sql);
        $data = $result->fetch_all(MYSQLI_ASSOC);
    }

    // Retorna os dados como array associativo
    return $data;
}


 private function createData($entity, $data) {
    // Verifica se a entidade existe na configuração global
    // Se não estiver definida em $this->rhConfig, retorna erro
    if (!isset($this->rhConfig[$entity]))
        return ['success' => false, 'message' => 'Entidade inválida'];

    // Carrega a configuração específica da entidade
    // Exemplo:
    // $config = [
    //   'table' => 'colaboradores',
    //   'primary_key' => 'id',
    //   'required' => ['empresa_id', 'nome', 'contrato'],
    //   'unique_check' => true
    // ]
    $config = $this->rhConfig[$entity];

    // Validação dos campos obrigatórios
    // Verifica se todos os campos definidos como 'required' foram preenchidos
    foreach ($config['required'] as $field) {
        if (empty($data[$field])) {
            return ['success' => false, 'message' => "Campo obrigatório: $field"];
        }
    }

    // Verificação de duplicidade (unique_check)
    // Se a configuração da entidade exigir que o campo chave primária seja único,
    // verifica se já existe um registo com o mesmo valor.
    if ($config['unique_check']) {
        $stmt = $this->conn->prepare("
            SELECT id FROM {$config['table']}
            WHERE empresa_id = ? AND {$config['primary_key']} = ?
        ");
        // O primeiro parâmetro é inteiro (empresa_id), o segundo é string
        $stmt->bind_param("is", $data['empresa_id'], $data[$config['primary_key']]);
        $stmt->execute();

        // Se já existir um registo, retorna erro
        if ($stmt->get_result()->num_rows > 0) {
            $stmt->close();
            return ['success' => false, 'message' => "{$config['primary_key']} já existe"];
        }

        $stmt->close();
    }

    // Montagem dinâmica da query
    // Obtém os nomes das colunas
    $columns = array_keys($data);

    // Cria placeholders de interrogação (?, ?, ?, ...)
    $placeholders = implode(',', array_fill(0, count($data), '?'));

    // Define os tipos dos parâmetros
    $types = str_repeat('s', count($data));

    // Obtém os valores reais a inserir
    $values = array_values($data);

    // Monta a query final
    $sql = "INSERT INTO {$config['table']} (" . implode(',', $columns) . ") VALUES ($placeholders)";

    // Prepara, vincula e executa o statement
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param($types, ...$values);
    $success = $stmt->execute();
    $insert_id = $this->conn->insert_id; // ID do novo registo (se a tabela tiver auto_increment)
    $stmt->close();

    // Regista log se a inserção for bem-sucedida
    if ($success) {
        $this->registarLog('registro', "Novo registo: {$config['table']}", 'registro');
        return ['success' => true, 'message' => 'Registo criado', 'id' => $insert_id];
    }

    //  Caso contrário, retorna erro genérico
    return ['success' => false, 'message' => 'Erro ao criar registo'];
}

 private function updateData($entity, $key_value, $data, $original_key_value = null) {
    // Verifica se a entidade existe na configuração global
    if (!isset($this->rhConfig[$entity]))
        return ['success' => false, 'message' => 'Entidade inválida'];

    // Valida se empresa_id está presente
    // Todas as operações são sempre dentro do contexto de uma empresa
    if (empty($data['empresa_id']))
        return ['success' => false, 'message' => 'empresa_id obrigatório'];

    // Carrega a configuração da entidade (tabela, chave primária, etc.)
    $config = $this->rhConfig[$entity];
    $empresa_id = $data['empresa_id'];

    // Verificação de duplicidade (caso a chave primária tenha sido alterada)
    // Só entra aqui se a entidade tiver 'unique_check' e a chave primária tiver sido modificada
    if ($config['unique_check'] && $original_key_value && $key_value !== $original_key_value) {
        $stmt = $this->conn->prepare("
            SELECT id FROM {$config['table']}
            WHERE empresa_id = ? AND {$config['primary_key']} = ?
        ");
        $stmt->bind_param("is", $empresa_id, $key_value);
        $stmt->execute();

        // Se já existir um registo com o mesmo valor de chave primária, bloqueia
        if ($stmt->get_result()->num_rows > 0) {
            $stmt->close();
            return ['success' => false, 'message' => "{$config['primary_key']} já existe"];
        }

        $stmt->close();
    }

    // Monta dinamicamente o SET do UPDATE
    $sets = [];   // lista de "campo = ?"
    $values = [];  // lista de valores correspondentes

    // Alguns campos devem ser ignorados no update
    $skip_fields = ['empresa_id', 'contrato_original', 'id_original'];

    foreach ($data as $field => $value) {
        // Ignora campos que não devem ser atualizados
        if (in_array($field, $skip_fields)) continue;

        // Adiciona o campo e o valor à query
        $sets[] = "$field = ?";
        $values[] = $value;
    }

    // Define qual valor será usado no WHERE
    $where_key = $original_key_value ?? $key_value;

    // Define tipo do primary key: inteiro ('i') ou string ('s')
    $pk_type = ($config['primary_key'] === 'id') ? 'i' : 's';

    $sql = "
        UPDATE {$config['table']}
        SET " . implode(',', $sets) . "
        WHERE empresa_id = ? AND {$config['primary_key']} = ?
    ";

    // Define os tipos de dados dos parâmetros
    // seguidos por 'i' (empresa_id) e tipo da chave primária.
    $types = str_repeat('s', count($values)) . 'i' . $pk_type;

    // Adiciona os parâmetros ao array final na ordem correta
    $values[] = $empresa_id;
    $values[] = $where_key;

    // Executa a query preparada
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param($types, ...$values);
    $success = $stmt->execute();
    $affected = $stmt->affected_rows;
    $stmt->close();

    // Regista o log se houve sucesso e alguma linha foi alterada
    if ($success && $affected > 0) {
        $this->registarLog('update', "Atualizado: {$config['table']}", 'edit');
        return ['success' => true, 'message' => 'Registo atualizado'];
    }

    return [
        'success' => false,
        'message' => $affected === 0
            ? 'Nenhuma alteração'
            : 'Erro ao atualizar'
    ];
}


private function deleteData($entity, $empresa_id, $key_value) {
    // Verifica se a entidade é válida
    // Confirma se existe configuração da entidade em $this->rhConfig
    if (!isset($this->rhConfig[$entity]))
        return ['success' => false, 'message' => 'Entidade inválida'];

    // Obtém configuração da entidade
    // Aqui são definidos nome da tabela, chave primária, etc.
    $config = $this->rhConfig[$entity];

    // Define tipo da chave primária
    // Caso seja "id", assume inteiro ('i'); caso contrário, string ('s')
    $pk_type = ($config['primary_key'] === 'id') ? 'i' : 's';

    // Prepara a query de eliminação
    // Garante que o DELETE é sempre restrito à empresa e à chave primária
    $stmt = $this->conn->prepare("
        DELETE FROM {$config['table']}
        WHERE empresa_id = ?
        AND {$config['primary_key']} = ?
    ");

    // Faz o bind seguro dos parâmetros
    // Usa prepared statement para evitar SQL Injection
    $stmt->bind_param("i$pk_type", $empresa_id, $key_value);

    $stmt->execute();
    $affected = $stmt->affected_rows; // número de registos eliminados
    $stmt->close();

    // Se eliminou pelo menos 1 registo, regista log
    if ($affected > 0) {
        $this->registarLog('delete', "Eliminado: {$config['table']}", 'delete');
        return ['success' => true, 'message' => 'Registo eliminado'];
    }

    return ['success' => false, 'message' => 'Registo não encontrado'];
}

// Função privada para eliminar múltiplos registos de uma entidade específica (RH, etc.)
private function deleteMultipleData($entity, $empresa_id, $keys) {

    // Validação inicial
    // Verifica se a entidade existe na configuração do módulo de RH
    if (!isset($this->rhConfig[$entity]))
        return ['success' => false, 'message' => 'Entidade inválida'];

    // Garante que o parâmetro $keys é um array não vazio
    if (!is_array($keys) || empty($keys))
        return ['success' => false, 'message' => 'Array vazio'];

    // Obtém a configuração da entidade (nome da tabela, primary key, etc.)
    $config = $this->rhConfig[$entity];

    // Inicia uma transação para garantir consistência (tudo ou nada)
    $this->conn->begin_transaction();

    try {

        // Cria uma sequência de placeholders (?, ?, ?, ...) para o IN()
        $placeholders = implode(',', array_fill(0, count($keys), '?'));

        // Monta o comando SQL com a tabela e a chave primária configuradas dinamicamente
        $sql = "DELETE FROM {$config['table']}
                WHERE empresa_id = ?
                AND {$config['primary_key']} IN ($placeholders)";

        // Define o tipo do parâmetro da chave primária (numérico = 'i', texto = 's')
        $pk_type = ($config['primary_key'] === 'id') ? 'i' : 's';

        // Prepara a query SQL para execução segura
        $stmt = $this->conn->prepare($sql);

        // Define os tipos de dados para bind_param:
        // Primeiro 'i' para empresa_id, seguido por N vezes o tipo da primary key
        $types = "i" . str_repeat($pk_type, count($keys));

        // Junta o ID da empresa com as chaves a eliminar
        $params = array_merge([$empresa_id], $keys);

        // Faz o bind seguro dos parâmetros à query
        $stmt->bind_param($types, ...$params);

        // Executa o DELETE
        $stmt->execute();

        // Conta quantas linhas foram afetadas (eliminadas)
        $affected = $stmt->affected_rows;

        // Fecha o statement
        $stmt->close();

        // Log da operação
        if ($affected > 0) {
            // Cria uma string resumida com até 5 IDs para o log
            $keysList = implode(', ', array_slice($keys, 0, 5)) . (count($keys) > 5 ? '...' : '');

            // Registra a ação no sistema de logs
            $this->registarLog(
                'delete',
                "Eliminação em lote - Tabela: {$config['table']} - $affected registo(s) - {$config['primary_key']}: $keysList",
                'delete'
            );
        }

        $this->conn->commit();

        // Retorna sucesso com contagem de registros eliminados
        return [
            'success' => true,
            'deleted' => $affected,
            'message' => "$affected registo(s) eliminado(s) com sucesso"
        ];

    } catch (Exception $e) {
        // Em caso de erro desfaz a transação para evitar inconsistências
        $this->conn->rollback();

        // Retorna erro com mensagem detalhada
        return [
            'success' => false,
            'message' => 'Erro: ' . $e->getMessage(),
            'deleted' => 0
        ];
    }
}


  // API Pública
  public function getColaboradores($empresa_id = null, $contrato = null) {
    return $this->getData('colaboradores', $empresa_id, $contrato);
  }

  public function createColaborador($data) {
    return $this->createData('colaboradores', $data);
  }

  public function updateColaborador($contrato_original, $data) {
    return $this->updateData('colaboradores', $data['contrato'] ?? $contrato_original, $data, $contrato_original);
  }

  public function deleteColaborador($empresa_id, $contrato) {
    return $this->deleteData('colaboradores', $empresa_id, $contrato);
  }

  public function deleteMultipleColaboradores($empresa_id, $contratos) {
    return $this->deleteMultipleData('colaboradores', $empresa_id, $contratos);
  }

  public function getVencimentos($empresa_id = null, $id = null) {
    return $this->getData('vencimentos', $empresa_id, $id);
  }

  public function createVencimento($data) {
    return $this->createData('vencimentos', $data);
  }

  public function updateVencimento($id, $data) {
    return $this->updateData('vencimentos', $id, $data);
  }

  public function deleteVencimento($id, $empresa_id) {
    return $this->deleteData('vencimentos', $empresa_id, $id);
  }

  public function deleteMultipleVencimentos($empresa_id, $ids) {
    return $this->deleteMultipleData('vencimentos', $empresa_id, $ids);
  }

  public function getProcessamentos($empresa_id = null, $id = null) {
    return $this->getData('processamentos', $empresa_id, $id);
  }

  public function createProcessamento($data) {
    return $this->createData('processamentos', $data);
  }

  public function updateProcessamento($id, $data) {
    return $this->updateData('processamentos', $id, $data);
  }

  public function deleteProcessamento($id, $empresa_id) {
    return $this->deleteData('processamentos', $empresa_id, $id);
  }

  public function deleteMultipleProcessamentos($empresa_id, $ids) {
    return $this->deleteMultipleData('processamentos', $empresa_id, $ids);
  }
}
