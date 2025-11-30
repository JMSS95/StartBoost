<?php

header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);

set_error_handler(function($errno, $errstr, $errfile, $errline){
    error_log("ConsultorController Error: [$errno] $errstr in $errfile:$errline");
    echo json_encode([
        "success" => false,
        "message" => "Ocorreu um erro no sistema. Por favor, tente novamente."
    ]);
    exit;
});

// Requires
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../models/ConsultorModel.php';

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inicialização
$model = new Consultor($conn);
$action = $_POST['action'] ?? $_GET['action'] ?? $_POST['op'] ?? $_GET['op'] ?? null;
$method = $_SERVER['REQUEST_METHOD'];

// Validação de parâmetros
if (!$action) {
    echo json_encode([
        "success" => false,
        "message" => "Parâmetro 'action' ou 'op' não fornecido"
    ]);
    exit;
}

// Try-Catch Principal
try {
    switch ($action) {
        case '1':
        case 'register':
            // Registo de consultor
            if ($method !== 'POST') {
                echo json_encode([
                    'success' => false,
                    'message' => 'Método não permitido. Use POST.'
                ]);
                exit;
            }

            $result = $model->registoConsultor($_POST);

            // Se o model retorna string JSON, decodifica e padroniza
            if (is_string($result)) {
                $decoded = json_decode($result, true);
                if ($decoded && isset($decoded['flag'])) {
                    echo json_encode([
                        'success' => $decoded['flag'],
                        'message' => $decoded['msg'] ?? $decoded['message'] ?? 'Operação realizada'
                    ]);
                } else {
                    echo $result;
                }
            } else {
                echo json_encode($result);
            }
            break;

        case '4':
        case 'confirm-email':
            // Confirmar email
            $token = $_GET['token'] ?? null;

            if (!$token) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Token não fornecido'
                ]);
                exit;
            }

            $result = $model->confirmarEmail($token);

            // Se o model retorna string JSON, decodifica e padroniza
            if (is_string($result)) {
                $decoded = json_decode($result, true);
                if ($decoded && isset($decoded['flag'])) {
                    echo json_encode([
                        'success' => $decoded['flag'],
                        'message' => $decoded['msg'] ?? $decoded['message'] ?? 'Operação realizada'
                    ]);
                } else {
                    echo $result;
                }
            } else {
                echo json_encode($result);
            }
            break;

        default:
            echo json_encode([
                'success' => false,
                'message' => 'Operação inválida. Use AuthController para login/logout.'
            ]);
            break;
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro no servidor: ' . $e->getMessage()
    ]);
}
?>
