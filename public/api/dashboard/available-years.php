<?php


header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../../app/config/connection.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$empresaId = $_SESSION['empresa_id'] ?? null;

if (!$empresaId) {
    echo json_encode(['success' => false, 'message' => 'Empresa não selecionada']);
    exit;
}

// Procura anos disponíveis baseado nas tabelas principais
$sql = "
    SELECT DISTINCT year FROM (
        SELECT YEAR(created_at) as year FROM vendas_por_cliente WHERE empresa_id = ?
        UNION
        SELECT YEAR(STR_TO_DATE(periodo, '%Y-%m')) as year FROM processamentos WHERE empresa_id = ?
        UNION
        SELECT CAST(exercicio_atual AS UNSIGNED) as year FROM demonstracao_resultados WHERE empresa_id = ?
    ) AS years
    WHERE year IS NOT NULL AND year > 2000
    ORDER BY year DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $empresaId, $empresaId, $empresaId);
$stmt->execute();
$result = $stmt->get_result();

$years = [];
while ($row = $result->fetch_assoc()) {
    $years[] = intval($row['year']);
}

// Se não houver anos, adicionar o ano atual
if (empty($years)) {
    $years[] = intval(date('Y'));
}

echo json_encode(['success' => true, 'data' => $years], JSON_UNESCAPED_UNICODE);
