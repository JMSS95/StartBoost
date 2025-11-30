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

require_once __DIR__ . '/../../app/config/connection.php';
require_once __DIR__ . '/../../app/models/ContabilistaDashboardModel.php';

session_start();

// Verificar se está logado como contabilista
if(!isset($_SESSION['contabilista'])){
    echo json_encode([
        'success' => false,
        'message' => 'Não autorizado'
    ]);
    exit;
}

try {
    $start_time = microtime(true);

    $model = new ContabilistaDashboardModel($conn);

    $time_after_model = microtime(true);
    error_log("[PERF] Model criado em: " . round(($time_after_model - $start_time) * 1000, 2) . "ms");

    $data = $model->getAllData();

    $time_after_data = microtime(true);
    error_log("[PERF] getAllData() executado em: " . round(($time_after_data - $time_after_model) * 1000, 2) . "ms");
    error_log("[PERF] Total: " . round(($time_after_data - $start_time) * 1000, 2) . "ms");

    // Adicionar info de performance na resposta
    $data['_debug'] = [
        'execution_time_ms' => round(($time_after_data - $start_time) * 1000, 2),
        'historico_count' => count($data['historico'] ?? [])
    ];

    echo json_encode([
        'success' => true,
        'data' => $data
    ]);

} catch (Exception $e) {
    error_log("Erro na API contabilista-dashboard: " . $e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => 'Erro ao carregar dados: ' . $e->getMessage()
    ]);
}
