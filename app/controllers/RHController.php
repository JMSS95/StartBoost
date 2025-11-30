<?php


// Limpar qualquer output antes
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

require_once __DIR__ . '/../models/RHModel.php';
require_once __DIR__ . '/../config/connection.php';

session_start();

$model = new RHModel($conn);
$empresaId = $_SESSION['empresa_id'] ?? null;

if (!$empresaId) {
    echo json_encode(['success' => false, 'message' => 'Empresa não selecionada']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action) {
    $getActions = [
        'getColaboradores' => 'getColaboradores',
        'getVencimentos' => 'getVencimentos',
        'getProcessamentos' => 'getProcessamentos'
    ];

    if (isset($getActions[$action])) {
        $param = null;
        if ($action === 'getColaboradores') {
            $param = $_GET['contrato'] ?? null;
        } else {
            $param = $_GET['id'] ?? null;
        }

        $data = $model->{$getActions[$action]}($empresaId, $param);
        ob_clean();
        echo json_encode(['success' => true, 'data' => $data]);
        exit;
    }
}

// POST requests (save)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
        exit;
    }

    $data['empresa_id'] = $empresaId;

    $saveActions = [
        'saveColaborador' => ['create' => 'createColaborador', 'update' => 'updateColaborador', 'key' => 'contrato_original'],
        'saveVencimento' => ['create' => 'createVencimento', 'update' => 'updateVencimento', 'key' => 'id_original'],
        'saveProcessamento' => ['create' => 'createProcessamento', 'update' => 'updateProcessamento', 'key' => 'id_original']
    ];

    if (isset($saveActions[$action])) {
        $keyField = $saveActions[$action]['key'];
        $keyValue = $data[$keyField] ?? null;
        unset($data[$keyField]);

        $method = $keyValue ? $saveActions[$action]['update'] : $saveActions[$action]['create'];
        $res = $keyValue ? $model->$method($keyValue, $data) : $model->$method($data);
        ob_clean();
        echo json_encode($res);
        exit;
    }

    // Eliminação múltipla
    $multipleDeleteActions = [
        'deleteMultipleColaboradores' => ['method' => 'deleteMultipleColaboradores', 'key' => 'contratos'],
        'deleteMultipleVencimentos' => ['method' => 'deleteMultipleVencimentos', 'key' => 'ids'],
        'deleteMultipleProcessamentos' => ['method' => 'deleteMultipleProcessamentos', 'key' => 'ids']
    ];

    if (isset($multipleDeleteActions[$action])) {
        $config = $multipleDeleteActions[$action];
        $items = $data[$config['key']] ?? [];

        if (empty($items) || !is_array($items)) {
            ob_clean();
            echo json_encode(['success' => false, 'message' => ucfirst($config['key']) . ' não fornecidos']);
            exit;
        }

        $res = $model->{$config['method']}($empresaId, $items);
        ob_clean();
        echo json_encode($res);
        exit;
    }
}

// DELETE requests
if ($_SERVER['REQUEST_METHOD'] === 'DELETE' || strpos($action, 'delete') === 0) {
    $deleteActions = [
        'deleteColaborador' => ['method' => 'deleteColaborador', 'param' => 'contrato'],
        'deleteVencimento' => ['method' => 'deleteVencimento', 'param' => 'id'],
        'deleteProcessamento' => ['method' => 'deleteProcessamento', 'param' => 'id']
    ];

    if (isset($deleteActions[$action])) {
        $config = $deleteActions[$action];
        $paramValue = $_GET[$config['param']] ?? null;

        if (!$paramValue) {
            ob_clean();
            echo json_encode(['success' => false, 'message' => ucfirst($config['param']) . ' não fornecido']);
            exit;
        }

        $res = ($config['param'] === 'contrato')
            ? $model->{$config['method']}($empresaId, $paramValue)
            : $model->{$config['method']}($paramValue, $empresaId);

        ob_clean();
        echo json_encode($res);
        exit;
    }
}

ob_clean();
echo json_encode(['success' => false, 'message' => 'Ação desconhecida']);
