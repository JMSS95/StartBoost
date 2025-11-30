<?php

header('Content-Type: application/json; charset=utf-8');

set_error_handler(function($errno, $errstr, $errfile, $errline){
    echo json_encode(["success" => false, "message" => "Erro PHP: $errstr em $errfile:$errline"]);
    exit;
});

require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../models/modelCalendario.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$model = new obrigacao_fiscal();
$action = $_POST['action'] ?? $_GET['action'] ?? $_POST['op'] ?? $_GET['op'] ?? null;

if (!$action) {
    echo json_encode(["success" => false, "message" => "Parâmetro 'action' ou 'op' não fornecido"]);
    exit;
}

try {
    switch ($action) {
        case '1':
        case 'registar':
            $result = $model->registarObrigacao(
                $_POST['titulo'] ?? '',
                $_POST['descricao'] ?? '',
                $_POST['tipoId'] ?? null,
                $_POST['dataVencimento'] ?? '',
                $_POST['horaVencimento'] ?? '23:59:00',
                $_POST['periodicidade'] ?? 'pontual',
                $_POST['observacoes'] ?? '',
                $_POST['empresaId'] ?? $_SESSION['empresa_id'] ?? null,
                $_POST['estado'] ?? 'pendente'
            );
            echo json_encode($result);
            break;

        case '2':
        case 'listar':
            header('Content-Type: text/html; charset=utf-8');
            echo $model->listarObrigacoes();
            break;

        case '3':
        case 'remover':
            $id = $_POST['id'] ?? 0;
            if ($id <= 0) {
                echo json_encode(['success' => false, 'message' => 'ID inválido']);
                exit;
            }
            $message = $model->removerObrigacao($id);
            echo json_encode(['success' => true, 'message' => $message]);
            break;

        case '4':
        case 'getDados':
            $id = $_POST['id'] ?? $_GET['id'] ?? 0;
            if ($id <= 0) {
                echo json_encode(['success' => false, 'message' => 'ID inválido']);
                exit;
            }
            echo $model->getDadosObrigacao($id);
            break;

        case '5':
        case 'editar':
            $result = $model->editarObrigacao(
                $_POST['id'] ?? 0,
                $_POST['titulo'] ?? '',
                $_POST['descricao'] ?? '',
                $_POST['tipoId'] ?? null,
                $_POST['dataVencimento'] ?? '',
                $_POST['horaVencimento'] ?? '23:59:00',
                $_POST['estado'] ?? 'pendente'
            );
            echo json_encode($result);
            break;

        case '6':
        case 'getTipos':
            header('Content-Type: text/html; charset=utf-8');
            echo $model->getTiposObrigacao();
            break;

        case '7':
        case 'getEmpresas':
            header('Content-Type: text/html; charset=utf-8');
            echo $model->getEmpresas();
            break;

        case '8':
        case 'importICS':
            if (!isset($_FILES['fileICS']) || $_FILES['fileICS']['error'] !== UPLOAD_ERR_OK) {
                echo json_encode(['success' => false, 'message' => 'Ficheiro ICS não enviado']);
                exit;
            }
            $result = $model->importarICS($_FILES['fileICS']['tmp_name']);
            echo json_encode($result);
            break;

        case '9':
        case 'criarCalendario':
            $result = $model->criarObrigacao(
                $_POST['titulo'] ?? '',
                $_POST['data_inicio'] ?? $_POST['dataInicio'] ?? '',
                $_POST['hora_inicio'] ?? $_POST['horaInicio'] ?? '23:59:00',
                $_POST['tipo'] ?? $_POST['tipoNome'] ?? 'Geral',
                $_POST['empresa'] ?? $_POST['empresaNome'] ?? ''
            );
            echo json_encode($result);
            break;

        case '10':
        case 'estatisticas':
            $estatisticas = $model->getEstatisticas();
            echo json_encode($estatisticas);
            break;

        case '11':
        case 'getEventos':
            $tipoId = $_POST['tipo_id'] ?? null;
            $eventos = $model->listarObrigacoesJSON(null, $tipoId);
            echo json_encode($eventos);
            break;

        case '12':
        case 'atualizarAtrasadas':
            $atualizadas = $model->atualizarObrigacoesAtrasadas();
            echo json_encode(['success' => true, 'message' => 'Obrigações atualizadas', 'atualizadas' => $atualizadas]);
            break;

        case '13':
        case 'marcarConcluida':
            $id = $_POST['id'] ?? 0;
            if ($id <= 0) {
                echo json_encode(['success' => false, 'message' => 'ID inválido']);
                exit;
            }
            $result = $model->marcarConcluida($id);
            echo json_encode($result);
            break;

        case '14':
        case 'carregarNotificacoes':
            $notificacoes = $model->getNotificacoes();
            echo json_encode($notificacoes);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Operação inválida']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
}
?>
