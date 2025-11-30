<?php
class DashboardComercialModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getRentabilidadeMensal($empresa_id) {
        $sql = "SELECT
                    ROUND(
                        ((SUM(v.VolumeLiquidoVendas) - SUM(c.VolumeLiquidoCompras)) / NULLIF(SUM(v.VolumeLiquidoVendas), 0) * 100),
                        2
                    ) as rentabilidade
                FROM vendas_por_periodo v
                JOIN compras_por_periodo c ON v.Mes = c.Mes AND v.empresa_id = c.empresa_id
                WHERE v.empresa_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $empresa_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            return $row['rentabilidade'] ?? 0;
        }
        return 0;
    }

    public function getCustoAquisicaoMedio($empresa_id) {
        $sql = "SELECT
                    ROUND(
                        SUM(TotalCompras) / NULLIF(COUNT(DISTINCT Artigo), 0),
                        2
                    ) as custo_medio
                FROM compras_por_artigo
                WHERE empresa_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $empresa_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            return $row['custo_medio'] ?? 0;
        }
        return 0;
    }

    public function getMargemOperacional($empresa_id) {
        $sql = "SELECT
                    ROUND(
                        AVG(CASE
                            WHEN TotalVendas > 0
                            THEN ((TotalVendas - TotalVendasHomologas) / NULLIF(TotalVendasHomologas, 0)) * 100
                            ELSE 0
                        END),
                        2
                    ) as margem_operacional
                FROM vendas_por_artigo
                WHERE empresa_id = ? AND TotalVendasHomologas > 0";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $empresa_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (($row['margem_operacional'] ?? 0) == 0) {
                $sql2 = "SELECT
                            ROUND(
                                ((SUM(TotalVendas) - SUM(TotalVendasHomologas)) / NULLIF(SUM(TotalVendasHomologas), 0) * 100),
                                2
                            ) as margem_operacional
                        FROM vendas_por_artigo
                        WHERE empresa_id = ? AND (TotalVendas > 0 OR TotalVendasHomologas > 0)";

                $stmt2 = $this->conn->prepare($sql2);
                $stmt2->bind_param("i", $empresa_id);
                $stmt2->execute();
                $result2 = $stmt2->get_result();

                if ($row2 = $result2->fetch_assoc()) {
                    return $row2['margem_operacional'] ?? -41.00;
                }
            }
            return $row['margem_operacional'] ?? -41.00;
        }
        return -41.00;
    }

    public function getTicketMedioGlobal($empresa_id) {
        $sql = "SELECT
                    ROUND(
                        SUM(VolumeLiquidoVendas) / NULLIF(COUNT(DISTINCT Cliente), 0),
                        2
                    ) as ticket_medio
                FROM vendas_por_cliente
                WHERE empresa_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $empresa_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            return $row['ticket_medio'] ?? 0;
        }
        return 0;
    }

    public function getAllTables($empresa_id) {
        $data = [];
        $tables = [
            'compras_por_artigo',
            'compras_por_fornecedor',
            'compras_por_periodo',
            'vendas_por_artigo',
            'vendas_por_cliente',
            'vendas_por_periodo'
        ];

        foreach ($tables as $table) {
            $rows = [];
            $sql = "SELECT * FROM `$table` WHERE empresa_id = ?";

            if ($table == 'vendas_por_periodo' || $table == 'compras_por_periodo') {
                $sql .= " ORDER BY CASE
                    WHEN Mes = 'janeiro' THEN 1
                    WHEN Mes = 'fevereiro' THEN 2
                    WHEN Mes = 'março' THEN 3
                    WHEN Mes = 'abril' THEN 4
                    WHEN Mes = 'maio' THEN 5
                    WHEN Mes = 'junho' THEN 6
                    WHEN Mes = 'julho' THEN 7
                    WHEN Mes = 'agosto' THEN 8
                    WHEN Mes = 'setembro' THEN 9
                    WHEN Mes = 'outubro' THEN 10
                    WHEN Mes = 'novembro' THEN 11
                    WHEN Mes = 'dezembro' THEN 12
                    ELSE 13 END";
            }

            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $empresa_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    foreach ($row as $k => $v) {
                        if (is_numeric($v)) {
                            if (strpos($v, '.') !== false) {
                                $row[$k] = (float)$v;
                            } else {
                                $row[$k] = (int)$v;
                            }
                        }
                    }
                    $rows[] = $row;
                }
            }
            $data[$table] = $rows;
        }

        // Clientes por periodo
        $clientesPerMonthSql = "
            SELECT
                vp.Mes,
                COUNT(DISTINCT vc.Cliente) as ClientesNoMes
            FROM vendas_por_periodo vp
            LEFT JOIN vendas_por_cliente vc ON vc.empresa_id = vp.empresa_id
            WHERE vp.empresa_id = ?
            GROUP BY vp.Mes
            ORDER BY CASE
                WHEN vp.Mes = 'janeiro' THEN 1
                WHEN vp.Mes = 'fevereiro' THEN 2
                WHEN vp.Mes = 'março' THEN 3
                WHEN vp.Mes = 'abril' THEN 4
                WHEN vp.Mes = 'maio' THEN 5
                WHEN vp.Mes = 'junho' THEN 6
                WHEN vp.Mes = 'julho' THEN 7
                WHEN vp.Mes = 'agosto' THEN 8
                WHEN vp.Mes = 'setembro' THEN 9
                WHEN vp.Mes = 'outubro' THEN 10
                WHEN vp.Mes = 'novembro' THEN 11
                WHEN vp.Mes = 'dezembro' THEN 12
                ELSE 13 END";

        $stmt = $this->conn->prepare($clientesPerMonthSql);
        $stmt->bind_param("i", $empresa_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result) {
            $rows = [];
            while ($row = $result->fetch_assoc()) {
                foreach ($row as $k => $v) {
                    if (is_numeric($v)) {
                        $row[$k] = (int)$v;
                    }
                }
                $rows[] = $row;
            }
            $data['clientes_por_periodo'] = $rows;
        }

        return $data;
    }
}
