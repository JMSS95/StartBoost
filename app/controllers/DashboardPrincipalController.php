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
require_once __DIR__ . '/../models/DashboardPrincipalModel.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$empresaId = $_SESSION['empresa_id'] ?? null;
$response = ['success' => false, 'message' => 'Unknown action'];

if (!$empresaId) {
    echo json_encode(['success' => false, 'message' => 'Empresa não selecionada']);
    exit;
}

$action = $_GET['action'] ?? '';
$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

$model = new DashboardPrincipalModel($conn);

switch ($action) {
    case 'kpis':
        $data = $model->getKPIs($empresaId, $year);
        $response = ['success' => true, 'data' => $data];
        break;

    case 'alertas':
        $data = $model->getAlertasFiscais($empresaId, $year);
        $response = ['success' => true, 'data' => $data];
        break;

    case 'visao-integrada':
        $data = $model->getVisaoIntegrada($empresaId, $year);
        $response = ['success' => true, 'data' => $data];
        break;

    case 'rentabilidade':
        $data = $model->getRentabilidade($empresaId, $year);
        $response = ['success' => true, 'data' => $data];
        break;

    case 'cashflow':
        $data = $model->getCashFlow($empresaId, $year);
        $response = ['success' => true, 'data' => $data];
        break;

    case 'custos-rh':
        $data = $model->getCustosRH($empresaId, $year);
        $response = ['success' => true, 'data' => $data];
        break;

    default:
        $response = ['success' => false, 'message' => 'Invalid action'];
        break;
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
