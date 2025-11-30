<?php
class RhDashboardModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }
    public function getKPIs($empresa_id) {
        $sql = "SELECT
                    total_remuneracoes,
                    total_valor_liquido as total_liquido,
                    custo_total_empresa as custo_total,
                    total_colaboradores
                FROM vw_relatorio_rh_mensal
                WHERE empresa_id = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $empresa_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            return [
                'total_remuneracoes' => floatval($row['total_remuneracoes']),
                'total_liquido' => floatval($row['total_liquido']),
                'custo_total' => floatval($row['custo_total']),
                'total_colaboradores' => intval($row['total_colaboradores'])
            ];
        }

        return [
            'total_remuneracoes' => 0,
            'total_liquido' => 0,
            'custo_total' => 0,
            'total_colaboradores' => 0
        ];
    }

    public function getMapaVencimentos($empresa_id) {
        $sql = "SELECT
                    id,
                    periodo,
                    contrato,
                    colaborador,
                    retribuicao_base as vencimento_base,
                    subsidio_alimentacao,
                    trabalho_suplementar,
                    subsidio_ferias,
                    subsidio_natal,
                    outras_remuneracoes,
                    total_remuneracoes,
                    imposto,
                    contribuicao,
                    quotizacao,
                    seguro,
                    iva_colaborador,
                    outras_deducoes,
                    total_deducoes,
                    valor_liquido,
                    encargos_contribuicoes,
                    encargos_seguros,
                    outros_encargos,
                    total_encargos,
                    custo_total,
                    'Colaborador' as tipo_contrato
                FROM mapa_vencimentos
                WHERE empresa_id = ?
                ORDER BY custo_total DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $empresa_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            // Converter valores numéricos
            foreach ($row as $key => $value) {
                if (is_numeric($value) && $key !== 'id') {
                    $row[$key] = floatval($value);
                }
            }
            $rows[] = $row;
        }

        return $rows;
    }

    public function getProcessamentos($empresa_id) {
        $sql = "SELECT
                    id,
                    periodo,
                    momento_processamento,
                    data_fecho_pagamento,
                    contrato,
                    colaborador,
                    tipo_mov,
                    movimento,
                    classificacao_remuneracao,
                    quantidade,
                    valor_remuneracao,
                    encargo_remuneracao,
                    valor_sujeito_deducao,
                    valor_deducao,
                    encargo_deducao
                FROM processamentos
                WHERE empresa_id = ?
                ORDER BY colaborador, periodo";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $empresa_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            // Converter valores numéricos
            foreach ($row as $key => $value) {
                if (is_numeric($value) && $key !== 'id') {
                    if (strpos($value, '.') !== false) {
                        $row[$key] = floatval($value);
                    } else {
                        $row[$key] = intval($value);
                    }
                }
            }
            $rows[] = $row;
        }

        return $rows;
    }

    public function getTop5Colaboradores($empresa_id) {
        $sql = "SELECT
                    colaborador,
                    contrato,
                    custo_total,
                    percentagem_custo,
                    ranking
                FROM vw_top_colaboradores_custo
                WHERE empresa_id = ?
                AND periodo = (
                    SELECT periodo
                    FROM mapa_vencimentos
                    WHERE empresa_id = ?
                    ORDER BY STR_TO_DATE(CONCAT(periodo, '-01'), '%Y-%m-%d') DESC
                    LIMIT 1
                )
                AND ranking <= 5
                ORDER BY ranking ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $empresa_id, $empresa_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = [
                'colaborador' => $row['colaborador'],
                'contrato' => $row['contrato'],
                'custo_total' => floatval($row['custo_total']),
                'percentagem_custo' => floatval($row['percentagem_custo']),
                'ranking' => intval($row['ranking'])
            ];
        }

        return $rows;
    }

    public function getPesoRelativoTop5($empresa_id) {
        // VIEW já tem percentagem calculada
        return $this->getTop5Colaboradores($empresa_id);
    }

    public function getEvolucaoMensal($empresa_id) {
        $sql = "SELECT
                    periodo,
                    COALESCE(SUM(total_remuneracoes), 0) as total_remuneracoes,
                    COALESCE(SUM(valor_liquido), 0) as total_liquido,
                    COALESCE(SUM(custo_total), 0) as custo_total,
                    COUNT(DISTINCT contrato) as num_colaboradores
                FROM mapa_vencimentos
                WHERE empresa_id = ?
                GROUP BY periodo
                ORDER BY periodo";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $empresa_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = [
                'periodo' => $row['periodo'],
                'total_remuneracoes' => floatval($row['total_remuneracoes']),
                'total_liquido' => floatval($row['total_liquido']),
                'custo_total' => floatval($row['custo_total']),
                'num_colaboradores' => intval($row['num_colaboradores'])
            ];
        }

        return $rows;
    }

    public function getAllData($empresa_id) {
        $top5 = $this->getTop5Colaboradores($empresa_id);

        $top5Labels = [];
        $top5Values = [];
        $pesoRelativoLabels = [];
        $pesoRelativoValues = [];

        foreach ($top5 as $item) {
            $top5Labels[] = $item['colaborador'];
            $top5Values[] = $item['custo_total'];
            $pesoRelativoLabels[] = $item['colaborador'];
            $pesoRelativoValues[] = round($item['percentagem_custo'], 2);
        }

        return [
            'kpi' => $this->getKPIs($empresa_id), // Singular (match JS)
            'tables' => [
                'mapa_vencimentos' => $this->getMapaVencimentos($empresa_id),
                'processamentos' => $this->getProcessamentos($empresa_id)
            ],
            'charts' => [
                'top5_colaboradores' => [
                    'labels' => $top5Labels,
                    'values' => $top5Values
                ],
                'peso_relativo_top5' => [
                    'labels' => $pesoRelativoLabels,
                    'values' => $pesoRelativoValues
                ]
            ],
            'evolucao_mensal' => $this->getEvolucaoMensal($empresa_id)
        ];
    }
}
