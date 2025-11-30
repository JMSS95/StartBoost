<?php


// Limpar qualquer output antes
ob_start();

header('Content-Type: application/json; charset=utf-8');

set_error_handler(function($errno, $errstr, $errfile, $errline){
    ob_clean();
    echo json_encode(["success" => false, "message" => "Erro PHP: $errstr em $errfile:$errline"]);
    exit;
});

require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../models/SimuladorModel.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$model = new SimuladorFiscal();
$action = $_POST['action'] ?? $_GET['action'] ?? $_POST['op'] ?? $_GET['op'] ?? null;

if (!$action) {
    ob_clean();
    echo json_encode(["success" => false, "message" => "Parâmetro 'action' ou 'op' não fornecido"]);
    exit;
}

try {
    switch ($action) {
        case '1':
        case 'calcular':
        case 'simular':
            $result = $model->calcularSimulacao(
                $_POST['conta_7'] ?? 0,
                $_POST['conta_79'] ?? 0,
                $_POST['conta_61'] ?? 0,
                $_POST['conta_62'] ?? 0,
                $_POST['conta_63'] ?? 0,
                $_POST['conta_69'] ?? 0,
                $_POST['valor_vendas_base'] ?? 0,
                $_POST['valor_compras_base'] ?? 0,
                $_POST['taxa_iva'] ?? 23,
                $_POST['artigo_41b'] ?? 0
            );
            ob_clean();
            echo $result;
            break;

        case '2':
        case 'listar':
        case 'list':
            $result = $model->listarSimulacoes();
            ob_clean();
            echo $result;
            break;

        case '3':
        case 'exportar':
        case 'export':
            $simulacao_id = $_POST['simulacao_id'] ?? $_GET['simulacao_id'] ?? 0;
            if ($simulacao_id <= 0) {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'ID da simulação inválido']);
                exit;
            }
            ob_clean();
            $model->exportarSimulacaoCSV($simulacao_id);
            break;

        default:
            ob_clean();
            echo json_encode(['success' => false, 'message' => 'Operação inválida']);
            break;
    }
} catch (Exception $e) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
}
?>
