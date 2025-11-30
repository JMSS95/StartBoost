<?php

// Limpar buffer
ob_start();

// Headers
header('Content-Type: application/json; charset=utf-8');

// Error handler
set_error_handler(function($errno, $errstr, $errfile, $errline){
    ob_clean();
    echo json_encode([
        "success" => false,
        "message" => "Erro no servidor. Tente novamente."
    ]);
    exit;
});

// Session
session_start();

//Resposta JSON
function resposta($success, $message, $data = null, $code = 200) {
    ob_clean();
    http_response_code($code);
    $response = ['success' => $success, 'message' => $message];
    if ($data !== null) $response = array_merge($response, $data);
    echo json_encode($response);
    exit;
}

// Verificar autenticação admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    resposta(false, 'Acesso negado. Apenas administradores podem acessar logs.', null, 403);
}

// Requires
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../models/LogsModel.php';

$logsModel = new LogsModel($conn);
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? null;

// Mapeamento de ações GET
$getActions = [
    'estatisticas' => fn() => $logsModel->getEstatisticasLogs()
];

try {
    if ($method === 'GET') {
        // Ação específica
        if ($action && isset($getActions[$action])) {
            $result = $getActions[$action]();
            ob_clean();
            echo json_encode($result);
            exit;
        }

        // Filtros
        if (isset($_GET['tipo']) && !empty($_GET['tipo'])) {
            $result = $logsModel->getLogsByTipo($_GET['tipo']);
        } elseif (isset($_GET['tipo_utilizador']) && !empty($_GET['tipo_utilizador'])) {
            $result = $logsModel->getLogsByTipoUtilizador($_GET['tipo_utilizador']);
        } else {
            $result = $logsModel->getAllLogs();
        }

        ob_clean();
        echo json_encode($result);
        exit;
    }

    if ($method === 'DELETE') {
        $dias = isset($_GET['dias']) ? intval($_GET['dias']) : 90;
        $result = $logsModel->limparLogsAntigos($dias);
        ob_clean();
        echo json_encode($result);
        exit;
    }

    resposta(false, 'Método não permitido', null, 405);

} catch (Exception $e) {
    resposta(false, 'Erro no servidor: ' . $e->getMessage(), null, 500);
}
?>
