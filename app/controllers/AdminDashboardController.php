<?php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);

// Error handler personalizado
set_error_handler(function($errno, $errstr, $errfile, $errline){
    error_log("AdminDashboardController Error: [$errno] $errstr in $errfile:$errline");
    echo json_encode([
        "success" => false,
        "message" => "Ocorreu um erro no sistema. Por favor, tente novamente."
    ]);
    exit;
});

require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../models/AdminDashboardModel.php';

// Verificar sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar se é admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    echo json_encode([
        'success' => false,
        'message' => 'Acesso negado. Apenas administradores podem aceder a esta funcionalidade.'
    ]);
    exit;
}

$model = new AdminDashboardModel($conn);
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'estatisticas':
        // Obter estatísticas gerais do sistema
        $data = $model->getEstatisticasSistema();
        echo json_encode([
            'success' => true,
            'data' => $data
        ]);
        break;

    case 'atividades':
        // Obter últimas atividades
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
        $data = $model->getUltimasAtividades($limit);
        echo json_encode([
            'success' => true,
            'data' => $data
        ]);
        break;

    case 'novos':
        // Obter utilizadores novos (últimos 30 dias)
        $data = $model->getUtilizadoresNovos();
        echo json_encode([
            'success' => true,
            'data' => $data
        ]);
        break;

    case 'pendentes':
        // Obter utilizadores pendentes de confirmação
        $data = $model->getUtilizadoresPendentes();
        echo json_encode([
            'success' => true,
            'data' => $data
        ]);
        break;

    case 'empresas-recentes':
        // Obter empresas mais recentes
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 5;
        $data = $model->getEmpresasRecentes($limit);
        echo json_encode([
            'success' => true,
            'data' => $data
        ]);
        break;

    default:
        echo json_encode([
            'success' => false,
            'message' => 'Ação inválida. Ações disponíveis: estatisticas, atividades, novos, pendentes, empresas-recentes'
        ]);
        break;
}

?>
