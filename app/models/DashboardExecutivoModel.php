<?php
class DashboardExecutivoModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    //Retorna todos os indicadores financeiros para o dashboard executivo

    public function getIndicadoresFinanceiros($empresaId, $year) {
        return [
            'balancete' => $this->getBalancete($empresaId, $year),
            'kpis' => $this->getKPIs($empresaId, $year)
        ];
    }

    // Retorna dados do balancete (agrupado por conta, apenas contas principais de 2 dígitos)

    private function getBalancete($empresaId, $year) {
        $stmt = $this->conn->prepare("
            SELECT
                conta,
                descricao,
                SUM(debito) as debito,
                SUM(credito) as credito,
                SUM(saldo) as saldo
            FROM balancete
            WHERE empresa_id = ?
            AND periodo LIKE CONCAT(?, '-%')
            AND LENGTH(conta) = 2
            GROUP BY conta, descricao
            ORDER BY conta
        ");
        $stmt->bind_param("is", $empresaId, $year);
        $stmt->execute();
        $result = $stmt->get_result();

        $balancete = [];
        while ($row = $result->fetch_assoc()) {
            $balancete[] = [
                'conta' => $row['conta'],
                'descricao' => $row['descricao'],
                'debito' => floatval($row['debito']),
                'credito' => floatval($row['credito']),
                'saldo' => floatval($row['saldo'])
            ];
        }

        return $balancete;
    }

    //Calcula KPIs baseados no balancete
    private function getKPIs($empresaId, $year) {

        $vendas = $this->getSomaContasCredito($empresaId, $year, ['72', '75']);


        $custos = $this->getSomaContasDebito($empresaId, $year, ['62', '63', '64', '69']);


        $dividas_receber = $this->getSomaContas($empresaId, $year, ['21', '29']);


        $dividas_pagar = $this->getSomaContas($empresaId, $year, ['22']);


        $disponibilidades = $this->getSomaContas($empresaId, $year, ['12', '13']);

        return [
            'vendas' => $vendas,
            'custos' => $custos,
            'dividas_receber' => $dividas_receber,
            'dividas_pagar' => $dividas_pagar,
            'disponibilidades' => $disponibilidades
        ];
    }

    //Soma saldo de contas específicas (todas as contas têm 2 dígitos)
    private function getSomaContas($empresaId, $year, $contas) {
        $contasPlaceholder = implode(',', array_fill(0, count($contas), '?'));

        $sql = "
            SELECT COALESCE(SUM(saldo), 0) as total
            FROM balancete
            WHERE empresa_id = ?
            AND periodo LIKE CONCAT(?, '-%')
            AND conta IN ($contasPlaceholder)
        ";

        $stmt = $this->conn->prepare($sql);

        // Bind empresa_id, year e depois todas as contas
        $types = 'is' . str_repeat('s', count($contas));
        $params = array_merge([$empresaId, $year], $contas);
        $stmt->bind_param($types, ...$params);

        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        return floatval($result['total'] ?? 0);
    }

    //soma CRÉDITO de contas específicas
    private function getSomaContasCredito($empresaId, $year, $contas) {
        $contasPlaceholder = implode(',', array_fill(0, count($contas), '?'));

        $sql = "
            SELECT COALESCE(SUM(credito), 0) as total
            FROM balancete
            WHERE empresa_id = ?
            AND periodo LIKE CONCAT(?, '-%')
            AND conta IN ($contasPlaceholder)
        ";

        $stmt = $this->conn->prepare($sql);
        $types = 'is' . str_repeat('s', count($contas));
        $params = array_merge([$empresaId, $year], $contas);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        return floatval($result['total'] ?? 0);
    }

    //Soma DÉBITO de contas específicas
    private function getSomaContasDebito($empresaId, $year, $contas) {
        $contasPlaceholder = implode(',', array_fill(0, count($contas), '?'));

        $sql = "
            SELECT COALESCE(SUM(debito), 0) as total
            FROM balancete
            WHERE empresa_id = ?
            AND periodo LIKE CONCAT(?, '-%')
            AND conta IN ($contasPlaceholder)
        ";

        $stmt = $this->conn->prepare($sql);
        $types = 'is' . str_repeat('s', count($contas));
        $params = array_merge([$empresaId, $year], $contas);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        return floatval($result['total'] ?? 0);
    }

    //Retorna dados do balanço estruturados
    public function getBalanco($empresaId, $year) {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM balanco
            WHERE empresa_id = ? AND exercicio_atual = ?
            LIMIT 1
        ");
        $stmt->bind_param("is", $empresaId, $year);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if (!$result) {
            return [];
        }

        // Estruturar dados do balanço
        $balanco = [
            // Ativo Não Corrente
            ['codigo' => '1', 'descricao' => 'ATIVO NÃO CORRENTE', 'exercicio_atual' => 0, 'exercicio_anterior' => 0],
            ['codigo' => '1.1', 'descricao' => 'Ativos Fixos Tangíveis',
             'exercicio_atual' => floatval($result['ativo_nao_corrente_aft_atual'] ?? 0),
             'exercicio_anterior' => floatval($result['ativo_nao_corrente_aft_anterior'] ?? 0)],
            ['codigo' => '1.2', 'descricao' => 'Ativos Intangíveis',
             'exercicio_atual' => floatval($result['ativo_nao_corrente_ai_atual'] ?? 0),
             'exercicio_anterior' => floatval($result['ativo_nao_corrente_ai_anterior'] ?? 0)],

            // Ativo Corrente
            ['codigo' => '2', 'descricao' => 'ATIVO CORRENTE', 'exercicio_atual' => 0, 'exercicio_anterior' => 0],
            ['codigo' => '2.1', 'descricao' => 'Clientes',
             'exercicio_atual' => floatval($result['ativo_corrente_clientes_atual'] ?? 0),
             'exercicio_anterior' => floatval($result['ativo_corrente_clientes_anterior'] ?? 0)],
            ['codigo' => '2.2', 'descricao' => 'Estado e Outros Entes Públicos',
             'exercicio_atual' => floatval($result['ativo_corrente_estado_atual'] ?? 0),
             'exercicio_anterior' => floatval($result['ativo_corrente_estado_anterior'] ?? 0)],
            ['codigo' => '2.3', 'descricao' => 'Diferimentos',
             'exercicio_atual' => floatval($result['ativo_corrente_diferimentos_atual'] ?? 0),
             'exercicio_anterior' => floatval($result['ativo_corrente_diferimentos_anterior'] ?? 0)],
            ['codigo' => '2.4', 'descricao' => 'Caixa e Depósitos Bancários',
             'exercicio_atual' => floatval($result['ativo_corrente_caixa_depositos_atual'] ?? 0),
             'exercicio_anterior' => floatval($result['ativo_corrente_caixa_depositos_anterior'] ?? 0)],

            // Capital Próprio
            ['codigo' => '5', 'descricao' => 'CAPITAL PRÓPRIO', 'exercicio_atual' => 0, 'exercicio_anterior' => 0],
            ['codigo' => '5.1', 'descricao' => 'Capital Realizado',
             'exercicio_atual' => floatval($result['capital_proprio_capital_realizado_atual'] ?? 0),
             'exercicio_anterior' => floatval($result['capital_proprio_capital_realizado_anterior'] ?? 0)],
            ['codigo' => '5.2', 'descricao' => 'Resultado Líquido do Período',
             'exercicio_atual' => floatval($result['capital_proprio_resultado_liquido_periodo_atual'] ?? 0),
             'exercicio_anterior' => floatval($result['capital_proprio_resultado_liquido_periodo_anterior'] ?? 0)],

            // Passivo Não Corrente
            ['codigo' => '6', 'descricao' => 'PASSIVO NÃO CORRENTE', 'exercicio_atual' => 0, 'exercicio_anterior' => 0],
            ['codigo' => '6.1', 'descricao' => 'Financiamentos Obtidos',
             'exercicio_atual' => floatval($result['passivo_nao_corrente_financiamentos_obtidos_atual'] ?? 0),
             'exercicio_anterior' => floatval($result['passivo_nao_corrente_financiamentos_obtidos_anterior'] ?? 0)],

            // Passivo Corrente
            ['codigo' => '7', 'descricao' => 'PASSIVO CORRENTE', 'exercicio_atual' => 0, 'exercicio_anterior' => 0],
            ['codigo' => '7.1', 'descricao' => 'Fornecedores',
             'exercicio_atual' => floatval($result['passivo_corrente_fornecedores_atual'] ?? 0),
             'exercicio_anterior' => floatval($result['passivo_corrente_fornecedores_anterior'] ?? 0)]
        ];

        // Calcular totais
        $balanco[0]['exercicio_atual'] = $balanco[1]['exercicio_atual'] + $balanco[2]['exercicio_atual'];
        $balanco[0]['exercicio_anterior'] = $balanco[1]['exercicio_anterior'] + $balanco[2]['exercicio_anterior'];

        $balanco[3]['exercicio_atual'] = $balanco[4]['exercicio_atual'] + $balanco[5]['exercicio_atual'] +
                                          $balanco[6]['exercicio_atual'] + $balanco[7]['exercicio_atual'];
        $balanco[3]['exercicio_anterior'] = $balanco[4]['exercicio_anterior'] + $balanco[5]['exercicio_anterior'] +
                                             $balanco[6]['exercicio_anterior'] + $balanco[7]['exercicio_anterior'];

        $balanco[8]['exercicio_atual'] = $balanco[9]['exercicio_atual'] + $balanco[10]['exercicio_atual'];
        $balanco[8]['exercicio_anterior'] = $balanco[9]['exercicio_anterior'] + $balanco[10]['exercicio_anterior'];

        $balanco[11]['exercicio_atual'] = $balanco[12]['exercicio_atual'];
        $balanco[11]['exercicio_anterior'] = $balanco[12]['exercicio_anterior'];

        $balanco[13]['exercicio_atual'] = $balanco[14]['exercicio_atual'];
        $balanco[13]['exercicio_anterior'] = $balanco[14]['exercicio_anterior'];

        return $balanco;
    }

    public function getDemonstracaoResultados($empresaId, $year) {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM demonstracao_resultados
            WHERE empresa_id = ? AND exercicio_atual = ?
            LIMIT 1
        ");
        $stmt->bind_param("is", $empresaId, $year);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if (!$result) {
            return [];
        }

        // Retornar TODOS os campos (atual e anterior) para gráfico e tabela
        return $result;
    }


    public function getFluxoCaixa($empresaId, $year) {
        // Usar a VIEW vw_fluxo_caixa que já calcula tudo
        $stmt = $this->conn->prepare("
            SELECT
                exercicio_atual as exercicio,
                fluxo_operacional_liquido as fluxo_operacional,
                fluxo_investimento_liquido as fluxo_investimento,
                fluxo_financiamento_liquido as fluxo_financiamento,
                variacao_caixa,
                saldo_inicial_caixa as saldo_inicial,
                saldo_final_caixa as saldo_final
            FROM vw_fluxo_caixa
            WHERE empresa_id = ?
            LIMIT 1
        ");
        $stmt->bind_param("i", $empresaId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if (!$result) {
            return [
                'exercicio' => $year,
                'fluxo_operacional' => 0,
                'fluxo_investimento' => 0,
                'fluxo_financiamento' => 0,
                'variacao_caixa' => 0,
                'saldo_inicial' => 0,
                'saldo_final' => 0
            ];
        }

        return [
            'exercicio' => $year,
            'fluxo_operacional' => floatval($result['fluxo_operacional']),
            'fluxo_investimento' => floatval($result['fluxo_investimento']),
            'fluxo_financiamento' => floatval($result['fluxo_financiamento']),
            'variacao_caixa' => floatval($result['variacao_caixa']),
            'saldo_inicial' => floatval($result['saldo_inicial']),
            'saldo_final' => floatval($result['saldo_final'])
        ];
    }

    public function getRacios($empresaId, $year) {
        // Usar a VIEW vw_racios_financeiros que já calcula todos os rácios
        $stmt = $this->conn->prepare("
            SELECT
                periodo,
                roe,
                roa,
                margem_liquida,
                resultado_antes_depreciacoes,
                vendas,
                autonomia_financeira,
                endividamento,
                liquidez_geral
            FROM vw_racios_financeiros
            WHERE empresa_id = ?
            LIMIT 1
        ");
        $stmt->bind_param("i", $empresaId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if (!$result) {
            return [
                'exercicio' => $year,
                'racios' => []
            ];
        }

        // Calcular Margem EBITDA
        $vendas = floatval($result['vendas']);
        $ebitda = floatval($result['resultado_antes_depreciacoes']);
        $margem_ebitda = $vendas != 0 ? ($ebitda / $vendas) * 100 : 0;

        return [
            'exercicio' => $year,
            'racios' => [
                ['nome' => 'ROE (Return on Equity)', 'valor' => round(floatval($result['roe']), 2), 'unidade' => '%'],
                ['nome' => 'ROA (Return on Assets)', 'valor' => round(floatval($result['roa']), 2), 'unidade' => '%'],
                ['nome' => 'Margem Líquida', 'valor' => round(floatval($result['margem_liquida']), 2), 'unidade' => '%'],
                ['nome' => 'Margem EBITDA', 'valor' => round($margem_ebitda, 2), 'unidade' => '%'],
                ['nome' => 'Liquidez Geral', 'valor' => round(floatval($result['liquidez_geral']), 2), 'unidade' => ''],
                ['nome' => 'Autonomia Financeira', 'valor' => round(floatval($result['autonomia_financeira']), 2), 'unidade' => '%'],
                ['nome' => 'Endividamento', 'valor' => round(floatval($result['endividamento']), 2), 'unidade' => '%']
            ]
        ];
    }

    public function getAllData($empresaId, $year) {
        return [
            'indicadores_financeiros' => $this->getIndicadoresFinanceiros($empresaId, $year),
            'balanco' => $this->getBalanco($empresaId, $year),
            'demonstracao_resultados' => $this->getDemonstracaoResultados($empresaId, $year),
            'fluxo_caixa' => $this->getFluxoCaixa($empresaId, $year),
            'racios' => $this->getRacios($empresaId, $year)
        ];
    }

    // Métodos auxiliares para KPIs (usados pelo controller antigo)
    public function getTotalAtivo($empresaId, $year) {
        $balanco = $this->getBalanco($empresaId, $year);
        return $balanco['kpis']['ativo'] ?? 0;
    }

    public function getTotalPassivo($empresaId, $year) {
        $balanco = $this->getBalanco($empresaId, $year);
        return $balanco['kpis']['passivo'] ?? 0;
    }

    public function getCapitalProprio($empresaId, $year) {
        $balanco = $this->getBalanco($empresaId, $year);
        return $balanco['kpis']['capital_proprio'] ?? 0;
    }

    public function getResultadoLiquido($empresaId, $year) {
        $dr = $this->getDemonstracaoResultados($empresaId, $year);
        return $dr['drResult']['resultado_liquido_periodo_atual'] ?? 0;
    }

    public function getVendas($empresaId, $year) {
        $dr = $this->getDemonstracaoResultados($empresaId, $year);
        return $dr['drResult']['vendas_servicos_prestados_atual'] ?? 0;
    }

    public function getCustos($empresaId, $year) {
        $dr = $this->getDemonstracaoResultados($empresaId, $year);
        $cmvmc = abs(floatval($dr['drResult']['cmvmc_atual'] ?? 0));
        $fse = abs(floatval($dr['drResult']['fornecimentos_servicos_externos_atual'] ?? 0));
        $pessoal = abs(floatval($dr['drResult']['gastos_com_pessoal_atual'] ?? 0));
        return $cmvmc + $fse + $pessoal;
    }

    public function getMargem($empresaId, $year) {
        $vendas = $this->getVendas($empresaId, $year);
        $custos = $this->getCustos($empresaId, $year);
        return $vendas > 0 ? (($vendas - $custos) / $vendas) * 100 : 0;
    }
}
