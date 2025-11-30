<?php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);

// Error handler personalizado
set_error_handler(function($errno, $errstr, $errfile, $errline){
    error_log("UtilizadoresController Error: [$errno] $errstr in $errfile:$errline");
    echo json_encode([
        "success" => false,
        "message" => "Ocorreu um erro no sistema. Por favor, tente novamente."
    ]);
    exit;
});

require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../models/UtilizadoresModel.php';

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

$model = new UtilizadoresModel($conn);
$method = $_SERVER['REQUEST_METHOD'];

// GET: Listar utilizadores
if ($method === 'GET') {
    try {
        $data = $model->getAllUtilizadores();
        echo json_encode([
            'success' => true,
            'data' => $data
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Erro ao obter utilizadores: ' . $e->getMessage()
        ]);
    }
}

// POST: Criar utilizador ou toggle status
elseif ($method === 'POST') {

    // Verificar se é toggle status
    if (isset($_POST['id']) && isset($_POST['status'])) {
        $user_id = intval($_POST['id']);
        $status = intval($_POST['status']);

        $result = $model->toggleStatus($user_id, $status);
        echo json_encode($result);
    }
    // Criar novo utilizador
    else {
        $result = $model->criarUtilizador($_POST);
        echo json_encode($result);
    }
}

// DELETE: Eliminar utilizador
elseif ($method === 'DELETE') {
    // Para DELETE, os parâmetros vêm da URL
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $segments = explode('/', trim($path, '/'));
    $user_id = end($segments);

    if (is_numeric($user_id)) {
        $result = $model->eliminarUtilizador(intval($user_id));
        echo json_encode($result);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'ID de utilizador inválido'
        ]);
    }
}

else {
    echo json_encode([
        'success' => false,
        'message' => 'Método não suportado'
    ]);
}

?>
