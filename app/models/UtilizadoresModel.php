<?php

class UtilizadoresModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }
    public function getAllUtilizadores() {
        try {
            $stmt = $this->conn->prepare("
                SELECT
                    id,
                    email,
                    nome,
                    tipo,
                    nif,
                    confirmado,
                    created_at_formatted as created_at,
                    CASE
                        WHEN confirmado = 1 THEN 'Confirmado'
                        ELSE 'Pendente'
                    END as status_display
                FROM vw_todos_utilizadores
                ORDER BY created_at DESC
            ");

            if (!$stmt) {
                throw new Exception("Erro ao preparar query: " . $this->conn->error);
            }

            $stmt->execute();
            $result = $stmt->get_result();

            $utilizadores = [];
            while ($row = $result->fetch_assoc()) {
                $utilizadores[] = [
                    'id' => (int)$row['id'],
                    'email' => $row['email'],
                    'nome' => $row['nome'],
                    'tipo' => $row['tipo'],
                    'nif' => $row['nif'],
                    'confirmado' => (int)$row['confirmado'],
                    'status_display' => $row['status_display'],
                    'created_at' => $row['created_at']
                ];
            }

            $stmt->close();
            return $utilizadores;

        } catch (Exception $e) {
            throw $e;
        }
    }
    public function criarUtilizador($data) {
        try {
            $this->conn->begin_transaction();

            $tipo = $data['tipo'] ?? '';
            $email = $data['email'] ?? '';
            $password = password_hash($data['password'] ?? '', PASSWORD_DEFAULT);

            // Verificar se email já existe
            $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $stmt->close();
                throw new Exception("Email já está registado no sistema");
            }
            $stmt->close();

            // Inserir na tabela users
            $stmt = $this->conn->prepare("
                INSERT INTO users (email, password, tipo, confirmado)
                VALUES (?, ?, ?, 1)
            ");
            $stmt->bind_param("sss", $email, $password, $tipo);
            $stmt->execute();
            $user_id = $stmt->insert_id;
            $stmt->close();

            // Inserir na tabela específica do tipo
            switch($tipo) {
                case 'empresa':
                    $this->criarEmpresa($user_id, $data);
                    break;
                case 'contabilista':
                    $this->criarContabilista($user_id, $data);
                    break;
                case 'consultor':
                    $this->criarConsultor($user_id, $data);
                    break;
                case 'admin':
                    $this->criarAdmin($user_id, $data);
                    break;
                default:
                    throw new Exception("Tipo de utilizador inválido");
            }

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Utilizador criado com sucesso',
                'user_id' => $user_id
            ];

        } catch (Exception $e) {
            $this->conn->rollback();
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    private function criarEmpresa($user_id, $data) {
        $stmt = $this->conn->prepare("
            INSERT INTO empresas (
                user_id, nome_empresa, nif_empresa, morada_empresa,
                contacto_empresa, capital_empresa, nipc_empresa,
                certidao_permanente, declaracao_atividade, cae_empresa
            ) VALUES (?, ?, ?, ?, ?, ?, ?, '', '', ?)
        ");

        // Mapear campos do formulário para os campos da tabela
        $nome_empresa = $data['nome'] ?? '';
        $nif_empresa = $data['nif'] ?? '';
        $morada_empresa = $data['morada'] ?? '';
        $contacto_empresa = $data['telefone'] ?? '';
        $capital = $data['capital_empresa'] ?? 0;
        $nipc = $data['nif'] ?? ''; // Usar NIF como NIPC se não fornecido
        $cae = $data['cae_empresa'] ?? '';

        $stmt->bind_param(
            "issssdss",
            $user_id,
            $nome_empresa,
            $nif_empresa,
            $morada_empresa,
            $contacto_empresa,
            $capital,
            $nipc,
            $cae
        );
        $stmt->execute();
        $stmt->close();
    }    private function criarContabilista($user_id, $data) {
        $stmt = $this->conn->prepare("
            INSERT INTO contabilistas (
                user_id, nome_contabilista, nif_contabilista,
                contacto_contabilista, num_occ
            ) VALUES (?, ?, ?, ?, ?)
        ");

        // Mapear campos do formulário para os campos da tabela
        $nome_contabilista = $data['nome'] ?? '';
        $nif_contabilista = $data['nif_contabilista'] ?? '';
        $contacto_contabilista = $data['telefone_contabilista'] ?? '';
        $num_occ = $data['numero_ordem'] ?? '';

        $stmt->bind_param(
            "issss",
            $user_id,
            $nome_contabilista,
            $nif_contabilista,
            $contacto_contabilista,
            $num_occ
        );
        $stmt->execute();
        $stmt->close();
    }    private function criarConsultor($user_id, $data) {
        $stmt = $this->conn->prepare("
            INSERT INTO consultores (
                user_id, nome_consultor, nif_consultor,
                contacto_consultor, morada_consultor, tp_consultor
            ) VALUES (?, ?, ?, ?, ?, ?)
        ");

        // Mapear campos do formulário para os campos da tabela
        $nome_consultor = $data['nome'] ?? '';
        $nif_consultor = $data['nif_consultor'] ?? '';
        $contacto_consultor = $data['telefone_consultor'] ?? '';
        $morada_consultor = $data['morada_consultor'] ?? '';
        $tp_consultor = $data['area_especializacao'] ?? '';

        $stmt->bind_param(
            "isssss",
            $user_id,
            $nome_consultor,
            $nif_consultor,
            $contacto_consultor,
            $morada_consultor,
            $tp_consultor
        );
        $stmt->execute();
        $stmt->close();
    }

    private function criarAdmin($user_id, $data) {
        $stmt = $this->conn->prepare("
            INSERT INTO admins (user_id, nome_admin, contacto_admin)
            VALUES (?, ?, ?)
        ");

        // Mapear campos do formulário para os campos da tabela
        $nome_admin = $data['nome'] ?? '';
        $contacto_admin = $data['contacto_admin'] ?? '';

        $stmt->bind_param(
            "iss",
            $user_id,
            $nome_admin,
            $contacto_admin
        );
        $stmt->execute();
        $stmt->close();
    }
    public function toggleStatus($user_id, $status) {
        try {
            $stmt = $this->conn->prepare("
                UPDATE users
                SET confirmado = ?
                WHERE id = ?
            ");

            $stmt->bind_param("ii", $status, $user_id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $stmt->close();
                return [
                    'success' => true,
                    'message' => 'Status alterado com sucesso'
                ];
            } else {
                $stmt->close();
                return [
                    'success' => false,
                    'message' => 'Utilizador não encontrado ou status já está definido'
                ];
            }

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Erro ao alterar status: ' . $e->getMessage()
            ];
        }
    }
    public function eliminarUtilizador($user_id) {
        try {
            $this->conn->begin_transaction();

            // Obter tipo de utilizador
            $stmt = $this->conn->prepare("SELECT tipo FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 0) {
                throw new Exception("Utilizador não encontrado");
            }

            $tipo = $result->fetch_assoc()['tipo'];
            $stmt->close();

            // Eliminar da tabela específica
            switch($tipo) {
                case 'empresa':
                    $stmt = $this->conn->prepare("DELETE FROM empresas WHERE user_id = ?");
                    break;
                case 'contabilista':
                    $stmt = $this->conn->prepare("DELETE FROM contabilistas WHERE user_id = ?");
                    break;
                case 'consultor':
                    $stmt = $this->conn->prepare("DELETE FROM consultores WHERE user_id = ?");
                    break;
                case 'admin':
                    $stmt = $this->conn->prepare("DELETE FROM admins WHERE user_id = ?");
                    break;
            }

            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->close();

            // Eliminar da tabela users
            $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->close();

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Utilizador eliminado com sucesso'
            ];

        } catch (Exception $e) {
            $this->conn->rollback();
            return [
                'success' => false,
                'message' => 'Erro ao eliminar utilizador: ' . $e->getMessage()
            ];
        }
    }
}

?>
