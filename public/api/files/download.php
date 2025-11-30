<?php

session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../../app/services/FileService.php';
require_once __DIR__ . '/../../../app/services/LogService.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit(json_encode([
        'success' => false,
        'error' => 'Não autenticado'
    ]));
}

// Parâmetros
$fileId = $_GET['id'] ?? null;

if (!$fileId || !is_numeric($fileId)) {
    http_response_code(400);
    exit(json_encode([
        'success' => false,
        'error' => 'ID de ficheiro inválido'
    ]));
}

try {
    $fileService = new FileService();

    $fileService->downloadSecure((int)$fileId, $_SESSION['user_id']);

    // Se chegou aqui, o ficheiro foi servido e script terminou

} catch (Exception $e) {
    // Log de erro
    $logService = new LogService();
    $logService->log(
        $_SESSION['user_id'],
        'Download Error',
        "Erro ao fazer download do ficheiro {$fileId}: " . $e->getMessage(),
        'error'
    );

    http_response_code(403);
    exit(json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]));
}
