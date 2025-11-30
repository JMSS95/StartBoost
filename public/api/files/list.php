<?php

session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../../app/services/FileService.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit(json_encode([
        'success' => false,
        'error' => 'Não autenticado'
    ]));
}

// Parâmetros
$empresaId = $_GET['empresa_id'] ?? null;
$tipo = $_GET['tipo'] ?? null;

if (!$empresaId || !is_numeric($empresaId)) {
    http_response_code(400);
    exit(json_encode([
        'success' => false,
        'error' => 'ID de empresa inválido'
    ]));
}

try {
    $fileService = new FileService();

    // Listar ficheiros
    $files = $fileService->listFiles((int)$empresaId, $tipo);

    echo json_encode([
        'success' => true,
        'data' => $files,
        'total' => count($files)
    ]);

} catch (Exception $e) {
    http_response_code(500);
    exit(json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]));
}
