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

require_once __DIR__ . '/../models/ComercialModel.php';
require_once __DIR__ . '/../config/connection.php';

session_start();

$model = new ComercialModel($conn);
$empresaId = $_SESSION['empresa_id'] ?? null;

if (!$empresaId) {
    echo json_encode(['success' => false, 'message' => 'Empresa não selecionada']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action) {
    $id = $_GET['id'] ?? null;
    $getActions = [
        'getComprasArtigo' => 'getComprasArtigo',
        'getComprasFornecedor' => 'getComprasFornecedor',
        'getComprasPeriodo' => 'getComprasPeriodo',
        'getVendasArtigo' => 'getVendasArtigo',
        'getVendasCliente' => 'getVendasCliente',
        'getVendasPeriodo' => 'getVendasPeriodo'
    ];

    if (isset($getActions[$action])) {
        $result = $model->{$getActions[$action]}($empresaId, $id);
        ob_clean();
        echo json_encode($result);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
        exit;
    }

    $data['empresa_id'] = $empresaId;
    $id = $data['id_original'] ?? null;
    unset($data['id_original']);

    $saveActions = [
        'saveCompraArtigo' => ['create' => 'createCompraArtigo', 'update' => 'updateCompraArtigo'],
        'saveCompraFornecedor' => ['create' => 'createCompraFornecedor', 'update' => 'updateCompraFornecedor'],
        'saveCompraPeriodo' => ['create' => 'createCompraPeriodo', 'update' => 'updateCompraPeriodo'],
        'saveVendaArtigo' => ['create' => 'createVendaArtigo', 'update' => 'updateVendaArtigo'],
        'saveVendaCliente' => ['create' => 'createVendaCliente', 'update' => 'updateVendaCliente'],
        'saveVendaPeriodo' => ['create' => 'createVendaPeriodo', 'update' => 'updateVendaPeriodo']
    ];

    if (isset($saveActions[$action])) {
        $method = $id ? $saveActions[$action]['update'] : $saveActions[$action]['create'];
        $res = $id ? $model->$method($id, $data) : $model->$method($data);
        ob_clean();
        echo json_encode($res);
        exit;
    }
}

// Ações de eliminação em lote
if ($_SERVER['REQUEST_METHOD'] === 'POST' && strpos($action, 'deleteMultiple') === 0) {
    $data = json_decode(file_get_contents('php://input'), true);

    if (empty($data['ids']) || !is_array($data['ids'])) {
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'IDs não fornecidos']);
        exit;
    }

    $multipleDeleteActions = [
        'deleteMultipleComprasArtigo' => 'deleteMultipleComprasArtigo',
        'deleteMultipleComprasFornecedor' => 'deleteMultipleComprasFornecedor',
        'deleteMultipleComprasPeriodo' => 'deleteMultipleComprasPeriodo',
        'deleteMultipleVendasArtigo' => 'deleteMultipleVendasArtigo',
        'deleteMultipleVendasCliente' => 'deleteMultipleVendasCliente',
        'deleteMultipleVendasPeriodo' => 'deleteMultipleVendasPeriodo'
    ];

    if (isset($multipleDeleteActions[$action])) {
        $res = $model->{$multipleDeleteActions[$action]}($empresaId, $data['ids']);
        ob_clean();
        echo json_encode($res);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE' || strpos($action, 'delete') === 0) {
    $id = $_GET['id'] ?? null;
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'ID obrigatório']);
        exit;
    }

    $deleteActions = [
        'deleteCompraArtigo' => 'deleteCompraArtigo',
        'deleteCompraFornecedor' => 'deleteCompraFornecedor',
        'deleteCompraPeriodo' => 'deleteCompraPeriodo',
        'deleteVendaArtigo' => 'deleteVendaArtigo',
        'deleteVendaCliente' => 'deleteVendaCliente',
        'deleteVendaPeriodo' => 'deleteVendaPeriodo'
    ];

    if (isset($deleteActions[$action])) {
        $result = $model->{$deleteActions[$action]}($id, $empresaId);
        ob_clean();
        echo json_encode($result);
        exit;
    }
}

ob_clean();
echo json_encode(['success' => false, 'message' => 'Ação desconhecida']);
