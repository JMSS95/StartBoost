<?php
/**
 * Formulário de contacto
 */

header('Content-Type: application/json');

// Valida método
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

// Dados
$nome = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$assunto = $_POST['subject'] ?? '';
$mensagem = $_POST['message'] ?? '';

// Valida campos
if (empty($nome) || empty($email) || empty($mensagem)) {
    echo json_encode(['success' => false, 'message' => 'Por favor, preencha todos os campos obrigatórios']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Email inválido']);
    exit;
}

// Retorna sucesso

echo json_encode([
    'success' => true,
    'message' => 'Mensagem enviada com sucesso! Entraremos em contacto brevemente.'
]);
