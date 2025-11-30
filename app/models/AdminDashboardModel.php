<?php

class AdminDashboardModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getEstatisticasSistema() {
        try {
            $stats = [
                'empresas' => 0,
                'contabilistas' => 0,
                'consultores' => 0,
                'admins' => 0,
                'total' => 0
            ];

            // Contar por tipo de utilizador
            $stmt = $this->conn->prepare("
                SELECT tipo, COUNT(*) as total
                FROM users
                WHERE confirmado = 1
                GROUP BY tipo
            ");

            if (!$stmt) {
                throw new Exception("Erro ao preparar query: " . $this->conn->error);
            }

            $stmt->execute();
            $result = $stmt->get_result();

            while ($row = $result->fetch_assoc()) {
                switch($row['tipo']) {
                    case 'empresa':
                        $stats['empresas'] = (int)$row['total'];
                        break;
                    case 'contabilista':
                        $stats['contabilistas'] = (int)$row['total'];
                        break;
                    case 'consultor':
                        $stats['consultores'] = (int)$row['total'];
                        break;
                    case 'admin':
                        $stats['admins'] = (int)$row['total'];
                        break;
                }
            }

            $stmt->close();
            $stats['total'] = $stats['empresas'] + $stats['contabilistas'] + $stats['consultores'];

            return $stats;

        } catch (Exception $e) {
            return [
                'empresas' => 0,
                'contabilistas' => 0,
                'consultores' => 0,
                'admins' => 0,
                'total' => 0
            ];
        }
    }

    public function getUltimasAtividades($limit = 10) {
        try {
            $stmt = $this->conn->prepare("
                SELECT
                    sl.id,
                    sl.tipo_evento,
                    sl.descricao,
                    sl.user_id,
                    sl.created_at,
                    u.email,
                    u.tipo as tipo_user
                FROM system_logs sl
                LEFT JOIN users u ON sl.user_id = u.id
                ORDER BY sl.created_at DESC
                LIMIT ?
            ");

            if (!$stmt) {
                throw new Exception("Erro ao preparar query: " . $this->conn->error);
            }

            $stmt->bind_param("i", $limit);
            $stmt->execute();
            $result = $stmt->get_result();

            $atividades = [];
            while ($row = $result->fetch_assoc()) {
                $atividades[] = [
                    'id' => $row['id'],
                    'tipo_evento' => $row['tipo_evento'],
                    'descricao' => $row['descricao'],
                    'user_id' => $row['user_id'],
                    'email' => $row['email'],
                    'tipo_user' => $row['tipo_user'],
                    'data' => $row['created_at']
                ];
            }

            $stmt->close();
            return $atividades;

        } catch (Exception $e) {
            return [];
        }
    }
    public function getUtilizadoresNovos() {
        try {
            $stmt = $this->conn->prepare("
                SELECT COUNT(*) as total
                FROM users
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                AND confirmado = 1
            ");

            if (!$stmt) {
                throw new Exception("Erro ao preparar query: " . $this->conn->error);
            }

            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();

            return (int)($row['total'] ?? 0);

        } catch (Exception $e) {
            return 0;
        }
    }
    public function getUtilizadoresPendentes() {
        try {
            $stmt = $this->conn->prepare("
                SELECT COUNT(*) as total
                FROM users
                WHERE confirmado = 0
            ");

            if (!$stmt) {
                throw new Exception("Erro ao preparar query: " . $this->conn->error);
            }

            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();

            return (int)($row['total'] ?? 0);

        } catch (Exception $e) {
            return 0;
        }
    }

    public function getEmpresasRecentes($limit = 5) {
        try {
            $stmt = $this->conn->prepare("
                SELECT
                    e.id,
                    e.nome_empresa,
                    e.nif_empresa,
                    e.email,
                    e.created_at,
                    u.email as user_email,
                    u.confirmado
                FROM empresas e
                INNER JOIN users u ON e.user_id = u.id
                ORDER BY e.created_at DESC
                LIMIT ?
            ");

            if (!$stmt) {
                throw new Exception("Erro ao preparar query: " . $this->conn->error);
            }

            $stmt->bind_param("i", $limit);
            $stmt->execute();
            $result = $stmt->get_result();

            $empresas = [];
            while ($row = $result->fetch_assoc()) {
                $empresas[] = [
                    'id' => $row['id'],
                    'nome' => $row['nome_empresa'],
                    'nif' => $row['nif_empresa'],
                    'email' => $row['email'] ?? $row['user_email'],
                    'confirmado' => (bool)$row['confirmado'],
                    'data_registo' => $row['created_at']
                ];
            }

            $stmt->close();
            return $empresas;

        } catch (Exception $e) {
            return [];
        }
    }
}

?>
