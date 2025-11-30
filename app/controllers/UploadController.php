<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);
error_reporting(0);

if (session_status() === PHP_SESSION_NONE) session_start();

set_error_handler(function($errno, $errstr, $errfile, $errline) {
    ob_clean();
    echo json_encode(["success" => false, "message" => "Erro PHP: $errstr", "debug" => "$errfile:$errline"]);
    exit;
});

function respostaJson($sucesso, $mensagem, $dados = []) {
    ob_clean();
    echo json_encode(array_merge(["success" => $sucesso, "message" => $mensagem], $dados));
    exit;
}

// Validações
if (!isset($_SESSION['contabilista'])) respostaJson(false, "Não autenticado");
if (!isset($_SESSION['empresa_id'])) respostaJson(false, "Nenhuma empresa selecionada");
if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) respostaJson(false, "Erro no upload do ficheiro");
if (pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION) !== 'csv') respostaJson(false, "Apenas ficheiros CSV são permitidos");

$ficheiro = $_FILES['file'];
$categoria = $_POST['category'] ?? null;
$empresa_id = $_SESSION['empresa_id'];

try {
    require_once __DIR__ . '/../config/connection.php';
    require_once __DIR__ . '/../models/UploadCSVModel.php';
    $modeloUpload = new UploadCSVModel();
} catch (Exception $e) {
    respostaJson(false, "Erro ao carregar módulos: " . $e->getMessage());
}

try {
    ob_start();
    $resultado = $modeloUpload->processarCSV($ficheiro['tmp_name'], $empresa_id);
    ob_end_clean();

    respostaJson($resultado['success'], $resultado['message'], [
        'records_inserted' => $resultado['records_inserted'] ?? 0,
        'records_updated' => $resultado['records_updated'] ?? 0,
        'errors' => $resultado['errors'] ?? [],
        'conflitos' => $resultado['conflitos'] ?? [],
        'total_conflitos' => $resultado['total_conflitos'] ?? 0,
        'area' => $resultado['area'] ?? null,
        'tipo_detectado' => $resultado['tipo_detectado'] ?? null
    ]);
} catch(Exception $e) {
    if (ob_get_level()) ob_end_clean();
    respostaJson(false, "Erro ao processar ficheiro: " . $e->getMessage());
}
?>
