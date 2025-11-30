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

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../models/DashboardExecutivoModel.php';

$empresaId = $_SESSION['empresa_id'] ?? null;
$response = ['success' => false, 'message' => 'Unknown action'];

if (!$empresaId) {
    echo json_encode(['success' => false, 'message' => 'Empresa não selecionada']);
    exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : 'all';
$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

try {
    $model = new DashboardExecutivoModel($conn);

    if ($action === 'all') {
        $data = $model->getAllData($empresaId, $year);

        $data['kpi'] = [
            'totalAtivo' => $model->getTotalAtivo($empresaId, $year),
            'totalPassivo' => $model->getTotalPassivo($empresaId, $year),
            'capitalProprio' => $model->getCapitalProprio($empresaId, $year),
            'resultadoLiquido' => $model->getResultadoLiquido($empresaId, $year),
            'vendas' => $model->getVendas($empresaId, $year),
            'custos' => $model->getCustos($empresaId, $year),
            'margem' => $model->getMargem($empresaId, $year)
        ];

        $response = ['success' => true, 'data' => $data];
    } else {
        $response = ['success' => false, 'message' => 'Invalid action'];
    }
} catch (Exception $e) {
    $response = ['success' => false, 'message' => $e->getMessage()];
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
