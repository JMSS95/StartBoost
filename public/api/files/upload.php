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

// Verifica método
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit(json_encode([
        'success' => false,
        'error' => 'Método não permitido'
    ]));
}

// Parâmetros
$empresaId = $_POST['empresa_id'] ?? null;
$tipo = $_POST['tipo'] ?? null;

// Valida
if (!$empresaId || !is_numeric($empresaId)) {
    http_response_code(400);
    exit(json_encode([
        'success' => false,
        'error' => 'ID de empresa inválido'
    ]));
}

if (!$tipo) {
    http_response_code(400);
    exit(json_encode([
        'success' => false,
        'error' => 'Tipo de ficheiro não especificado'
    ]));
}

if (!isset($_FILES['ficheiro'])) {
    http_response_code(400);
    exit(json_encode([
        'success' => false,
        'error' => 'Nenhum ficheiro enviado'
    ]));
}

try {
    $fileService = new FileService();

    $fileId = $fileService->uploadSecure(
        $_FILES['ficheiro'],
        (int)$empresaId,
        $tipo,
        $_SESSION['user_id']
    );

    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => 'Ficheiro enviado com sucesso',
        'data' => [
            'file_id' => $fileId
        ]
    ]);

} catch (Exception $e) {
    // Log de erro
    $logService = new LogService();
    $logService->log(
        $_SESSION['user_id'],
        'Upload Error',
        "Erro ao fazer upload: " . $e->getMessage(),
        'error'
    );

    http_response_code(400);
    exit(json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]));
}
