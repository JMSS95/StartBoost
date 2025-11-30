<?php

ob_start();

// Headers
header('Content-Type: application/json; charset=utf-8');

// Error Handling
ini_set('display_errors', 0);
error_reporting(0);

set_error_handler(function($errno, $errstr, $errfile, $errline){
    ob_clean();
    echo json_encode([
        "success" => false,
        "message" => "Erro no servidor. Tente novamente."
    ]);
    exit;
});

// Requires
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../models/ContabilistaModel.php';

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inicialização
$model = new Contabilista($conn);
$action = $_POST['action'] ?? $_GET['action'] ?? $_POST['op'] ?? $_GET['op'] ?? $_REQUEST['op'] ?? null;
$method = $_SERVER['REQUEST_METHOD'];

// Resposta JSON
function resposta($success, $message, $data = null) {
    ob_clean();
    $response = ['success' => $success, 'message' => $message];
    if ($data !== null) $response['data'] = $data;
    echo json_encode($response);
    exit;
}

// Helper: Validar método
function validarMetodo($esperado) {
    global $method;
    if ($method !== $esperado) {
        resposta(false, "Método não permitido. Use $esperado.");
    }
}

// Padronizar resposta antiga
function padronizarResposta($result) {
    if (is_string($result)) {
        $decoded = json_decode($result, true);
        if ($decoded && isset($decoded['flag'])) {
            return [
                'success' => $decoded['flag'],
                'message' => $decoded['msg'] ?? $decoded['message'] ?? 'Operação realizada',
                'data' => $decoded['data'] ?? null
            ];
        }
        return json_decode($result, true) ?? ['success' => false, 'message' => 'Resposta inválida'];
    }
    return $result;
}

// Validação de action
if (!$action) {
    resposta(false, "Parâmetro 'action' ou 'op' não fornecido");
}

// Mapeamento de ações
$acoes = [
    '1' => 'register',
    '2' => 'login',
    '3' => 'logout',
    '4' => 'getEmpresas',
    '5' => 'confirm-email',
    '6' => 'register-by-token',
    'alternarEmpresa' => 'switch-empresa'
];

// Normalizar action
$action = $acoes[$action] ?? $action;

// Normalizar action
$action = $acoes[$action] ?? $action;

// Try-Catch Principal
try {
    switch ($action) {
        case 'register':
            validarMetodo('POST');
            $result = $model->registoConta($_POST);
            ob_clean();
            echo json_encode(padronizarResposta($result));
            break;

        case 'login':
            resposta(false, 'Use AuthController para login. Endpoint: /app/controllers/AuthController.php?op=2');
            break;

        case 'logout':
            $model->logout();
            header('Location: /StartBoostV2/app/views/auth/login.php');
            exit;

        case 'getEmpresas':
            resposta(false, 'Funcionalidade em desenvolvimento. Método getEmpresas() não implementado.');
            break;

        case 'confirm-email':
            $token = $_GET['token'] ?? null;
            if (!$token) resposta(false, 'Token não fornecido');
            $result = $model->confirmarEmail($token);
            ob_clean();
            echo json_encode(padronizarResposta($result));
            break;

        case 'register-by-token':
            validarMetodo('POST');
            $token = $_GET['token'] ?? null;
            if (!$token) resposta(false, 'Token não fornecido');
            $result = $model->registoPorToken($token, $_POST);
            ob_clean();
            echo json_encode(padronizarResposta($result));
            break;

        case 'switch-empresa':
            validarMetodo('POST');
            $empresa_id = $_POST['empresa_id'] ?? null;
            if (!$empresa_id) resposta(false, 'ID da empresa não fornecido');

            $stmt = $conn->prepare("SELECT nome_empresa FROM empresas WHERE id = ?");
            $stmt->bind_param("i", $empresa_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $_SESSION['empresa_id'] = $empresa_id;
                $_SESSION['nome_empresa'] = $row['nome_empresa'];
                $stmt->close();
                resposta(true, 'Empresa alterada com sucesso');
            } else {
                $stmt->close();
                resposta(false, 'Empresa não encontrada');
            }
            break;

        default:
            resposta(false, 'Operação inválida. Ações: register, getEmpresas, confirm-email, register-by-token, switch-empresa');
    }
} catch (Exception $e) {
    resposta(false, 'Erro no servidor: ' . $e->getMessage());
}
?>
