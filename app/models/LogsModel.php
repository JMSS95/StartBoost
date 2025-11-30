<?php

class LogsModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }


    private function getLogs($whereClause = '', $params = [], $types = '') {
        try {
            $sql = "
                SELECT
                    sl.id,
                    sl.user_id,
                    sl.empresa_id,
                    sl.acao,
                    sl.descricao,
                    sl.tipo,
                    sl.ip_address,
                    sl.user_agent,
                    sl.created_at,
                    COALESCE(u.email, 'Sistema') as email,
                    COALESCE(u.tipo, 'sistema') as tipo_utilizador,
                    COALESCE(
                        e.nome_empresa,
                        a.nome_admin,
                        c.nome_contabilista,
                        co.nome_consultor,
                        'Sistema'
                    ) as nome_utilizador
                FROM system_logs sl
                LEFT JOIN users u ON sl.user_id = u.id
                LEFT JOIN empresas e ON (u.id = e.user_id AND u.tipo = 'empresa')
                LEFT JOIN admins a ON (u.id = a.user_id AND u.tipo = 'admin')
                LEFT JOIN contabilistas c ON (u.id = c.user_id AND u.tipo = 'contabilista')
                LEFT JOIN consultores co ON (u.id = co.user_id AND u.tipo = 'consultor')
            ";

            if ($whereClause) {
                $sql .= " WHERE " . $whereClause;
            }

            $sql .= " ORDER BY sl.created_at DESC LIMIT 1000";

            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                throw new Exception("Erro ao preparar query: " . $this->conn->error);
            }

            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }

            $stmt->execute();
            $result = $stmt->get_result();
            $logs = [];

            while ($row = $result->fetch_assoc()) {
                $logs[] = [
                    'id' => $row['id'],
                    'user_id' => $row['user_id'],
                    'empresa_id' => $row['empresa_id'],
                    'email' => $row['email'],
                    'nome_utilizador' => $row['nome_utilizador'],
                    'tipo_utilizador' => $row['tipo_utilizador'],
                    'acao' => $row['acao'] ?? '',
                    'descricao' => $row['descricao'] ?? '',
                    'tipo' => $row['tipo'] ?? 'info',
                    'ip_address' => $row['ip_address'] ?? '',
                    'user_agent' => $row['user_agent'] ?? '',
                    'created_at' => $row['created_at'],
                    'data' => date('d/m/Y H:i:s', strtotime($row['created_at']))
                ];
            }

            $stmt->close();

            return [
                'success' => true,
                'data' => $logs,
                'total' => count($logs)
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Erro ao buscar logs: ' . $e->getMessage()
            ];
        }
    }

    public function getAllLogs() {
        return $this->getLogs();
    }

    public function getLogsByTipo($tipo) {
        return $this->getLogs('sl.tipo = ?', [$tipo], 's');
    }

    public function getLogsByTipoUtilizador($tipo_utilizador) {
        return $this->getLogs('u.tipo = ?', [$tipo_utilizador], 's');
    }

    public function limparLogsAntigos($dias = 90) {
        try {
            $stmt = $this->conn->prepare("
                DELETE FROM system_logs
                WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)
            ");

            if (!$stmt) {
                throw new Exception("Erro ao preparar query: " . $this->conn->error);
            }

            $stmt->bind_param("i", $dias);
            $stmt->execute();
            $affected = $stmt->affected_rows;
            $stmt->close();

            return [
                'success' => true,
                'message' => "$affected logs antigos foram removidos",
                'registos_removidos' => $affected
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Erro ao limpar logs: ' . $e->getMessage()
            ];
        }
    }

    public function getEstatisticasLogs() {
        try {
            $stmt = $this->conn->prepare("
                SELECT
                    COUNT(*) as total,
                    SUM(CASE WHEN tipo = 'login' THEN 1 ELSE 0 END) as total_logins,
                    SUM(CASE WHEN tipo = 'logout' THEN 1 ELSE 0 END) as total_logouts,
                    SUM(CASE WHEN tipo = 'error' THEN 1 ELSE 0 END) as total_erros,
                    SUM(CASE WHEN tipo = 'info' THEN 1 ELSE 0 END) as total_info,
                    SUM(CASE WHEN tipo = 'registro' THEN 1 ELSE 0 END) as total_registros,
                    SUM(CASE WHEN tipo = 'upload' THEN 1 ELSE 0 END) as total_uploads,
                    SUM(CASE WHEN tipo = 'edit' THEN 1 ELSE 0 END) as total_edicoes,
                    SUM(CASE WHEN tipo = 'delete' THEN 1 ELSE 0 END) as total_deletes,
                    SUM(CASE WHEN tipo = 'acesso_negado' THEN 1 ELSE 0 END) as total_acessos_negados
                FROM system_logs
            ");

            if (!$stmt) {
                throw new Exception("Erro ao preparar query: " . $this->conn->error);
            }

            $stmt->execute();
            $result = $stmt->get_result();
            $stats = $result->fetch_assoc();
            $stmt->close();

            return [
                'success' => true,
                'data' => $stats
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Erro ao buscar estatísticas: ' . $e->getMessage()
            ];
        }
    }
}
