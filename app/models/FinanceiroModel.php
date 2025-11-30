<?php

require_once __DIR__ . '/../config/connection.php';

Class FinanceiroModel {

  private $conn;

  // Configuração das tabelas financeiras
  private $tableConfig = [
    'balancete' => [
      'table' => 'balancete',
      'ano_field' => 'periodo',
      'ano_extract' => 'SUBSTRING(periodo, 1, 4)'
    ],
    'balanco' => [
      'table' => 'balanco',
      'ano_field' => 'exercicio_atual',
      'ano_extract' => 'exercicio_atual'
    ],
    'demonstracao_resultados' => [
      'table' => 'demonstracao_resultados',
      'ano_field' => 'exercicio_atual',
      'ano_extract' => 'exercicio_atual'
    ]
  ];

  public function __construct($conn) {
    $this->conn = $conn;
  }

  //Registar log de atividade

// Função responsável por registar logs de ações do utilizador no sistema
private function registarLog($acao, $descricao, $tipo = 'info') {

    // Validação da sessão
    if (!isset($_SESSION['user_id'])) {
        return;
    }

    // Obtém o ID da empresa associada à sessão atual (pode ser a empresa selecionada pelo contabilista)
    $empresa_id = $_SESSION['empresa_id'] ?? null;

    // Insere um novo registo na tabela system_logs
    $stmt = $this->conn->prepare("
        INSERT INTO system_logs
        (user_id, empresa_id, acao, descricao, tipo, ip_address, user_agent)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    // Endereço IP do utilizador (ou 'unknown' se não disponível)
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    // Agente do utilizador (informações do navegador / dispositivo)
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

    $stmt->execute();

    $stmt->close();
}


// Função privada para obter dados de uma tabela configurada dinamicamente
private function getData($tipo, $empresa_id = null, $ano = null) {

    // Verifica se o tipo solicitado existe na configuração das tabelas
    if (!isset($this->tableConfig[$tipo])) {
        return []; // Tipo desconhecido → retorna vazio
    }

    // Obtém as configurações específicas do tipo (tabela, campo de ano, etc.)
    $config = $this->tableConfig[$tipo];

    // Base da query (WHERE 1=1 permite concatenar filtros facilmente)
    $sql = "SELECT * FROM {$config['table']} WHERE 1=1";

    // Inicializa arrays para parâmetros dinâmicos
    $params = [];
    $types = "";

    // Se foi passado um ID de empresa, adiciona-o à query
    if ($empresa_id) {
        $sql .= " AND empresa_id = ?";
        $params[] = $empresa_id;
        $types .= "i"; // tipo inteiro
    }

    // Filtro: ano
    if ($ano) {
        // O tipo "balancete" armazena o período como "YYYY-MM" e usa LIKE
        if ($tipo === 'balancete') {
            $sql .= " AND {$config['ano_field']} LIKE ?";
            $params[] = $ano . "%"; // exemplo: '2024%'
        } else {
            // Para os outros tipos, filtra pelo ano exato
            $sql .= " AND {$config['ano_field']} = ?";
            $params[] = $ano;
        }
        $types .= "s"; // tipo string
    }

    // Cada tipo de dado tem sua forma ideal de ordenação
    if ($tipo === 'balancete') {
        // Balancete → ordenar por período (decrescente) e conta (ascendente)
        $sql .= " ORDER BY periodo DESC, conta ASC";
    } else {
        // Demais tipos → ordenar pelo campo de ano (decrescente)
        $sql .= " ORDER BY {$config['ano_field']} DESC";
    }

    if (!empty($params)) {
        // Caso haja filtros, usa prepared statement (segurança contra SQL injection)
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        // Converte todas as linhas para um array associativo
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    } else {
        // Caso não haja parâmetros, executa a query diretamente
        $result = $this->conn->query($sql);
        $data = $result->fetch_all(MYSQLI_ASSOC);
    }

    // Retorna o array com os dados obtidos
    return $data;
}

  /* Método genérico para obter anos distintos */

private function getAnosGenericos($tipo) {
    // Verifica se o tipo existe na configuração
    // Cada tipo (ex: 'balancete', 'mapa_vencimentos', etc.) deve estar definido em $this->tableConfig
    // Caso contrário, retorna um array vazio
    if (!isset($this->tableConfig[$tipo])) {
      return [];
    }

    // Obtém a configuração da tabela correspondente
    // Inclui nome da tabela, coluna de extração de ano, etc.
    $config = $this->tableConfig[$tipo];

    // Monta a query SQL
    // DISTINCT garante que cada ano aparece apenas uma vez
    // {$config['ano_extract']} é a expressão usada para extrair o ano (ex: "LEFT(periodo, 4)" ou "ano")
    // Filtra apenas registos da empresa ativa
    $sql = "SELECT DISTINCT {$config['ano_extract']} as ano
            FROM {$config['table']}
            WHERE empresa_id = ?
            ORDER BY ano DESC";

    // Obtém o ID da empresa da sessão
    // O ID da empresa selecionada atualmente (por contabilista ou utilizador)
    $empresa_id = $_SESSION['empresa_id'] ?? 0;

    // Prepara a query de forma segura
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $empresa_id); // evita SQL injection

    $stmt->execute();
    $result = $stmt->get_result();

    // Cria um array de anos distintos
    $anos = [];
    while ($row = $result->fetch_assoc()) {
      $anos[] = $row['ano'];
    }

    // Fecha o statement e devolve o array
    $stmt->close();
    return $anos;
}

  //Método genérico para eliminar por ID
private function deleteById($tipo, $id) {
    // Verifica se o tipo existe na configuração
    // Garante que o tipo recebido corresponde a uma entrada válida em $this->tableConfig
    // Se não estiver configurado, retorna erro
    if (!isset($this->tableConfig[$tipo])) {
      return ['success' => false, 'message' => 'Tipo inválido'];
    }

    // Obtém as configurações da tabela ---
    // Inclui nome da tabela, campos específicos, etc.
    $config = $this->tableConfig[$tipo];

    // Prepara a query DELETE
    // Elimina um único registo com base no ID
    $stmt = $this->conn->prepare("DELETE FROM {$config['table']} WHERE id = ?");
    $stmt->bind_param("i", $id); // 'i' = integer

    // Executa a query
    $stmt->execute();

    // Guarda quantos registos foram afetados (eliminados)
    $affected = $stmt->affected_rows;

    // Fecha o statement
    $stmt->close();

    // Se algo foi eliminado, regista log
    if ($affected > 0) {
      $this->registarLog(
        'delete', // tipo de ação
        "Registo eliminado da tabela {$config['table']} (ID: $id)", // descrição
        'delete' // categoria do log
      );
    }

    // Retorna resultado da operação
    // Se afetou pelo menos um registo, sucesso = true; caso contrário, false.
    return [
      'success' => $affected > 0,
      'message' => $affected > 0
          ? 'Registo eliminado com sucesso'
          : 'Registo não encontrado'
    ];
}

  private function deleteByAno($tipo, $empresa_id, $ano) {
    // Verifica se o tipo é válido
    // Garante que o tipo (ex: 'balancete', 'balanco', 'dr') está configurado em $this->tableConfig.
    if (!isset($this->tableConfig[$tipo])) {
      return ['success' => false, 'message' => 'Tipo inválido'];
    }

    // Obtém as configurações da tabela
    // Contém o nome da tabela e o campo correspondente ao ano.
    $config = $this->tableConfig[$tipo];

    // Monta a query consoante o tipo
    // 'balancete' tem um campo 'periodo' no formato YYYY-MM,
    // por isso é necessário usar LIKE para abranger todos os meses desse ano.
    if ($tipo === 'balancete') {
      // Cria a query DELETE com LIKE (para todos os períodos que começam com o ano)
      $stmt = $this->conn->prepare("
          DELETE FROM {$config['table']}
          WHERE empresa_id = ?
          AND {$config['ano_field']} LIKE ?
      ");

      // Monta o valor a comparar: '2024%' por exemplo
      $periodo_like = $ano . "%";

      // Faz bind dos parâmetros (empresa_id como inteiro, ano como string)
      $stmt->bind_param("is", $empresa_id, $periodo_like);
    }
    else {
      // Outras tabelas (Balanço, DR, etc.) usam igualdade direta
      $stmt = $this->conn->prepare("
          DELETE FROM {$config['table']}
          WHERE empresa_id = ?
          AND {$config['ano_field']} = ?
      ");
      $stmt->bind_param("is", $empresa_id, $ano);
    }

    // Executa a query
    $stmt->execute();

    // Conta quantos registos foram eliminados
    $affected = $stmt->affected_rows;

    // Fecha o statement
    $stmt->close();

    // Regista log se houve eliminação
    if ($affected > 0) {
      $this->registarLog(
        'delete',
        "Eliminados $affected registo(s) da tabela {$config['table']} (Ano: $ano)",
        'delete'
      );
    }

    // -Retorna o resultado
    // Inclui número de registos eliminados e mensagem descritiva.
    return [
      'success' => $affected > 0,
      'message' => $affected > 0
          ? "$affected registo(s) eliminado(s) com sucesso"
          : "Nenhum registo encontrado para o ano $ano",
      'deleted' => $affected
    ];
}

  // BALANCETE

  public function getBalancete($empresa_id = null, $ano = null) {
      return $this->getData('balancete', $empresa_id, $ano);
  }

  public function getAnosBalancete($empresa_id = null) {
      return $this->getAnosGenericos('balancete');
  }

  public function deleteBalanceteByAno($empresa_id, $ano) {
      return $this->deleteByAno('balancete', $empresa_id, $ano);
  }

  //  BALANÇO

  public function getBalanco($empresa_id = null, $ano = null) {
      return $this->getData('balanco', $empresa_id, $ano);
  }

  public function getAnosBalanco($empresa_id = null) {
      return $this->getAnosGenericos('balanco');
  }

  public function createBalanco($data) {
      $empresa_id = $data['empresa_id'] ?? 0;
      $user_id = $data['user_id'] ?? 0;

      if (!$empresa_id || !$user_id) {
        return [
          "success" => false,
          "message" => "Empresa ID e User ID são obrigatórios"
        ];
      }

      $stmt = $this->conn->prepare("INSERT INTO balanco (
        empresa_id, user_id, exercicio_atual, exercicio_anterior,
        ativo_nao_corrente_aft_atual, ativo_nao_corrente_aft_anterior,
        ativo_nao_corrente_ai_atual, ativo_nao_corrente_ai_anterior,
        ativo_corrente_clientes_atual, ativo_corrente_clientes_anterior,
        ativo_corrente_estado_atual, ativo_corrente_estado_anterior,
        ativo_corrente_diferimentos_atual, ativo_corrente_diferimentos_anterior,
        ativo_corrente_caixa_depositos_atual, ativo_corrente_caixa_depositos_anterior,
        capital_proprio_capital_realizado_atual, capital_proprio_capital_realizado_anterior,
        capital_proprio_resultado_liquido_periodo_atual, capital_proprio_resultado_liquido_periodo_anterior,
        passivo_nao_corrente_financiamentos_obtidos_atual, passivo_nao_corrente_financiamentos_obtidos_anterior,
        passivo_corrente_fornecedores_atual, passivo_corrente_fornecedores_anterior,
        ficheiro_pdf
      ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

      $exercicio_atual = $data['exercicio_atual'];
      $exercicio_anterior = $data['exercicio_anterior'];
      $aft_atual = $data['ativo_nao_corrente_aft_atual'] ?? 0;
      $aft_anterior = $data['ativo_nao_corrente_aft_anterior'] ?? 0;
      $ai_atual = $data['ativo_nao_corrente_ai_atual'] ?? 0;
      $ai_anterior = $data['ativo_nao_corrente_ai_anterior'] ?? 0;
      $clientes_atual = $data['ativo_corrente_clientes_atual'] ?? 0;
      $clientes_anterior = $data['ativo_corrente_clientes_anterior'] ?? 0;
      $estado_atual = $data['ativo_corrente_estado_atual'] ?? 0;
      $estado_anterior = $data['ativo_corrente_estado_anterior'] ?? 0;
      $diferimentos_atual = $data['ativo_corrente_diferimentos_atual'] ?? 0;
      $diferimentos_anterior = $data['ativo_corrente_diferimentos_anterior'] ?? 0;
      $caixa_atual = $data['ativo_corrente_caixa_depositos_atual'] ?? 0;
      $caixa_anterior = $data['ativo_corrente_caixa_depositos_anterior'] ?? 0;
      $capital_atual = $data['capital_proprio_capital_realizado_atual'] ?? 0;
      $capital_anterior = $data['capital_proprio_capital_realizado_anterior'] ?? 0;
      $resultado_atual = $data['capital_proprio_resultado_liquido_periodo_atual'] ?? 0;
      $resultado_anterior = $data['capital_proprio_resultado_liquido_periodo_anterior'] ?? 0;
      $financ_atual = $data['passivo_nao_corrente_financiamentos_obtidos_atual'] ?? 0;
      $financ_anterior = $data['passivo_nao_corrente_financiamentos_obtidos_anterior'] ?? 0;
      $fornec_atual = $data['passivo_corrente_fornecedores_atual'] ?? 0;
      $fornec_anterior = $data['passivo_corrente_fornecedores_anterior'] ?? 0;
      $ficheiro = $data['ficheiro_pdf'] ?? null;

      $stmt->bind_param("iissdddddddddddddddddddds",
        $empresa_id,
        $user_id,
        $exercicio_atual,
        $exercicio_anterior,
        $aft_atual,
        $aft_anterior,
        $ai_atual,
        $ai_anterior,
        $clientes_atual,
        $clientes_anterior,
        $estado_atual,
        $estado_anterior,
        $diferimentos_atual,
        $diferimentos_anterior,
        $caixa_atual,
        $caixa_anterior,
        $capital_atual,
        $capital_anterior,
        $resultado_atual,
        $resultado_anterior,
        $financ_atual,
        $financ_anterior,
        $fornec_atual,
        $fornec_anterior,
        $ficheiro
      );

      $stmt->execute();
      $insert_id = $stmt->insert_id;
      $stmt->close();

      // Registar log
      if ($insert_id > 0) {
        $this->registarLog('registro', "Novo registo adicionado na tabela balanco (ID: $insert_id)", 'registro');
      }

      return [
        "success" => true,
        "message" => "Balanço criado com sucesso",
        "id" => $insert_id
      ];
  }

  public function updateBalanco($id, $data) {
      $stmt = $this->conn->prepare("UPDATE balanco SET
        exercicio_atual = ?,
        exercicio_anterior = ?,
        ativo_nao_corrente_aft_atual = ?,
        ativo_nao_corrente_aft_anterior = ?,
        ativo_nao_corrente_ai_atual = ?,
        ativo_nao_corrente_ai_anterior = ?,
        ativo_corrente_clientes_atual = ?,
        ativo_corrente_clientes_anterior = ?,
        ativo_corrente_estado_atual = ?,
        ativo_corrente_estado_anterior = ?,
        ativo_corrente_diferimentos_atual = ?,
        ativo_corrente_diferimentos_anterior = ?,
        ativo_corrente_caixa_depositos_atual = ?,
        ativo_corrente_caixa_depositos_anterior = ?,
        capital_proprio_capital_realizado_atual = ?,
        capital_proprio_capital_realizado_anterior = ?,
        capital_proprio_resultado_liquido_periodo_atual = ?,
        capital_proprio_resultado_liquido_periodo_anterior = ?,
        passivo_nao_corrente_financiamentos_obtidos_atual = ?,
        passivo_nao_corrente_financiamentos_obtidos_anterior = ?,
        passivo_corrente_fornecedores_atual = ?,
        passivo_corrente_fornecedores_anterior = ?
      WHERE id = ?");

      $exercicio_atual = $data['exercicio_atual'];
      $exercicio_anterior = $data['exercicio_anterior'];
      $aft_atual = $data['ativo_nao_corrente_aft_atual'] ?? 0;
      $aft_anterior = $data['ativo_nao_corrente_aft_anterior'] ?? 0;
      $ai_atual = $data['ativo_nao_corrente_ai_atual'] ?? 0;
      $ai_anterior = $data['ativo_nao_corrente_ai_anterior'] ?? 0;
      $clientes_atual = $data['ativo_corrente_clientes_atual'] ?? 0;
      $clientes_anterior = $data['ativo_corrente_clientes_anterior'] ?? 0;
      $estado_atual = $data['ativo_corrente_estado_atual'] ?? 0;
      $estado_anterior = $data['ativo_corrente_estado_anterior'] ?? 0;
      $diferimentos_atual = $data['ativo_corrente_diferimentos_atual'] ?? 0;
      $diferimentos_anterior = $data['ativo_corrente_diferimentos_anterior'] ?? 0;
      $caixa_atual = $data['ativo_corrente_caixa_depositos_atual'] ?? 0;
      $caixa_anterior = $data['ativo_corrente_caixa_depositos_anterior'] ?? 0;
      $capital_atual = $data['capital_proprio_capital_realizado_atual'] ?? 0;
      $capital_anterior = $data['capital_proprio_capital_realizado_anterior'] ?? 0;
      $resultado_atual = $data['capital_proprio_resultado_liquido_periodo_atual'] ?? 0;
      $resultado_anterior = $data['capital_proprio_resultado_liquido_periodo_anterior'] ?? 0;
      $financ_atual = $data['passivo_nao_corrente_financiamentos_obtidos_atual'] ?? 0;
      $financ_anterior = $data['passivo_nao_corrente_financiamentos_obtidos_anterior'] ?? 0;
      $fornec_atual = $data['passivo_corrente_fornecedores_atual'] ?? 0;
      $fornec_anterior = $data['passivo_corrente_fornecedores_anterior'] ?? 0;

      $stmt->bind_param("ssddddddddddddddddddddi",
        $exercicio_atual,
        $exercicio_anterior,
        $aft_atual,
        $aft_anterior,
        $ai_atual,
        $ai_anterior,
        $clientes_atual,
        $clientes_anterior,
        $estado_atual,
        $estado_anterior,
        $diferimentos_atual,
        $diferimentos_anterior,
        $caixa_atual,
        $caixa_anterior,
        $capital_atual,
        $capital_anterior,
        $resultado_atual,
        $resultado_anterior,
        $financ_atual,
        $financ_anterior,
        $fornec_atual,
        $fornec_anterior,
        $id
      );

      $stmt->execute();
      $affected = $stmt->affected_rows;
      $stmt->close();

      // Registar log
      if ($affected > 0) {
        $this->registarLog('update', "Registo atualizado na tabela balanco (ID: $id)", 'edit');
      }

      return [
        "success" => true,
        "message" => "Balanço atualizado com sucesso",
        "affected_rows" => $affected
      ];
  }

  public function deleteBalanco($id) {
      return $this->deleteById('balanco', $id);
  }

  public function deleteBalancoByAno($empresa_id, $ano) {
      return $this->deleteByAno('balanco', $empresa_id, $ano);
  }

  // DEMONSTRAÇÃO DE RESULTADOS
  public function getDemonstracaoResultados($empresa_id = null, $ano = null) {
      return $this->getData('demonstracao_resultados', $empresa_id, $ano);
  }

  public function getAnosDR($empresa_id = null) {
      return $this->getAnosGenericos('demonstracao_resultados');
  }

  public function createDR($data) {
      $empresa_id = $data['empresa_id'] ?? 0;
      $user_id = $data['user_id'] ?? 0;
      $nif = $data['nif'] ?? '';

      if (!$empresa_id || !$user_id) {
        return [
          "success" => false,
          "message" => "Empresa ID e User ID são obrigatórios"
        ];
      }

      $exercicio_atual = $data['exercicio_atual'];
      $exercicio_anterior = $data['exercicio_anterior'] ?? '';
      $vendas_servicos_prestados_atual = $data['vendas_servicos_prestados_atual'] ?? 0;
      $vendas_servicos_prestados_anterior = $data['vendas_servicos_prestados_anterior'] ?? 0;
      $subsidios_exploracao_atual = $data['subsidios_exploracao_atual'] ?? 0;
      $subsidios_exploracao_anterior = $data['subsidios_exploracao_anterior'] ?? 0;
      $outros_rendimentos_atual = $data['outros_rendimentos_atual'] ?? 0;
      $outros_rendimentos_anterior = $data['outros_rendimentos_anterior'] ?? 0;
      $cmvmc_atual = $data['cmvmc_atual'] ?? 0;
      $cmvmc_anterior = $data['cmvmc_anterior'] ?? 0;
      $fornecimentos_servicos_externos_atual = $data['fornecimentos_servicos_externos_atual'] ?? 0;
      $fornecimentos_servicos_externos_anterior = $data['fornecimentos_servicos_externos_anterior'] ?? 0;
      $gastos_com_pessoal_atual = $data['gastos_com_pessoal_atual'] ?? 0;
      $gastos_com_pessoal_anterior = $data['gastos_com_pessoal_anterior'] ?? 0;
      $outros_gastos_atual = $data['outros_gastos_atual'] ?? 0;
      $outros_gastos_anterior = $data['outros_gastos_anterior'] ?? 0;
      $gastos_depreciacao_amortizacao_atual = $data['gastos_depreciacao_amortizacao_atual'] ?? 0;
      $gastos_depreciacao_amortizacao_anterior = $data['gastos_depreciacao_amortizacao_anterior'] ?? 0;
      $imparidade_investimentos_depreciacao_atual = $data['imparidade_investimentos_depreciacao_atual'] ?? 0;
      $imparidade_investimentos_depreciacao_anterior = $data['imparidade_investimentos_depreciacao_anterior'] ?? 0;
      $provisoes_imparidade_depreciacao_atual = $data['provisoes_imparidade_depreciacao_atual'] ?? 0;
      $provisoes_imparidade_depreciacao_anterior = $data['provisoes_imparidade_depreciacao_anterior'] ?? 0;
      $aumentos_reducoes_justo_valor_atual = $data['aumentos_reducoes_justo_valor_atual'] ?? 0;
      $aumentos_reducoes_justo_valor_anterior = $data['aumentos_reducoes_justo_valor_anterior'] ?? 0;
      $ebitda_atual = $data['ebitda_atual'] ?? 0;
      $ebitda_anterior = $data['ebitda_anterior'] ?? 0;
      $juros_rendimentos_similares_atual = $data['juros_rendimentos_similares_atual'] ?? 0;
      $juros_rendimentos_similares_anterior = $data['juros_rendimentos_similares_anterior'] ?? 0;
      $juros_gastos_similares_atual = $data['juros_gastos_similares_atual'] ?? 0;
      $juros_gastos_similares_anterior = $data['juros_gastos_similares_anterior'] ?? 0;
      $imposto_sobre_rendimento_atual = $data['imposto_sobre_rendimento_atual'] ?? 0;
      $imposto_sobre_rendimento_anterior = $data['imposto_sobre_rendimento_anterior'] ?? 0;
      $resultado_liquido_periodo_atual = $data['resultado_liquido_periodo_atual'] ?? 0;
      $resultado_liquido_periodo_anterior = $data['resultado_liquido_periodo_anterior'] ?? 0;

      $stmt = $this->conn->prepare("INSERT INTO demonstracao_resultados (
        empresa_id, user_id, nif, exercicio_atual, exercicio_anterior,
        vendas_servicos_prestados_atual, vendas_servicos_prestados_anterior,
        subsidios_exploracao_atual, subsidios_exploracao_anterior,
        outros_rendimentos_atual, outros_rendimentos_anterior,
        cmvmc_atual, cmvmc_anterior,
        fornecimentos_servicos_externos_atual, fornecimentos_servicos_externos_anterior,
        gastos_com_pessoal_atual, gastos_com_pessoal_anterior,
        outros_gastos_atual, outros_gastos_anterior,
        gastos_depreciacao_amortizacao_atual, gastos_depreciacao_amortizacao_anterior,
        imparidade_investimentos_depreciacao_atual, imparidade_investimentos_depreciacao_anterior,
        provisoes_imparidade_depreciacao_atual, provisoes_imparidade_depreciacao_anterior,
        aumentos_reducoes_justo_valor_atual, aumentos_reducoes_justo_valor_anterior,
        ebitda_atual, ebitda_anterior,
        juros_rendimentos_similares_atual, juros_rendimentos_similares_anterior,
        juros_gastos_similares_atual, juros_gastos_similares_anterior,
        imposto_sobre_rendimento_atual, imposto_sobre_rendimento_anterior,
        resultado_liquido_periodo_atual, resultado_liquido_periodo_anterior
      ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

      $stmt->bind_param("iisssdddddddddddddddddddddddddddddddd",
        $empresa_id,
        $user_id,
        $nif,
        $exercicio_atual,
        $exercicio_anterior,
        $vendas_servicos_prestados_atual,
        $vendas_servicos_prestados_anterior,
        $subsidios_exploracao_atual,
        $subsidios_exploracao_anterior,
        $outros_rendimentos_atual,
        $outros_rendimentos_anterior,
        $cmvmc_atual,
        $cmvmc_anterior,
        $fornecimentos_servicos_externos_atual,
        $fornecimentos_servicos_externos_anterior,
        $gastos_com_pessoal_atual,
        $gastos_com_pessoal_anterior,
        $outros_gastos_atual,
        $outros_gastos_anterior,
        $gastos_depreciacao_amortizacao_atual,
        $gastos_depreciacao_amortizacao_anterior,
        $imparidade_investimentos_depreciacao_atual,
        $imparidade_investimentos_depreciacao_anterior,
        $provisoes_imparidade_depreciacao_atual,
        $provisoes_imparidade_depreciacao_anterior,
        $aumentos_reducoes_justo_valor_atual,
        $aumentos_reducoes_justo_valor_anterior,
        $ebitda_atual,
        $ebitda_anterior,
        $juros_rendimentos_similares_atual,
        $juros_rendimentos_similares_anterior,
        $juros_gastos_similares_atual,
        $juros_gastos_similares_anterior,
        $imposto_sobre_rendimento_atual,
        $imposto_sobre_rendimento_anterior,
        $resultado_liquido_periodo_atual,
        $resultado_liquido_periodo_anterior
      );

      $stmt->execute();
      $insert_id = $stmt->insert_id;
      $stmt->close();

      // Registar log
      if ($insert_id > 0) {
        $this->registarLog('registro', "Novo registo adicionado na tabela demonstracao_resultados (ID: $insert_id)", 'registro');
      }

      return [
        "success" => true,
        "message" => "Demonstração de Resultados criada com sucesso",
        "id" => $insert_id
      ];
  }

  public function updateDR($id, $data) {
      $exercicio_atual = $data['exercicio_atual'];
      $exercicio_anterior = $data['exercicio_anterior'] ?? '';
      $vendas_servicos_prestados_atual = $data['vendas_servicos_prestados_atual'] ?? 0;
      $vendas_servicos_prestados_anterior = $data['vendas_servicos_prestados_anterior'] ?? 0;
      $subsidios_exploracao_atual = $data['subsidios_exploracao_atual'] ?? 0;
      $subsidios_exploracao_anterior = $data['subsidios_exploracao_anterior'] ?? 0;
      $outros_rendimentos_atual = $data['outros_rendimentos_atual'] ?? 0;
      $outros_rendimentos_anterior = $data['outros_rendimentos_anterior'] ?? 0;
      $cmvmc_atual = $data['cmvmc_atual'] ?? 0;
      $cmvmc_anterior = $data['cmvmc_anterior'] ?? 0;
      $fornecimentos_servicos_externos_atual = $data['fornecimentos_servicos_externos_atual'] ?? 0;
      $fornecimentos_servicos_externos_anterior = $data['fornecimentos_servicos_externos_anterior'] ?? 0;
      $gastos_com_pessoal_atual = $data['gastos_com_pessoal_atual'] ?? 0;
      $gastos_com_pessoal_anterior = $data['gastos_com_pessoal_anterior'] ?? 0;
      $outros_gastos_atual = $data['outros_gastos_atual'] ?? 0;
      $outros_gastos_anterior = $data['outros_gastos_anterior'] ?? 0;
      $gastos_depreciacao_amortizacao_atual = $data['gastos_depreciacao_amortizacao_atual'] ?? 0;
      $gastos_depreciacao_amortizacao_anterior = $data['gastos_depreciacao_amortizacao_anterior'] ?? 0;
      $imparidade_investimentos_depreciacao_atual = $data['imparidade_investimentos_depreciacao_atual'] ?? 0;
      $imparidade_investimentos_depreciacao_anterior = $data['imparidade_investimentos_depreciacao_anterior'] ?? 0;
      $provisoes_imparidade_depreciacao_atual = $data['provisoes_imparidade_depreciacao_atual'] ?? 0;
      $provisoes_imparidade_depreciacao_anterior = $data['provisoes_imparidade_depreciacao_anterior'] ?? 0;
      $aumentos_reducoes_justo_valor_atual = $data['aumentos_reducoes_justo_valor_atual'] ?? 0;
      $aumentos_reducoes_justo_valor_anterior = $data['aumentos_reducoes_justo_valor_anterior'] ?? 0;
      $ebitda_atual = $data['ebitda_atual'] ?? 0;
      $ebitda_anterior = $data['ebitda_anterior'] ?? 0;
      $juros_rendimentos_similares_atual = $data['juros_rendimentos_similares_atual'] ?? 0;
      $juros_rendimentos_similares_anterior = $data['juros_rendimentos_similares_anterior'] ?? 0;
      $juros_gastos_similares_atual = $data['juros_gastos_similares_atual'] ?? 0;
      $juros_gastos_similares_anterior = $data['juros_gastos_similares_anterior'] ?? 0;
      $imposto_sobre_rendimento_atual = $data['imposto_sobre_rendimento_atual'] ?? 0;
      $imposto_sobre_rendimento_anterior = $data['imposto_sobre_rendimento_anterior'] ?? 0;
      $resultado_liquido_periodo_atual = $data['resultado_liquido_periodo_atual'] ?? 0;
      $resultado_liquido_periodo_anterior = $data['resultado_liquido_periodo_anterior'] ?? 0;

      $stmt = $this->conn->prepare("UPDATE demonstracao_resultados SET
        exercicio_atual = ?,
        exercicio_anterior = ?,
        vendas_servicos_prestados_atual = ?,
        vendas_servicos_prestados_anterior = ?,
        subsidios_exploracao_atual = ?,
        subsidios_exploracao_anterior = ?,
        outros_rendimentos_atual = ?,
        outros_rendimentos_anterior = ?,
        cmvmc_atual = ?,
        cmvmc_anterior = ?,
        fornecimentos_servicos_externos_atual = ?,
        fornecimentos_servicos_externos_anterior = ?,
        gastos_com_pessoal_atual = ?,
        gastos_com_pessoal_anterior = ?,
        outros_gastos_atual = ?,
        outros_gastos_anterior = ?,
        gastos_depreciacao_amortizacao_atual = ?,
        gastos_depreciacao_amortizacao_anterior = ?,
        imparidade_investimentos_depreciacao_atual = ?,
        imparidade_investimentos_depreciacao_anterior = ?,
        provisoes_imparidade_depreciacao_atual = ?,
        provisoes_imparidade_depreciacao_anterior = ?,
        aumentos_reducoes_justo_valor_atual = ?,
        aumentos_reducoes_justo_valor_anterior = ?,
        ebitda_atual = ?,
        ebitda_anterior = ?,
        juros_rendimentos_similares_atual = ?,
        juros_rendimentos_similares_anterior = ?,
        juros_gastos_similares_atual = ?,
        juros_gastos_similares_anterior = ?,
        imposto_sobre_rendimento_atual = ?,
        imposto_sobre_rendimento_anterior = ?,
        resultado_liquido_periodo_atual = ?,
        resultado_liquido_periodo_anterior = ?
      WHERE id = ?");

      $stmt->bind_param("ssddddddddddddddddddddddddddddddddi",
        $exercicio_atual,
        $exercicio_anterior,
        $vendas_servicos_prestados_atual,
        $vendas_servicos_prestados_anterior,
        $subsidios_exploracao_atual,
        $subsidios_exploracao_anterior,
        $outros_rendimentos_atual,
        $outros_rendimentos_anterior,
        $cmvmc_atual,
        $cmvmc_anterior,
        $fornecimentos_servicos_externos_atual,
        $fornecimentos_servicos_externos_anterior,
        $gastos_com_pessoal_atual,
        $gastos_com_pessoal_anterior,
        $outros_gastos_atual,
        $outros_gastos_anterior,
        $gastos_depreciacao_amortizacao_atual,
        $gastos_depreciacao_amortizacao_anterior,
        $imparidade_investimentos_depreciacao_atual,
        $imparidade_investimentos_depreciacao_anterior,
        $provisoes_imparidade_depreciacao_atual,
        $provisoes_imparidade_depreciacao_anterior,
        $aumentos_reducoes_justo_valor_atual,
        $aumentos_reducoes_justo_valor_anterior,
        $ebitda_atual,
        $ebitda_anterior,
        $juros_rendimentos_similares_atual,
        $juros_rendimentos_similares_anterior,
        $juros_gastos_similares_atual,
        $juros_gastos_similares_anterior,
        $imposto_sobre_rendimento_atual,
        $imposto_sobre_rendimento_anterior,
        $resultado_liquido_periodo_atual,
        $resultado_liquido_periodo_anterior,
        $id
      );

      $stmt->execute();
      $affected = $stmt->affected_rows;
      $stmt->close();

      // Registar log
      if ($affected > 0) {
        $this->registarLog('update', "Registo atualizado na tabela demonstracao_resultados (ID: $id)", 'edit');
      }

      return [
        "success" => true,
        "message" => "DR atualizada com sucesso",
        "affected_rows" => $affected
      ];
  }

  public function deleteDR($id) {
      return $this->deleteById('demonstracao_resultados', $id);
  }

  public function deleteDRByAno($empresa_id, $ano) {
      return $this->deleteByAno('demonstracao_resultados', $empresa_id, $ano);
  }
}
