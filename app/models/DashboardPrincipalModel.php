<?php

class DashboardPrincipalModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getKPIs($empresaId, $year) {
        $receita_total = $this->getReceitaTotal($empresaId, $year);
        $total_vendas = $this->getTotalVendas($empresaId, $year);
        $remuneracoes_totais = $this->getRemuneracoesTotais($empresaId, $year);
        $resultado_liquido = $this->getResultadoLiquido($empresaId, $year);

        return [
            'receita_total' => $receita_total,
            'total_vendas' => $total_vendas,
            'remuneracoes_totais' => $remuneracoes_totais,
            'resultado_liquido' => $resultado_liquido
        ];
    }

    private function getReceitaTotal($empresaId, $year) {
        $stmt = $this->conn->prepare("
            SELECT COALESCE(SUM(vendas_servicos_prestados_atual + subsidios_exploracao_atual + outros_rendimentos_atual), 0) as total
            FROM demonstracao_resultados
            WHERE empresa_id = ? AND exercicio_atual = ?
        ");
        $stmt->bind_param("is", $empresaId, $year);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['total'] ?? 0;
    }

    private function getTotalVendas($empresaId, $year) {
        $stmt = $this->conn->prepare("
            SELECT COALESCE(SUM(VolumeLiquidoVendas), 0) as total
            FROM vendas_por_cliente
            WHERE empresa_id = ?
        ");
        $stmt->bind_param("i", $empresaId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['total'] ?? 0;
    }

    private function getRemuneracoesTotais($empresaId, $year) {
        $stmt = $this->conn->prepare("
            SELECT COALESCE(SUM(valor_remuneracao), 0) as total
            FROM processamentos
            WHERE empresa_id = ?
        ");
        $stmt->bind_param("i", $empresaId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['total'] ?? 0;
    }

    private function getResultadoLiquido($empresaId, $year) {
        $stmt = $this->conn->prepare("
            SELECT COALESCE(resultado_liquido_periodo_atual, 0) as resultado
            FROM demonstracao_resultados
            WHERE empresa_id = ? AND exercicio_atual = ?
        ");
        $stmt->bind_param("is", $empresaId, $year);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['resultado'] ?? 0;
    }

    public function getAlertasFiscais($empresaId, $year) {
        $stmt = $this->conn->prepare("
            SELECT
                obf.obrigacao_id,
                obf.titulo AS tipo_obrigacao,
                obf.data_vencimento as data_limite,
                obf.estado,
                DATEDIFF(obf.data_vencimento, CURDATE()) AS dias_restantes,
                CASE
                    WHEN obf.estado = 'concluida' THEN 'badge-success'
                    WHEN DATEDIFF(obf.data_vencimento, CURDATE()) < 0 THEN 'badge-danger'
                    WHEN DATEDIFF(obf.data_vencimento, CURDATE()) <= 7 THEN 'badge-warning'
                    ELSE 'badge-info'
                END AS cor_class
            FROM obrigacao_fiscal obf
            WHERE obf.empresa_id = ?
            AND YEAR(obf.data_vencimento) = ?
            AND obf.estado != 'concluida'
            AND DATEDIFF(obf.data_vencimento, CURDATE()) <= 30
            ORDER BY obf.data_vencimento ASC
            LIMIT 10
        ");
        $stmt->bind_param("ii", $empresaId, $year);
        $stmt->execute();
        $result = $stmt->get_result();

        $alertas = [];
        while ($row = $result->fetch_assoc()) {
            $alertas[] = $row;
        }

        return $alertas;
    }

    public function getVisaoIntegrada($empresaId, $year) {
        $dr = $this->getDemonstracaoResultadosPorAno($empresaId, $year);

        // Receita inclui vendas + subsídios + outros rendimentos
        $receita = ($dr['vendas_servicos_prestados_atual'] ?? 0) +
                   ($dr['subsidios_exploracao_atual'] ?? 0) +
                   ($dr['outros_rendimentos_atual'] ?? 0);

        //  converter valores negativos para positivos (valor absoluto)
        $custos_totais = abs($dr['cmvmc_atual'] ?? 0) +
                        abs($dr['fornecimentos_servicos_externos_atual'] ?? 0) +
                        abs($dr['gastos_com_pessoal_atual'] ?? 0) +
                        abs($dr['outros_gastos_atual'] ?? 0);

        $resultado_liquido = $dr['resultado_liquido_periodo_atual'] ?? 0;
        $ebitda = $dr['ebitda_atual'] ?? 0;

        return [
            'exercicio' => $year,
            'categorias' => ['Receita Total', 'Custos Totais', 'EBITDA', 'Resultado Líquido'],
            'valores' => [
                floatval($receita),
                floatval($custos_totais),
                floatval($ebitda),
                floatval($resultado_liquido)
            ],
            'cores' => ['#206bc4', '#d63939', '#f59f00', '#2fb344']
        ];
    }

    public function getRentabilidade($empresaId, $year) {
        $dr = $this->getDemonstracaoResultadosPorAno($empresaId, $year);

        // Receita total inclui subsídios
        $receita = ($dr['vendas_servicos_prestados_atual'] ?? 0) +
                   ($dr['subsidios_exploracao_atual'] ?? 0) +
                   ($dr['outros_rendimentos_atual'] ?? 0);

        // Custos em valor absoluto (já vêm negativos da BD)
        $cmvmc = abs($dr['cmvmc_atual'] ?? 0);
        $fse = abs($dr['fornecimentos_servicos_externos_atual'] ?? 0);
        $gastos_pessoal = abs($dr['gastos_com_pessoal_atual'] ?? 0);
        $ebitda = $dr['ebitda_atual'] ?? 0;
        $resultado_liquido = $dr['resultado_liquido_periodo_atual'] ?? 0;

        if ($receita == 0) {
            return [
                'exercicio' => $year,
                'categorias' => [],
                'valores' => [],
                'cores' => []
            ];
        }

        // Margens calculadas corretamente
        $margem_bruta = (($receita - $cmvmc) / $receita) * 100;
        $margem_contribuicao = (($receita - $cmvmc - $fse) / $receita) * 100;
        $margem_ebitda = ($ebitda / $receita) * 100;
        $margem_liquida = ($resultado_liquido / $receita) * 100;

        return [
            'exercicio' => $year,
            'categorias' => ['Margem Bruta', 'Margem Contribuição', 'Margem EBITDA', 'Margem Líquida'],
            'valores' => [
                round($margem_bruta, 2),
                round($margem_contribuicao, 2),
                round($margem_ebitda, 2),
                round($margem_liquida, 2)
            ],
            'cores' => ['#2fb344', '#f59f00', '#206bc4', '#d63939']
        ];
    }

    public function getCashFlow($empresaId, $year) {
        $dr = $this->getDemonstracaoResultadosPorAno($empresaId, $year);

        $resultado_liquido = $dr['resultado_liquido_periodo_atual'] ?? 0;
        $depreciacao = abs($dr['gastos_depreciacao_amortizacao_atual'] ?? 0);
        $juros_gastos = abs($dr['juros_gastos_similares_atual'] ?? 0);

        $fluxo_operacional = $resultado_liquido + $depreciacao;

        // Fluxo de Investimento estimado:
        // Usar depreciação como indicador de investimentos anteriores
        // Estimar investimento como negativo
        $fluxo_investimento = -($depreciacao * 1.2); // Assumir investimento 20% superior à depreciação

        // Fluxo de Financiamento: juros pagos (saída) + novos empréstimos (entrada estimada)
        // Se há juros, significa que há dívida, então estimamos entrada de financiamento
        $entrada_financiamento = $juros_gastos > 0 ? $juros_gastos * 10 : 0; // Estimar principal da dívida
        $fluxo_financiamento = $entrada_financiamento - $juros_gastos;

        $saldo_final = $fluxo_operacional + $fluxo_investimento + $fluxo_financiamento;

        return [
            'fluxoResult' => [
                'exercicio_atual' => $year,
                'fluxo_operacional_liquido' => round($fluxo_operacional, 2),
                'fluxo_investimento_liquido' => round($fluxo_investimento, 2),
                'fluxo_financiamento_liquido' => round($fluxo_financiamento, 2),
                'saldo_final_caixa' => round($saldo_final, 2)
            ]
        ];
    }

    public function getCustosRH($empresaId, $year) {
        $stmt = $this->conn->prepare("
            SELECT
                MONTH(STR_TO_DATE(periodo, '%Y-%m')) as mes,
                SUM(COALESCE(valor_remuneracao, 0)) as remuneracoes_brutas,
                SUM(COALESCE(encargo_remuneracao, 0)) as encargos_empresa,
                SUM(COALESCE(valor_deducao, 0)) as deducoes,
                SUM(COALESCE(valor_remuneracao, 0) - COALESCE(valor_deducao, 0)) as liquido_pago
            FROM processamentos
            WHERE empresa_id = ?
            GROUP BY MONTH(STR_TO_DATE(periodo, '%Y-%m'))
            ORDER BY mes
        ");
        $stmt->bind_param("i", $empresaId);
        $stmt->execute();
        $result = $stmt->get_result();

        $remuneracoes_brutas = 0;
        $encargos_empresa = 0;
        $deducoes = 0;
        $liquido_pago = 0;

        while ($row = $result->fetch_assoc()) {
            $remuneracoes_brutas += floatval($row['remuneracoes_brutas']);
            $encargos_empresa += floatval($row['encargos_empresa']);
            $deducoes += floatval($row['deducoes']);
            $liquido_pago += floatval($row['liquido_pago']);
        }

        return [
            'remuneracoes_brutas' => $remuneracoes_brutas,
            'encargos_empresa' => $encargos_empresa,
            'deducoes' => $deducoes,
            'liquido_pago' => $liquido_pago
        ];
    }

    private function getDemonstracaoResultadosPorAno($empresaId, $year) {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM demonstracao_resultados
            WHERE empresa_id = ? AND exercicio_atual = ?
            LIMIT 1
        ");
        $stmt->bind_param("is", $empresaId, $year);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result ?? [];
    }
}
