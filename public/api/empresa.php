<?php

session_start();

header('Content-Type: application/json; charset=utf-8');

// Verificar se está logado como contabilista
if(!isset($_SESSION['contabilista']) || !$_SESSION['contabilista']) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Não autorizado. Sessão inválida.'
    ]);
    exit;
}

// Operação: alternar empresa
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['op']) && $_POST['op'] === 'alternarEmpresa') {

    $empresa_id = $_POST['empresa_id'] ?? null;
    $user_id = $_SESSION['user_id'] ?? null;

    if(!$empresa_id) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID da empresa não fornecido'
        ]);
        exit;
    }

    if(!$user_id) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID do utilizador não encontrado na sessão'
        ]);
        exit;
    }

    // Conectar à base de dados
    require_once __DIR__ . '/../../app/config/connection.php';

    // Contabilista tem acesso a TODAS as empresas - apenas verificar se existe
    $query = $conn->prepare("
        SELECT id, nome_empresa
        FROM empresas
        WHERE id = ?
    ");

    $query->bind_param("i", $empresa_id);
    $query->execute();
    $result = $query->get_result();

    if($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Atualizar sessão
        $_SESSION['empresa_id'] = $row['id'];
        $_SESSION['nome_empresa'] = $row['nome_empresa'];

        echo json_encode([
            'success' => true,
            'message' => 'Empresa alterada com sucesso',
            'empresa' => [
                'id' => $row['id'],
                'nome' => $row['nome_empresa']
            ]
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Empresa não encontrada'
        ]);
    }

    $query->close();
    $conn->close();
    exit;
}

// Método não suportado
http_response_code(405);
echo json_encode([
    'success' => false,
    'message' => 'Método não permitido'
]);
