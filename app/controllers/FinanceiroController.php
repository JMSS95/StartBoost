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

require_once __DIR__ . '/../models/FinanceiroModel.php';
require_once __DIR__ . '/../config/connection.php';

session_start();

$model = new FinanceiroModel($conn);
$empresaId = $_SESSION['empresa_id'] ?? null;
$userId = $_SESSION['user_id'] ?? null;

if (!$empresaId) {
    echo json_encode(['success' => false, 'message' => 'Empresa nÃ£o selecionada']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$tipo = $_GET['tipo'] ?? $_POST['tipo'] ?? '';
$ano = $_GET['ano'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($action === 'get') {
        $data = $tipo === 'balancete' ? $model->getBalancete($empresaId, $ano) :
                ($tipo === 'balanco' ? $model->getBalanco($empresaId, $ano) :
                ($tipo === 'dr' ? $model->getDemonstracaoResultados($empresaId, $ano) : []));
        echo json_encode(['success' => true, 'data' => $data]);
    } elseif ($action === 'anos') {
        $anos = $tipo === 'balancete' ? $model->getAnosBalancete($empresaId) :
                ($tipo === 'balanco' ? $model->getAnosBalanco($empresaId) :
                ($tipo === 'dr' ? $model->getAnosDR($empresaId) : []));
        echo json_encode(['success' => true, 'data' => $anos]);
    } else {
        echo json_encode(['success' => false, 'message' => 'AÃ§Ã£o desconhecida']);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
        exit;
    }
    $data['empresa_id'] = $empresaId;
    $data['user_id'] = $userId;

    if ($action === 'create') {
        $res = $tipo === 'balanco' ? $model->createBalanco($data) : $model->createDR($data);
    } elseif ($action === 'update') {
        $id = $data['id'] ?? $data['dr_id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID obrigatório']);
            exit;
        }
        $res = $tipo === 'balanco' ? $model->updateBalanco($id, $data) : $model->updateDR($id, $data);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ação desconhecida']);
        exit;
    }
    echo json_encode($res);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = $_GET['id'] ?? null;

    if ($id) {
        $res = $tipo === 'balanco' ? $model->deleteBalanco($id) : $model->deleteDR($id);
    } elseif ($ano) {
        $res = $tipo === 'balancete' ? $model->deleteBalanceteByAno($empresaId, $ano) :
               ($tipo === 'balanco' ? $model->deleteBalancoByAno($empresaId, $ano) :
               ($tipo === 'dr' ? $model->deleteDRByAno($empresaId, $ano) :
               ['success' => false, 'message' => 'Tipo inválido']));
    } else {
        echo json_encode(['success' => false, 'message' => 'ID ou ano obrigatório']);
        exit;
    }
    echo json_encode($res);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Método não suportado']);
