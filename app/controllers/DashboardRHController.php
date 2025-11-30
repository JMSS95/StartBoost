<?php

ob_start();

// Garantir que estamos a enviar JSON
header('Content-Type: application/json; charset=utf-8');

// Error handler
set_error_handler(function($errno, $errstr, $errfile, $errline){
    ob_clean();
    echo json_encode([
        "success" => false,
        "message" => "Erro PHP: $errstr em $errfile:$errline"
    ]);
    exit;
});

require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../models/RhDashboardModel.php';

session_start();

$empresaId = $_SESSION['empresa_id'] ?? null;
$response = ['success' => false, 'message' => 'Unknown action'];

if (!$empresaId) {
    echo json_encode(['success' => false, 'message' => 'Empresa não selecionada']);
    exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : 'all';

try {
    $model = new RhDashboardModel($conn);

    if ($action === 'all') {
        // Retorna todos os dados do dashboard RH
        $data = $model->getAllData($empresaId);
        $response = ['success' => true, 'data' => $data];
    } else {
        $response = ['success' => false, 'message' => 'Invalid action'];
    }
} catch (Exception $e) {
    $response = ['success' => false, 'message' => $e->getMessage()];
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
