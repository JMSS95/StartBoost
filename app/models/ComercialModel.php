<?php

class ComercialModel {
  private $conn;

  // Configuração centralizada de tabelas comerciais
  private $tableConfig = [
    'compras_artigo' => [
      'table' => 'compras_por_artigo',
      'unique' => ['empresa_id', 'Artigo'],
      'order' => 'TotalCompras DESC'
    ],
    'compras_fornecedor' => [
      'table' => 'compras_por_fornecedor',
      'unique' => ['empresa_id', 'Fornecedor'],
      'order' => 'VolumeLiquidoCompras DESC'
    ],
    'compras_periodo' => [
      'table' => 'compras_por_periodo',
      'unique' => ['empresa_id', 'Mes'],
      'order' => 'Mes DESC'
    ],
    'vendas_artigo' => [
      'table' => 'vendas_por_artigo',
      'unique' => ['empresa_id', 'Artigo'],
      'order' => 'TotalVendas DESC'
    ],
    'vendas_cliente' => [
      'table' => 'vendas_por_cliente',
      'unique' => ['empresa_id', 'Cliente'],
      'order' => 'VolumeLiquidoVendas DESC'
    ],
    'vendas_periodo' => [
      'table' => 'vendas_por_periodo',
      'unique' => ['empresa_id', 'Mes'],
      'order' => 'Mes DESC'
    ]
  ];

  public function __construct($db) {
    $this->conn = $db;
  }

  //Registar log de atividade

private function registarLog($acao, $descricao, $tipo = 'info') {
    // Verifica se há um utilizador autenticado
    // Se não existir 'user_id' na sessão, não há contexto de utilizador para o log — sai da função.
    if (!isset($_SESSION['user_id'])) {
      return;
    }

    // Obtém o ID da empresa associada
    // Usa a empresa atualmente selecionada (contabilista pode mudar de empresa na sessão).
    $empresa_id = $_SESSION['empresa_id'] ?? null;

    // Prepara o comando SQL para inserir o log
    // A tabela 'system_logs' armazena informações sobre ações realizadas no sistema.
    $stmt = $this->conn->prepare("
        INSERT INTO system_logs
        (user_id, empresa_id, acao, descricao, tipo, ip_address, user_agent)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    // Captura o IP e o navegador (user agent)
    // Servem para auditoria e rastreabilidade.
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

    // Associa os parâmetros à query
    // Tipos:
    // i = integer (user_id, empresa_id)
    // s = string (acao, descricao, tipo, ip, user_agent)
    $stmt->bind_param("iisssss",
        $_SESSION['user_id'],  // utilizador que executou a ação
        $empresa_id,           // empresa associada
        $acao,                 // tipo de ação (ex: "upload", "delete", "login")
        $descricao,            // descrição detalhada da ação
        $tipo,                 // categoria de log (info, warning, error, etc.)
        $ip,                   // endereço IP
        $user_agent            // navegador ou cliente utilizado
    );

    // Executa o comando e fecha o statement
    $stmt->execute();
    $stmt->close();
}

private function getData($type, $empresa_id, $id = null) {
  try {
    // Obtém a configuração da tabela
    // Cada tipo ($type) tem uma entrada em $this->tableConfig com:
    // - table → nome da tabela no banco de dados
    // - order → campo para ordenação
    $config = $this->tableConfig[$type];

    // Seleciona todos os registos da empresa indicada.
    $sql = "SELECT * FROM {$config['table']} WHERE empresa_id = ?";
    $params = [$empresa_id];

    // Adiciona filtro por ID (opcional)
    // Caso o parâmetro $id seja fornecido, a busca é filtrada por esse registo.
    if ($id !== null) {
      $sql .= " AND id = ?";
      $params[] = $id;
    }

    // Define a ordenação dos resultados
    $sql .= " ORDER BY {$config['order']}";

    // Prepara a query para execução
    $stmt = $this->conn->prepare($sql);
    if (!$stmt) {
      return ['success' => false, 'message' => 'Erro ao preparar consulta: ' . $this->conn->error];
    }

    // Faz o bind dos parâmetros dinamicamente
    // str_repeat('i', count($params)) → gera a string de tipos (ex: "ii" ou "iii")
    // ...$params → espalha o array como argumentos individuais
    $stmt->bind_param(str_repeat('i', count($params)), ...$params);

    // Executa a query
    $stmt->execute();

    // Obtém o resultado
    $result = $stmt->get_result();
    if (!$result) {
      return ['success' => false, 'message' => 'Erro ao executar consulta: ' . $stmt->error];
    }

    // Retorna os dados como array associativo
    return ['success' => true, 'data' => $result->fetch_all(MYSQLI_ASSOC)];
  } catch (Exception $e) {
    // Captura e retorna exceções inesperadas
    return ['success' => false, 'message' => 'Erro: ' . $e->getMessage()];
  }
}

private function createData($type, $data) {
  // Obtém a configuração da tabela
  // Define as regras (nome da tabela, campos únicos, etc.)
  $config = $this->tableConfig[$type];

  // Verifica duplicados
  // Usa o campo único definido em $config['unique'] para evitar duplicidade de registos
  $unique_field = $config['unique'][1];
  $checkStmt = $this->conn->prepare("SELECT id FROM {$config['table']} WHERE empresa_id = ? AND $unique_field = ?");
  $checkStmt->bind_param("is", $data['empresa_id'], $data[$unique_field]);
  $checkStmt->execute();

  // Se já existir um registo com o mesmo valor, retorna erro
  if ($checkStmt->get_result()->num_rows > 0) {
    return ['success' => false, 'message' => ucfirst($unique_field) . ' já existe para esta empresa'];
  }

  // Prepara o INSERT dinâmico
  // Ignora campos que não devem ser inseridos manualmente
  $skip_fields = ['id', 'created_at', 'updated_at', 'action', 'id_original'];
  $fields = array_filter(array_keys($data), fn($f) => !in_array($f, $skip_fields));

  // Monta a query SQL de forma dinâmica
  // Exemplo: INSERT INTO tabela (empresa_id, nome, valor) VALUES (?, ?, ?)
  $sql = "INSERT INTO {$config['table']} (" . implode(', ', $fields) . ") VALUES (" . str_repeat('?, ', count($fields) - 1) . "?)";
  $stmt = $this->conn->prepare($sql);

  // Define tipos e valores dinamicamente
  $types = '';
  $values = [];
  foreach ($fields as $field) {
    // Usa 'd' (double) para números e 's' (string) para texto
    $types .= is_numeric($data[$field]) ? 'd' : 's';
    $values[] = $data[$field];
  }

  // Faz o bind e executa
  $stmt->bind_param($types, ...$values);

  // Executa e regista no log
  if ($stmt->execute()) {
    $insert_id = $this->conn->insert_id;
    $this->registarLog('registro', "Novo registo na tabela {$config['table']} (ID: $insert_id)", 'registro');
    return ['success' => true, 'message' => 'Registo criado com sucesso', 'id' => $insert_id];
  }

  //  Caso falhe
  return ['success' => false, 'message' => 'Erro ao criar registo'];
}

// Função privada para atualizar um registro em uma tabela específica
private function updateData($type, $id, $data) {

  // Obtém a configuração da tabela de acordo com o tipo informado
  $config = $this->tableConfig[$type];

  // Define os campos que NÃO devem ser atualizados
  $skip_fields = ['id', 'empresa_id', 'created_at', 'updated_at', 'action', 'id_original'];

  // Filtra os campos do array $data, removendo os que estão na lista de exclusão
  $fields = array_filter(array_keys($data), fn($f) => !in_array($f, $skip_fields));

  // Cria a cláusula SET para o SQL, com placeholders (?) para cada campo
  // Também adiciona a atualização automática do campo 'updated_at' com o timestamp atual
  $set_clause = implode(' = ?, ', $fields) . ' = ?, updated_at = CURRENT_TIMESTAMP';

  // Monta a query SQL completa para atualização do registro
  $sql = "UPDATE {$config['table']} SET $set_clause WHERE id = ? AND empresa_id = ?";

  // Prepara a query para evitar SQL injection
  $stmt = $this->conn->prepare($sql);

  // Inicializa as variáveis que armazenarão os tipos e os valores dos parâmetros
  $types = '';
  $values = [];

  // Percorre cada campo a ser atualizado
  foreach ($fields as $field) {
    // Define o tipo de dado para o bind_param ('d' = numérico, 's' = string)
    $types .= is_numeric($data[$field]) ? 'd' : 's';

    // Adiciona o valor do campo ao array de parâmetros
    $values[] = $data[$field];
  }

  // Adiciona os tipos 'i' (inteiro) para os campos id e empresa_id no WHERE
  $types .= 'ii';
  // Adiciona o ID do registro e o ID da empresa ao final da lista de parâmetros
  $values[] = $id;
  $values[] = $data['empresa_id'];

  // Faz o binding (associação) dos tipos e valores à query preparada
  $stmt->bind_param($types, ...$values);

  // Executa a query e verifica se algum registro foi realmente atualizado
  if ($stmt->execute() && $stmt->affected_rows > 0) {
    // Registra no log que o registro foi atualizado com sucesso
    $this->registarLog('update', "Registo atualizado na tabela {$config['table']} (ID: $id)", 'edit');

    // Retorna uma resposta de sucesso
    return ['success' => true, 'message' => 'Registo atualizado com sucesso'];
  }

  // Caso nenhum registro tenha sido alterado ou tenha ocorrido erro, retorna erro
  return ['success' => false, 'message' => 'Erro ao atualizar registo'];
}

    private function deleteData($type, $id, $empresa_id) {
      $config = $this->tableConfig[$type];
      $stmt = $this->conn->prepare("DELETE FROM {$config['table']} WHERE id = ? AND empresa_id = ?");
      $stmt->bind_param("ii", $id, $empresa_id);

      if ($stmt->execute() && $stmt->affected_rows > 0) {
        $this->registarLog('delete', "Registo eliminado da tabela {$config['table']} (ID: $id)", 'delete');
        return ['success' => true, 'message' => 'Registo eliminado com sucesso'];
      }

      return ['success' => false, 'message' => 'Erro ao eliminar registo'];
    }

  // Função privada para eliminar múltiplos registros de uma tabela, conforme o tipo e empresa
private function deleteMultiple($type, $empresa_id, $ids) {

  // Se o array de IDs estiver vazio, retorna uma resposta indicando erro
  if (empty($ids)) {
    return ['success' => false, 'message' => 'Nenhum ID fornecido', 'deleted' => 0];
  }

  // Obtém a configuração da tabela com base no tipo (ex: nome da tabela, etc.)
  $config = $this->tableConfig[$type];

  // Inicia uma transação no banco de dados
  $this->conn->begin_transaction();

  try {
    // Cria uma lista de placeholders (?) igual ao número de IDs
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    // Monta a query SQL para deletar os registros com empresa_id e IDs especificados
    $sql = "DELETE FROM {$config['table']} WHERE empresa_id = ? AND id IN ($placeholders)";

    // Prepara a query para execução (evita SQL Injection)
    $stmt = $this->conn->prepare($sql);

    // Define o tipo dos parâmetros ('i' = integer).
    // O primeiro 'i' é para empresa_id e o restante para os IDs.
    $types = 'i' . str_repeat('i', count($ids));

    // Cria um array com o empresa_id seguido dos IDs a eliminar
    $params = array_merge([$empresa_id], $ids);

    // Associa os parâmetros à query preparada (usa operador spread ...)
    $stmt->bind_param($types, ...$params);

    // Executa a query
    $stmt->execute();

    // Obtém o número de registros afetados (deletados)
    $deleted = $stmt->affected_rows;

    // Fecha o statement para liberar recursos
    $stmt->close();

    // Se algum registro foi eliminado, registra um log
    if ($deleted > 0) {
      // Mostra apenas os primeiros 5 IDs no log (caso haja muitos)
      $idsList = implode(', ', array_slice($ids, 0, 5)) . (count($ids) > 5 ? '...' : '');

      // Registra uma mensagem de log com detalhes da exclusão em lote
      $this->registarLog('delete', "Eliminação em lote - Tabela: {$config['table']} - $deleted registo(s) - IDs: $idsList", 'delete');
    }

    // Confirma a transação (efetiva as alterações no banco)
    $this->conn->commit();

    // Retorna uma resposta de sucesso com o número de registros deletados
    return ['success' => true, 'deleted' => $deleted, 'message' => "$deleted registo(s) eliminado(s) com sucesso"];

  } catch (Exception $e) {
    // Em caso de erro, reverte todas as operações feitas na transação
    $this->conn->rollback();

    // Retorna uma resposta de erro com a mensagem da exceção
    return ['success' => false, 'message' => 'Erro ao eliminar: ' . $e->getMessage(), 'deleted' => 0];
  }
}

  // ========== COMPRAS ARTIGO ==========

  public function getComprasArtigo($empresa_id, $id = null) {
    return $this->getData('compras_artigo', $empresa_id, $id);
  }

  public function createCompraArtigo($data) {
    return $this->createData('compras_artigo', $data);
  }

  public function updateCompraArtigo($id, $data) {
    return $this->updateData('compras_artigo', $id, $data);
  }

  public function deleteCompraArtigo($id, $empresa_id) {
    return $this->deleteData('compras_artigo', $id, $empresa_id);
  }

  public function deleteMultipleComprasArtigo($empresa_id, $ids) {
    return $this->deleteMultiple('compras_artigo', $empresa_id, $ids);
  }

  public function getComprasFornecedor($empresa_id, $id = null) {
    return $this->getData('compras_fornecedor', $empresa_id, $id);
  }

  public function createCompraFornecedor($data) {
    return $this->createData('compras_fornecedor', $data);
  }

  public function updateCompraFornecedor($id, $data) {
    return $this->updateData('compras_fornecedor', $id, $data);
  }

  public function deleteCompraFornecedor($id, $empresa_id) {
    return $this->deleteData('compras_fornecedor', $id, $empresa_id);
  }

  public function deleteMultipleComprasFornecedor($empresa_id, $ids) {
    return $this->deleteMultiple('compras_fornecedor', $empresa_id, $ids);
  }

  public function getComprasPeriodo($empresa_id, $id = null) {
    return $this->getData('compras_periodo', $empresa_id, $id);
  }

  public function createCompraPeriodo($data) {
    return $this->createData('compras_periodo', $data);
  }

  public function updateCompraPeriodo($id, $data) {
    return $this->updateData('compras_periodo', $id, $data);
  }

  public function deleteCompraPeriodo($id, $empresa_id) {
    return $this->deleteData('compras_periodo', $id, $empresa_id);
  }

  public function deleteMultipleComprasPeriodo($empresa_id, $ids) {
    return $this->deleteMultiple('compras_periodo', $empresa_id, $ids);
  }

  public function getVendasArtigo($empresa_id, $id = null) {
    return $this->getData('vendas_artigo', $empresa_id, $id);
  }

  public function createVendaArtigo($data) {
    return $this->createData('vendas_artigo', $data);
  }

  public function updateVendaArtigo($id, $data) {
    return $this->updateData('vendas_artigo', $id, $data);
  }

  public function deleteVendaArtigo($id, $empresa_id) {
    return $this->deleteData('vendas_artigo', $id, $empresa_id);
  }

  public function deleteMultipleVendasArtigo($empresa_id, $ids) {
    return $this->deleteMultiple('vendas_artigo', $empresa_id, $ids);
  }

  public function getVendasCliente($empresa_id, $id = null) {
    return $this->getData('vendas_cliente', $empresa_id, $id);
  }

  public function createVendaCliente($data) {
    return $this->createData('vendas_cliente', $data);
  }

  public function updateVendaCliente($id, $data) {
    return $this->updateData('vendas_cliente', $id, $data);
  }

  public function deleteVendaCliente($id, $empresa_id) {
    return $this->deleteData('vendas_cliente', $id, $empresa_id);
  }

  public function deleteMultipleVendasCliente($empresa_id, $ids) {
    return $this->deleteMultiple('vendas_cliente', $empresa_id, $ids);
  }

  public function getVendasPeriodo($empresa_id, $id = null) {
    return $this->getData('vendas_periodo', $empresa_id, $id);
  }

  public function createVendaPeriodo($data) {
    return $this->createData('vendas_periodo', $data);
  }

  public function updateVendaPeriodo($id, $data) {
    return $this->updateData('vendas_periodo', $id, $data);
  }

  public function deleteVendaPeriodo($id, $empresa_id) {
    return $this->deleteData('vendas_periodo', $id, $empresa_id);
  }

  public function deleteMultipleVendasPeriodo($empresa_id, $ids) {
    return $this->deleteMultiple('vendas_periodo', $empresa_id, $ids);
  }
}
