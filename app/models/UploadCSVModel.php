<?php
require_once __DIR__ . '/../config/connection.php';

class UploadCSVModel {
    private $conn;

    // Configuração centralizada de tipos de CSV
    private $csvConfig = [
        'mapa_vencimentos' => [
            'area' => 'RH',
            'tipo' => 'Mapa de Vencimentos',
            'tabela' => 'mapa_vencimentos',
            'colunas' => ['contrato', 'colaborador', 'retribuicao_base', 'subsidio_alimentacao', 'trabalho_suplementar', 'subsidio_ferias', 'subsidio_natal', 'outras_remuneracoes', 'total_remuneracoes', 'imposto', 'contribuicao', 'quotizacao', 'seguro', 'iva_colaborador', 'outras_deducoes', 'total_deducoes', 'valor_liquido', 'encargos_contribuicoes', 'encargos_seguros', 'outros_encargos', 'total_encargos', 'custo_total'],
            'unique' => ['empresa_id', 'periodo', 'contrato'],
            'detectar' => ['retribuicaobase', 'subsidioalimentacao', 'valorliquido'],
            'precisa_periodo' => true,
            'validar_contratos' => true
        ],
        'processamentos' => [
            'area' => 'RH',
            'tipo' => 'Processamentos',
            'tabela' => 'processamentos',
            'colunas' => ['periodo', 'momento_processamento', 'data_fecho_pagamento', 'contrato', 'colaborador', 'tipo_mov', 'movimento', 'classificacao_remuneracao', 'quantidade', 'valor_remuneracao', 'encargo_remuneracao', 'valor_sujeito_deducao', 'valor_deducao', 'encargo_deducao'],
            'unique' => ['empresa_id', 'contrato', 'periodo', 'momento_processamento', 'movimento'],
            'detectar' => ['momentodeprocessamento', 'classificacaoderemuneracao'],
            'validar_contratos' => true
        ],
        'colaboradores' => [
            'area' => 'RH',
            'tipo' => 'Colaboradores',
            'tabela' => 'colaboradores',
            'colunas' => ['contrato', 'colaborador', 'data_admissao', 'data_final_prevista', 'estado', 'tipo_contrato'],
            'unique' => ['empresa_id', 'contrato'],
            'detectar' => ['dataadmissao', 'tipocontrato', 'estado'],
            'validar_contratos' => true
        ],
        // Comercial
        'vendas_artigo' => [
            'area' => 'Comercial',
            'tipo' => 'Vendas por Artigo',
            'tabela' => 'vendas_por_artigo',
            'colunas' => ['Artigo', 'Descricao', 'TotalVendas', 'TotalVendasHomologas', 'VariacaoVendas', 'Margem', 'MargemHomologa', 'VariacaoMargem'],
            'unique' => ['empresa_id', 'Artigo'],
            'detectar' => ['margem']
        ],
        'compras_artigo' => [
            'area' => 'Comercial',
            'tipo' => 'Compras por Artigo',
            'tabela' => 'compras_por_artigo',
            'colunas' => ['Artigo', 'Descricao', 'TotalCompras', 'TotalComprasHomologas', 'VariacaoCompras'],
            'unique' => ['empresa_id', 'Artigo'],
            'detectar' => ['totaldecompras', 'variacaodecompras']
        ],
        'vendas_cliente' => [
            'area' => 'Comercial',
            'tipo' => 'Vendas por Cliente',
            'tabela' => 'vendas_por_cliente',
            'colunas' => ['Cliente', 'Nome', 'VolumeLiquidoVendas', 'VolumeLiquidoVendasHomologo', 'Variacao'],
            'unique' => ['empresa_id', 'Cliente'],
            'detectar' => ['cliente']
        ],
        'compras_fornecedor' => [
            'area' => 'Comercial',
            'tipo' => 'Compras por Fornecedor',
            'tabela' => 'compras_por_fornecedor',
            'colunas' => ['Fornecedor', 'Nome', 'VolumeLiquidoCompras', 'VolumeLiquidoComprasHomologo', 'Variacao'],
            'unique' => ['empresa_id', 'Fornecedor'],
            'detectar' => ['fornecedor']
        ],
        'vendas_periodo' => [
            'area' => 'Comercial',
            'tipo' => 'Vendas por Período',
            'tabela' => 'vendas_por_periodo',
            'colunas' => ['Mes', 'VolumeLiquidoVendas', 'VolumeLiquidoVendasCorrente', 'VolumeLiquidoVendasHomologo', 'VolumeLiquidoVendasCorrenteHomologo', 'Variacao'],
            'unique' => ['empresa_id', 'Mes'],
            'detectar' => ['volumeliquidovendas', 'mes']
        ],
        'compras_periodo' => [
            'area' => 'Comercial',
            'tipo' => 'Compras por Período',
            'tabela' => 'compras_por_periodo',
            'colunas' => ['Mes', 'VolumeLiquidoCompras', 'VolumeLiquidoComprasCorrente', 'VolumeLiquidoComprasHomologo', 'VolumeLiquidoComprasCorrenteHomologo', 'Variacao'],
            'unique' => ['empresa_id', 'Mes'],
            'detectar' => ['volumeliquidocompras', 'mes']
        ],
        'balancete' => [
            'area' => 'Financeiro',
            'tipo' => 'Balancete',
            'tabela' => 'balancete',
            'colunas' => ['conta', 'descricao', 'debito', 'credito', 'saldo'],
            'unique' => ['empresa_id', 'periodo', 'conta'],
            'detectar' => ['conta', 'descricao', 'total a debito'],
            'precisa_periodo' => true,
            'processamento_especial' => 'balancete'
        ]
    ];

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

// Função responsável por processar um ficheiro CSV e importar seus dados
public function processarCSV($filePath, $empresa_id) {

    // Detecta o tipo de CSV com base no conteúdo ou nome do ficheiro
    $config = $this->detectarTipoCSV($filePath);

    // Se o tipo não for reconhecido, retorna erro imediatamente
    if (!$config) {
        return ['success' => false, 'message' => 'Tipo de ficheiro não reconhecido'];
    }

    // Alguns tipos de CSV podem exigir validação especial antes da importação
    if (!empty($config['validar_contratos'])) {
        // Executa a validação de contratos de Recursos Humanos
        $validacao = $this->validarContratosRH($filePath, $empresa_id, $config['tabela']);

        // Se a validação falhar, retorna o resultado da validação (sem continuar)
        if (!$validacao['success']) return $validacao;
    }

    // Verifica se há um tipo de processamento especial
    $resultado = !empty($config['processamento_especial']) && $config['processamento_especial'] === 'balancete'
        // Se for um balancete, usa método específico para esse tipo
        ? $this->processarBalancete($filePath, $empresa_id)
        // Caso contrário, usa o processamento genérico
        : $this->processarGenerico($filePath, $empresa_id, $config);

    if ($resultado['success']) {
        // Adiciona ao resultado informações sobre o tipo e a área detectados
        $resultado['tipo_detectado'] = $config['tipo'];
        $resultado['area'] = $config['area'];

        // Registra no log o resultado da importação
        $this->registarLog(
            $config['area'],               // Área do sistema relacionada ao CSV
            $config['tipo'],               // Tipo de ficheiro processado
            $empresa_id,                   // Empresa a que pertencem os dados
            $resultado['records_inserted'] ?? 0, // Quantos registros foram inseridos
            $resultado['records_updated'] ?? 0   // Quantos registros foram atualizados
        );
    }

    // Retorna o resultado final do processamento (sucesso ou erro)
    return $resultado;
}

// Função responsável por registar uma ação de upload/importação no log do sistema
private function registarLog($area, $tipo, $empresa_id, $inserted, $updated) {

    // Se o utilizador não estiver autenticado (sem user_id na sessão), não faz nada
    if (!isset($_SESSION['user_id'])) return;

    // Prepara o comando SQL para inserir um novo registro na tabela de logs do sistema
    $stmt = $this->conn->prepare("
        INSERT INTO system_logs
            (user_id, empresa_id, acao, descricao, tipo, ip_address, user_agent)
        VALUES (?, ?, ?, ?, 'upload', ?, ?)
    ");

    // Define a ação (campo 'acao') — ex: "Upload Balancete", "Upload RH", etc.
    $acao = "Upload " . $area;

    // Monta uma descrição detalhada com os números de registros inseridos e atualizados
    // Exemplo: "Upload de balancete: 10 novos, 3 atualizados (13 total)"
    $descricao = "Upload de " . strtolower($tipo) . ": {$inserted} novos, {$updated} atualizados (" . ($inserted + $updated) . " total)";

    // Obtém o endereço IP do utilizador (ou 'unknown' se não disponível)
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    // Obtém o user agent (informações do navegador/dispositivo)
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

    // Associa os parâmetros à query preparada
    // Tipos: i = inteiro, s = string → 2 inteiros + 4 strings
    $stmt->bind_param("iissss",
        $_SESSION['user_id'],  // ID do utilizador logado
        $empresa_id,           // ID da empresa associada
        $acao,                 // Descrição curta da ação
        $descricao,            // Descrição detalhada
        $ip,                   // Endereço IP
        $user_agent            // Informações do navegador
    );

    // Executa o comando de inserção no banco de dados
    $stmt->execute();

    // Fecha o statement para liberar recursos
    $stmt->close();
}

  // Função  para detectar automaticamente o tipo de ficheiro CSV com base no cabeçalho
private function detectarTipoCSV($filePath) {

    // Tenta abrir o ficheiro CSV para leitura
    $file = fopen($filePath, 'r');

    // Se o ficheiro não pôde ser aberto, retorna null (erro)
    if (!$file) return null;

    // Lê a primeira linha do ficheiro (o cabeçalho), separando os campos pelo delimitador ";"
    $header = fgetcsv($file, 0, ';');

    // Fecha o ficheiro após ler o cabeçalho
    fclose($file);

    // Se não houver cabeçalho (ficheiro vazio ou inválido), retorna null
    if (!$header) return null;

    // Junta os campos do cabeçalho em uma string única separada por '|'
    // Remove acentos e espaços, e converte tudo para minúsculas
    // Isso facilita a comparação com palavras-chave (keywords)
    $headerStr = strtolower(str_replace(' ', '', $this->removerAcentos(implode('|', $header))));

    // Percorre as configurações conhecidas de CSV (armazenadas em $this->csvConfig)
    foreach ($this->csvConfig as $config) {
        $matchCount = 0;

        // Para cada palavra-chave esperada na configuração...
        foreach ($config['detectar'] as $keyword) {
            // Normaliza a keyword (remove acentos, espaços e coloca em minúsculas)
            $keywordNorm = strtolower(str_replace(' ', '', $this->removerAcentos($keyword)));

            // Verifica se a keyword está presente no cabeçalho
            if (stripos($headerStr, $keywordNorm) !== false) {
                $matchCount++;
            }
        }

        // Se todas as keywords dessa configuração foram encontradas, retorna esta configuração
        if ($matchCount === count($config['detectar'])) {
            return $config;
        }
    }

    // Se nenhum tipo teve todas as keywords, tenta identificar pelo menos um match parcial
    foreach ($this->csvConfig as $config) {
        foreach ($config['detectar'] as $keyword) {
            $keywordNorm = strtolower(str_replace(' ', '', $this->removerAcentos($keyword)));
            if (stripos($headerStr, $keywordNorm) !== false) {
                // Retorna o primeiro tipo que contenha uma keyword reconhecível
                return $config;
            }
        }
    }

    // Se não encontrou nenhum tipo compatível, retorna null
    return null;
}


// Função responsável por validar contratos de RH em um ficheiro CSV
// Garante que os contratos importados não pertençam a outras empresas no sistema
private function validarContratosRH($filePath, $empresa_id, $tabela) {

    // Tenta abrir o ficheiro CSV para leitura
    $file = fopen($filePath, 'r');
    if (!$file) return ['success' => false, 'message' => 'Erro ao abrir ficheiro'];

    // Lê e ignora a primeira linha (cabeçalho)
    fgetcsv($file, 0, ';'); // delimitador: ponto e vírgula

    // Define a posição da coluna "contrato" conforme o tipo de tabela
    // Se for "processamentos", o contrato está na coluna 3; caso contrário, na coluna 0
    $contratoCol = ($tabela === 'processamentos') ? 3 : 0;

    // Array para armazenar todos os números de contrato encontrados
    $contratos = [];

    // Percorre cada linha do CSV
    while (($row = fgetcsv($file, 0, ';')) !== false) {
        // Se a coluna de contrato não estiver vazia, adiciona ao array
        if (!empty($row[$contratoCol])) {
            $contratos[] = trim($row[$contratoCol]);
        }
    }

    // Fecha o ficheiro após a leitura
    fclose($file);

    // Se nenhum contrato foi encontrado, considera-se válido (nada a verificar)
    if (empty($contratos)) return ['success' => true];

    // Remove contratos duplicados para otimizar a consulta
    $contratos = array_unique($contratos);

    // Cria placeholders (?) para a query SQL com base na quantidade de contratos
    $placeholders = implode(',', array_fill(0, count($contratos), '?'));

    // Query que procura contratos que já existam em outras empresas nas tabelas:
    // colaboradores, mapa_vencimentos e processamentos
    $sql = "
        SELECT contrato, empresa_id, 'colaboradores' AS tabela
        FROM colaboradores
        WHERE contrato IN ($placeholders) AND empresa_id != ?
        UNION ALL
        SELECT contrato, empresa_id, 'mapa_vencimentos'
        FROM mapa_vencimentos
        WHERE contrato IN ($placeholders) AND empresa_id != ?
        UNION ALL
        SELECT contrato, empresa_id, 'processamentos'
        FROM processamentos
        WHERE contrato IN ($placeholders) AND empresa_id != ?
    ";

    // Prepara a query SQL
    $stmt = $this->conn->prepare($sql);

    // Monta o array de parâmetros:
    // [contratos..., empresa_id, contratos..., empresa_id, contratos..., empresa_id]
    $params = array_merge(
        $contratos, [$empresa_id],
        $contratos, [$empresa_id],
        $contratos, [$empresa_id]
    );

    // Define os tipos dos parâmetros:
    // 's' para cada contrato (string) e 'i' para cada empresa_id (inteiro)
    $types = str_repeat('s', count($contratos)) . 'i' .
             str_repeat('s', count($contratos)) . 'i' .
             str_repeat('s', count($contratos)) . 'i';

    // Faz o binding dos parâmetros à query
    $stmt->bind_param($types, ...$params);

    // Executa a query
    $stmt->execute();

    // Obtém o resultado da consulta
    $result = $stmt->get_result();

    // Array para armazenar contratos com conflitos
    $conflitos = [];

    // Percorre todas as linhas retornadas e agrupa por contrato
    while ($row = $result->fetch_assoc()) {
        $key = $row['contrato'];

        // Se o contrato ainda não foi adicionado à lista, inicializa o array
        if (!isset($conflitos[$key])) {
            $conflitos[$key] = [
                'contrato' => $row['contrato'],
                'empresa_id' => $row['empresa_id'],
                'tabelas' => []
            ];
        }

        // Adiciona a tabela onde o contrato foi encontrado (pode estar em várias)
        $conflitos[$key]['tabelas'][] = $row['tabela'];
    }

    // Fecha o statement para liberar recursos
    $stmt->close();

    // -Se foram encontrados contratos com conflitos
    if (!empty($conflitos)) {
        $mensagens = [];

        // Monta uma lista formatada de mensagens de conflito
        foreach ($conflitos as $c) {
            $mensagens[] = "- {$c['contrato']} (Empresa ID: {$c['empresa_id']}) em: " . implode(', ', $c['tabelas']);
        }

        // Retorna o resultado com detalhes dos conflitos
        return [
            'success' => false,
            'message' => 'ATENCAO: Contratos já pertencem a outra empresa:',
            'conflitos' => $mensagens,
            'total_conflitos' => count($conflitos)
        ];
    }

    return ['success' => true];
}

    // Função para processar ficheiros CSV genéricos
private function processarGenerico($filePath, $empresa_id, $config) {

    // Tenta abrir o ficheiro CSV para leitura
    $file = fopen($filePath, 'r');
    if (!$file) return ['success' => false, 'message' => 'Erro ao abrir ficheiro'];

    // Lê e ignora a primeira linha (cabeçalho)
    fgetcsv($file, 0, ';');

    // Determinar o período
    // tenta extrair do nome do ficheiro; senão usa o mês atual
    $periodo = !empty($config['precisa_periodo'])
        ? $this->extrairPeriodo($filePath) ?? date('Y-m')
        : null;

    // Inicia uma transação no banco de dados
    $this->conn->begin_transaction();

    // Contadores de registros inseridos e atualizados
    $inserted = $updated = 0;

    try {
        // percorre todas as linhas do ficheiro
        while (($row = fgetcsv($file, 0, ';')) !== false) {

            // Ignora linhas incompletas (menos colunas que o esperado)
            if (count($row) < count($config['colunas'])) continue;

            // Cria um array com os dados que serão inseridos ou atualizados
            $dados = ['empresa_id' => $empresa_id];

            // Se houver campo de período, adiciona ao array
            if ($periodo) $dados['periodo'] = $periodo;

            // --- Mapeamento das colunas do CSV para os campos da tabela ---
            foreach ($config['colunas'] as $i => $campo) {
                // Obtém o valor original da célula, removendo espaços extras
                $valor = trim($row[$i]);

                // Se o campo começar com "data_", formata como data (YYYY-MM-DD)
                if (strpos($campo, 'data_') === 0) {
                    $dados[$campo] = $this->formatarData($valor);

                // Se for campo numérico (ex: salário, valor, quantidade), formata decimal
                } elseif ($this->isCampoNumerico($campo)) {
                    $dados[$campo] = $this->formatarDecimal($valor);

                // Caso contrário, mantém o valor como texto puro
                } else {
                    $dados[$campo] = $valor;
                }
            }

            // Inserir ou atualizar o registro
            // Verifica se o registro já existe com base nas chaves únicas definidas em $config['unique']
            $resultado = $this->inserirOuAtualizar($config['tabela'], $dados, $config['unique']);

            // Incrementa os contadores conforme o tipo de operação
            if ($resultado === 'inserted') $inserted++;
            if ($resultado === 'updated') $updated++;
        }

        // Confirma (commit) todas as operações da transação
        $this->conn->commit();

        // Fecha o ficheiro
        fclose($file);

        // Retorna o resultado com sucesso e estatísticas
        return [
            'success' => true,
            'message' => $config['tipo'] . ' processado',
            'records_inserted' => $inserted,
            'records_updated' => $updated
        ];

    } catch (Exception $e) {
        // Reverte todas as alterações feitas até o momento
        $this->conn->rollback();

        // Fecha o ficheiro (garantindo liberação de recursos)
        fclose($file);

        // Retorna mensagem de erro detalhada
        return ['success' => false, 'message' => 'Erro: ' . $e->getMessage()];
    }
}

   // Função privada para processar ficheiros CSV do tipo "balancete"
private function processarBalancete($filePath, $empresa_id) {

    // --- Tenta abrir o ficheiro CSV ---
    $file = fopen($filePath, 'r');
    if (!$file)
        return ['success' => false, 'message' => 'Erro ao abrir ficheiro'];

    // Lê e ignora o cabeçalho (primeira linha)
    fgetcsv($file, 0, ';');

    // Extrai o período a partir do nome do ficheiro (ex: 2025-10)
    // Caso não consiga, usa o mês corrente como padrão
    $periodo = $this->extrairPeriodo($filePath) ?? date('Y-m');

    // Inicia uma transação para garantir atomicidade (tudo ou nada)
    $this->conn->begin_transaction();

    // Contadores
    $inserted = $updated = $skipped = 0;

    try {
        // percorre cada linha do CSV ---
        while (($row = fgetcsv($file, 0, ';')) !== false) {

            // Cada linha do balancete deve ter pelo menos 7 colunas
            if (count($row) < 7) continue;

            // A primeira coluna contém o número da conta
            $conta = trim($row[0]);

            // Ignorar subcontas e manter apenas contas de 2 dígitos
            if (!preg_match('/^\d{2}$/', $conta)) {
                $skipped++;
                continue;
            }

            // Constroi os dados normalizados
            $dados = [
                'empresa_id' => $empresa_id,
                'periodo' => $periodo,
                'conta' => $conta,
                'descricao' => trim($row[2]),   // Descrição da conta
                'debito' => $this->formatarDecimal($row[4]),
                'credito' => $this->formatarDecimal($row[5]),
                'saldo' => $this->formatarDecimal($row[6])
            ];

            // Inserir ou atualizar
            // Verifica se já existe (empresa_id + periodo + conta)
            $resultado = $this->inserirOuAtualizar('balancete', $dados, ['empresa_id', 'periodo', 'conta']);

            if ($resultado === 'inserted') $inserted++;
            if ($resultado === 'updated') $updated++;
        }

        $this->conn->commit();
        fclose($file);

        $message = 'Balancete processado';
        if ($skipped > 0)
            $message .= " ({$skipped} subcontas ignoradas)";

        return [
            'success' => true,
            'message' => $message,
            'records_inserted' => $inserted,
            'records_updated' => $updated
        ];

    } catch (Exception $e) {
        $this->conn->rollback();
        fclose($file);

        return ['success' => false, 'message' => 'Erro: ' . $e->getMessage()];
    }
}

    private function isCampoNumerico($campo) {
        $camposNumericos = ['retribuicao_base', 'subsidio_alimentacao', 'trabalho_suplementar', 'subsidio_ferias', 'subsidio_natal', 'outras_remuneracoes', 'total_remuneracoes', 'imposto', 'contribuicao', 'quotizacao', 'seguro', 'iva_colaborador', 'outras_deducoes', 'total_deducoes', 'valor_liquido', 'encargos_contribuicoes', 'encargos_seguros', 'outros_encargos', 'total_encargos', 'custo_total', 'quantidade', 'valor_remuneracao', 'encargo_remuneracao', 'valor_sujeito_deducao', 'valor_deducao', 'encargo_deducao', 'TotalCompras', 'TotalComprasHomologas', 'VariacaoCompras', 'VolumeLiquidoCompras', 'VolumeLiquidoComprasHomologo', 'VolumeLiquidoComprasCorrente', 'VolumeLiquidoComprasCorrenteHomologo', 'Variacao', 'TotalVendas', 'TotalVendasHomologas', 'VariacaoVendas', 'Margem', 'MargemHomologa', 'VariacaoMargem', 'VolumeLiquidoVendas', 'VolumeLiquidoVendasHomologo', 'VolumeLiquidoVendasCorrente', 'VolumeLiquidoVendasCorrenteHomologo', 'debito', 'credito', 'saldo'];
        return in_array($campo, $camposNumericos);
    }

    private function removerAcentos($string) {
        return strtr($string, [
            'á'=>'a','à'=>'a','ã'=>'a','â'=>'a','ä'=>'a','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
            'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i','ó'=>'o','ò'=>'o','õ'=>'o','ô'=>'o','ö'=>'o',
            'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u','ç'=>'c','ñ'=>'n','Á'=>'A','À'=>'A','Ã'=>'A',
            'Â'=>'A','Ä'=>'A','É'=>'E','È'=>'E','Ê'=>'E','Ë'=>'E','Í'=>'I','Ì'=>'I','Î'=>'I',
            'Ï'=>'I','Ó'=>'O','Ò'=>'O','Õ'=>'O','Ô'=>'O','Ö'=>'O','Ú'=>'U','Ù'=>'U','Û'=>'U','Ü'=>'U','Ç'=>'C','Ñ'=>'N'
        ]);
    }

    private function extrairPeriodo($filePath) {
        return preg_match('/(\d{4})[-_](\d{2})/', basename($filePath), $m) ? $m[1] . '-' . $m[2] : null;
    }

    private function formatarData($data) {
        if (empty($data)) return null;
        if (preg_match('/^(\d{2})[\\/\-](\d{2})[\\/\-](\d{4})/', trim($data), $m)) {
            return $m[3] . '-' . $m[2] . '-' . $m[1];
        }
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $data) ? $data : null;
    }

    private function formatarDecimal($valor) {
        return floatval(str_replace(',', '.', trim($valor)));
    }

    private function inserirOuAtualizar($tabela, $dados, $uniqueKeys) {
        $colunas = array_keys($dados);
        $valores = array_values($dados);

        $updates = [];
        foreach ($colunas as $col) {
            if (!in_array($col, $uniqueKeys)) {
                $updates[] = "$col = VALUES($col)";
            }
        }

        $sql = "INSERT INTO $tabela (" . implode(', ', $colunas) . ") VALUES (" . implode(', ', array_fill(0, count($dados), '?')) . ")";
        if (!empty($updates)) {
            $sql .= " ON DUPLICATE KEY UPDATE " . implode(', ', $updates);
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(str_repeat('s', count($valores)), ...$valores);
        $affected = $stmt->execute() ? $stmt->affected_rows : 0;
        $stmt->close();

        return $affected > 1 ? 'updated' : 'inserted';
    }
}
?>
