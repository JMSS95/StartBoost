<?php
require_once __DIR__ . '/../config/connection.php';

class obrigacao_fiscal {

    function registarObrigacao($titulo, $descricao, $tipoId, $dataVencimento, $horaVencimento, $periodicidade, $observacoes, $empresaId = null, $estado = 'pendente') {
        global $conn;

        // Validar dados obrigatórios
        if (empty($titulo) || empty($dataVencimento) || empty($tipoId)) {
            throw new Exception('Título, tipo e data de vencimento são obrigatórios');
        }

        // Se empresa_id não foi fornecido, usar da sessão
        if (empty($empresaId) && isset($_SESSION['empresa_id'])) {
            $empresaId = $_SESSION['empresa_id'];
        }

        // Validar que empresa_id existe
        if (empty($empresaId)) {
            throw new Exception('Empresa é obrigatória');
        }

        $stmt = $conn->prepare("INSERT INTO obrigacao_fiscal (titulo, descricao, tipo_id, empresa_id, data_vencimento, hora_vencimento, periodicidade, observacoes, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssisssss", $titulo, $descricao, $tipoId, $empresaId, $dataVencimento, $horaVencimento, $periodicidade, $observacoes, $estado);

        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Obrigação fiscal registada com sucesso!'];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => 'Erro ao registar obrigação fiscal: ' . $error];
        }
    }

    function listarObrigacoes() {
        global $conn;
        $msg = "<div class='table-responsive'><table class='table table-vcenter card-table table-striped'>";
        $msg .= "<thead><tr><th>ID</th><th>Título</th><th>Tipo</th><th>Empresa</th><th>Vencimento</th><th>Valor</th><th>Estado</th><th class='w-1'>Ações</th></tr></thead><tbody>";

        $stmt = $conn->prepare("
            SELECT o.*, t.descricao AS tipo_desc, t.cor, e.nome_empresa AS empresa_nome
            FROM obrigacao_fiscal o
            LEFT JOIN tipo_obrigacao t ON o.tipo_id = t.tipo_id
            LEFT JOIN empresas e ON o.empresa_id = e.id
            ORDER BY o.data_vencimento ASC
        ");
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $estadoClass = '';
            $estadoText = '';
            switch($row['estado']) {
                case 'pendente':
                    $estadoClass = 'badge bg-yellow';
                    $estadoText = 'Pendente';
                    break;
                case 'concluida':
                    $estadoClass = 'badge bg-green';
                    $estadoText = 'Concluída';
                    break;
                case 'em_atraso':
                    $estadoClass = 'badge bg-red';
                    $estadoText = 'Em Atraso';
                    break;
            }

            $valor = $row['valor'] ? 'â‚¬' . number_format($row['valor'], 2, ',', '.') : '-';
            $dataFormatada = date('d/m/Y', strtotime($row['data_vencimento']));

            $msg .= "<tr>";
            $msg .= "<td>{$row['obrigacao_id']}</td>";
            $msg .= "<td><div class='font-weight-medium'>{$row['titulo']}</div>";
            if ($row['descricao']) {
                $msg .= "<div class='text-muted'>" . substr($row['descricao'], 0, 50) . "...</div>";
            }
            $msg .= "</td>";
            $msg .= "<td><span class='badge' style='background-color: {$row['cor']}'>{$row['tipo_desc']}</span></td>";
            $msg .= "<td>{$row['empresa_nome']}</td>";
            $msg .= "<td>{$dataFormatada}</td>";
            $msg .= "<td>{$valor}</td>";
            $msg .= "<td><span class='{$estadoClass}'>{$estadoText}</span></td>";
            $msg .= "<td>";
            $msg .= "<div class='btn-list flex-nowrap'>";
            $msg .= "<button class='btn btn-sm btn-outline-primary' onclick='getDadosObrigacao({$row['obrigacao_id']})'><svg class='icon icon-tabler' width='24' height='24'>class='ti ti-edit'</svg></button>";
            $msg .= "<button class='btn btn-sm btn-outline-danger' onclick='removerObrigacao({$row['obrigacao_id']})'><svg class='icon icon-tabler' width='24' height='24'>class='ti ti-trash'</svg></button>";
            $msg .= "</div>";
            $msg .= "</td>";
            $msg .= "</tr>";
        }

        if ($result->num_rows == 0) {
            $msg .= "<tr><td colspan='8' class='text-center text-muted'>Sem obrigações fiscais registadas</td></tr>";
        }

        $msg .= "</tbody></table></div>";
        $stmt->close();
        return $msg;
    }

    function removerObrigacao($id) {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM obrigacao_fiscal WHERE obrigacao_id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $stmt->close();
            return "Obrigação fiscal removida com sucesso!";
        } else {
            $stmt->close();
            return "Erro ao remover obrigação!";
        }
    }

    function getDadosObrigacao($id) {
        global $conn;
        header('Content-Type: application/json; charset=utf-8');
        $stmt = $conn->prepare("SELECT * FROM obrigacao_fiscal WHERE obrigacao_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return json_encode($row);
    }

    function editarObrigacao($id, $titulo, $descricao, $tipoId, $dataVencimento, $horaVencimento, $estado) {
        global $conn;

        $stmt = $conn->prepare("UPDATE obrigacao_fiscal SET titulo = ?, descricao = ?, tipo_id = ?, data_vencimento = ?, hora_vencimento = ?, estado = ? WHERE obrigacao_id = ?");
        $stmt->bind_param("ssssssi", $titulo, $descricao, $tipoId, $dataVencimento, $horaVencimento, $estado, $id);

        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Obrigação fiscal editada com sucesso!'];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => 'Erro ao editar obrigação fiscal: ' . $error];
        }
    }

    function getTiposObrigacao() {
        global $conn;
        $msg = "<option value=''>Selecionar tipo...</option>";
        $stmt = $conn->prepare("SELECT * FROM tipo_obrigacao ORDER BY descricao");
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $msg .= "<option value='{$row['tipo_id']}' data-cor='{$row['cor']}'>{$row['descricao']}</option>";
        }

        if ($result->num_rows == 0) {
            $msg .= "<option value=''>Sem tipos registados</option>";
        }

        $stmt->close();
        return $msg;
    }

    function getEmpresas() {
        global $conn;
        $msg = "<option value=''>Selecionar empresa...</option>";
        $stmt = $conn->prepare("SELECT * FROM empresas ORDER BY nome_empresa");
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $msg .= "<option value='{$row['id']}'>{$row['nome_empresa']} (NIF: {$row['nif_empresa']})</option>";
        }

        if ($result->num_rows == 0) {
            $msg .= "<option value=''>Sem empresas registadas</option>";
        }

        $stmt->close();
        return $msg;
    }

    function atualizarObrigacoesAtrasadas() {
        global $conn;
        $dataAtual = date('Y-m-d');
        $horaAtual = date('H:i:s');

        // Atualiza obrigações pendentes que estão atrasadas
        $stmt = $conn->prepare("UPDATE obrigacao_fiscal SET estado = 'em_atraso'
                               WHERE estado = 'pendente'
                               AND (data_vencimento < ? OR (data_vencimento = ? AND hora_vencimento < ?))");
        $stmt->bind_param("sss", $dataAtual, $dataAtual, $horaAtual);
        $stmt->execute();
        $atualizadas = $stmt->affected_rows;
        $stmt->close();

        return $atualizadas;
    }

    function listarObrigacoesJSON($empresaId = null, $tipoId = null) {
        global $conn;

        $whereClause = "WHERE 1=1";
        $params = [];
        $types = "";

        if ($tipoId) {
            $whereClause .= " AND o.tipo_id = ?";
            $params[] = $tipoId;
            $types .= "i";
        }

        $sql = "
            SELECT o.*, t.descricao as tipo_descricao, t.cor as tipo_cor
            FROM obrigacao_fiscal o
            LEFT JOIN tipo_obrigacao t ON o.tipo_id = t.tipo_id
            $whereClause
            ORDER BY o.data_vencimento ASC
        ";

        $stmt = $conn->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $eventos = [];
        while ($row = $result->fetch_assoc()) {
            $cor = $row['tipo_cor'] ?? '#007bff';

            // Definir cor baseada no estado
            if ($row['estado'] === 'em_atraso') {
                $cor = '#dc3545';
            } elseif ($row['estado'] === 'concluida') {
                $cor = '#28a745';
            }

            $isAllDay = ($row['hora_vencimento'] === '23:59:00');

            $event = [
                "id" => $row['obrigacao_id'],
                "title" => $row['titulo'],
                "allDay" => $isAllDay,
                "backgroundColor" => $cor,
                "borderColor" => $cor,
                "textColor" => "#ffffff",
                "extendedProps" => [
                    "descricao" => $row['descricao'],
                    "tipo" => $row['tipo_descricao'],
                    "estado" => $row['estado']
                ]
            ];

            if ($isAllDay) {
                $event['start'] = $row['data_vencimento'];
            } else {
                $event['start'] = $row['data_vencimento'] . "T" . $row['hora_vencimento'];
            }

            $eventos[] = $event;
        }

        $stmt->close();
        return $eventos;
    }

    function criarObrigacao($titulo, $dataInicio, $horaInicio, $tipoNome, $empresaNome) {
        global $conn;

        // 1. Lidar com o Tipo de Obrigação
        $tipoId = null;
        if (!empty($tipoNome)) {
            // Verificar se o tipo já existe
            $stmt = $conn->prepare("SELECT tipo_id FROM tipo_obrigacao WHERE descricao = ?");
            $stmt->bind_param("s", $tipoNome);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $tipoId = $row['tipo_id'];
            } else {
                // Se não existir, criar um novo
                $stmt = $conn->prepare("INSERT INTO tipo_obrigacao (descricao, cor) VALUES (?, '#6c757d')"); // cor cinza por defeito
                $stmt->bind_param("s", $tipoNome);
                if ($stmt->execute()) {
                    $tipoId = $conn->insert_id;
                }
            }
            $stmt->close();
        }

        // 2. Lidar com a Empresa
        $empresaId = null;
        if (!empty($empresaNome)) {
            // Verificar se a empresa existe
            $stmt = $conn->prepare("SELECT id FROM empresas WHERE nome_empresa = ?");
            $stmt->bind_param("s", $empresaNome);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $empresaId = $row['id'];
            }
            // Se a empresa não existir, $empresaId permanece null, o que é permitido na BD
            $stmt->close();
        }

        $data = explode('T', $dataInicio)[0];
        $hora = explode('T', $dataInicio)[1] ?? $horaInicio;

        $stmt = $conn->prepare("INSERT INTO obrigacao_fiscal (titulo, tipo_id, empresa_id, data_vencimento, hora_vencimento, estado) VALUES (?, ?, ?, ?, ?, 'pendente')");
        $stmt->bind_param("siiss", $titulo, $tipoId, $empresaId, $data, $hora);

        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Obrigação criada com sucesso!'];
        } else {
            $error_message = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => 'Erro ao criar obrigação: ' . $error_message];
        }
    }

    function importarICS($ficheiroTMP) {
        global $conn;

        $conteudo = file_get_contents($ficheiroTMP);
        if (!$conteudo) {
            return ['success' => false, 'message' => 'Erro ao ler o ficheiro ICS.'];
        }

        // Obter empresa_id da sessao (pode ser null para importacoes gerais OCC)
        $empresa_id = $_SESSION['empresa_id'] ?? null;

        // Parse do ficheiro ICS do calendário fiscal OCC
        $lines = explode("\n", str_replace("\r\n", "\n", $conteudo));
        $events = [];
        $currentEvent = [];
        $inEvent = false;

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === 'BEGIN:VEVENT') {
                $inEvent = true;
                $currentEvent = [];
            } elseif ($line === 'END:VEVENT') {
                if ($inEvent && !empty($currentEvent)) {
                    $events[] = $currentEvent;
                }
                $inEvent = false;
                $currentEvent = [];
            } elseif ($inEvent) {
                if (strpos($line, ':') !== false) {
                    $pos = strpos($line, ':');
                    $key = substr($line, 0, $pos);
                    $value = substr($line, $pos + 1);

                    // Tratar propriedades com parametros (ex: DTSTART;VALUE=DATE:20250101)
                    if (strpos($key, ';') !== false) {
                        $key = substr($key, 0, strpos($key, ';'));
                    }

                    $currentEvent[$key] = $value;
                }
            }
        }

        // Preparar statement com empresa_id e origem_ics
        $stmt = $conn->prepare("INSERT INTO obrigacao_fiscal (empresa_id, titulo, descricao, data_vencimento, hora_vencimento, tipo_id, periodicidade, estado, observacoes, origem_ics) VALUES (?, ?, ?, ?, ?, ?, 'pontual', 'pendente', 'Importado do calendario OCC', 1)");

        $importados = 0;
        $erros = 0;
        $duplicados = 0;

        foreach ($events as $event) {
            $titulo = isset($event['SUMMARY']) ? $this->decodificarICS($event['SUMMARY']) : 'Obrigação Fiscal';
            $descricao = isset($event['DESCRIPTION']) ? $this->decodificarICS($event['DESCRIPTION']) : '';

            // Determinar tipo baseado no título/descrição
            $tipoId = $this->determinartipo_obrigacao($titulo, $descricao);

            // Parse da data do formato ICS
            $dtstart = $event['DTSTART'] ?? '';
            if (strlen($dtstart) >= 8) {
                if (strpos($dtstart, 'T') !== false) {
                    // Formato com hora: YYYYMMDDTHHMMSS
                    $data = substr($dtstart, 0, 4) . '-' . substr($dtstart, 4, 2) . '-' . substr($dtstart, 6, 2);
                    $hora = substr($dtstart, 9, 2) . ':' . substr($dtstart, 11, 2) . ':00';
                } else {
                    // Formato sé³ data: YYYYMMDD
                    $data = substr($dtstart, 0, 4) . '-' . substr($dtstart, 4, 2) . '-' . substr($dtstart, 6, 2);
                    $hora = '23:59:00';
                }

                // Verificar se já existe esta obrigação (evitar duplicados)
                $checkStmt = $conn->prepare("SELECT COUNT(*) as count FROM obrigacao_fiscal WHERE titulo = ? AND data_vencimento = ? AND empresa_id <=> ?");
                $checkStmt->bind_param("ssi", $titulo, $data, $empresa_id);
                $checkStmt->execute();
                $checkResult = $checkStmt->get_result();
                $exists = $checkResult->fetch_assoc()['count'] > 0;
                $checkStmt->close();

                if (!$exists) {
                    $stmt->bind_param("issssi", $empresa_id, $titulo, $descricao, $data, $hora, $tipoId);

                    if ($stmt->execute()) {
                        $importados++;
                    } else {
                        $erros++;
                    }
                } else {
                    $duplicados++;
                }
            } else {
                $erros++;
            }
        }

        $stmt->close();

        // Log da importação
        $this->logImportacao(basename($_FILES['fileICS']['name'] ?? 'calendario_occ.ics'), 'ics', $importados, $erros, $duplicados, $empresa_id);

        // Construir mensagem
        if ($erros > 0 && $importados === 0) {
            $result = ['success' => false, 'message' => "Importacao falhou. {$erros} erros encontrados."];
        } else {
            $message = "Importacao concluida. {$importados} obrigacoes importadas";
            if ($duplicados > 0) {
                $message .= ", {$duplicados} duplicados ignorados";
            }
            if ($erros > 0) {
                $message .= ", {$erros} erros";
            }
            $result = ['success' => true, 'message' => $message];
        }

        return $result;
    }

    private function decodificarICS($texto) {
        // Decodificar caracteres especiais do formato ICS
        $texto = str_replace(['
', '\,', '\;', ''], ["
", ',', ';', ''], $texto);
        return trim($texto);
    }

    private function determinartipo_obrigacao($titulo, $descricao) {
        $titulo = strtoupper($titulo);
        $descricao = strtoupper($descricao);
        $texto = $titulo . ' ' . $descricao;

        // Mapear tipos com base em palavras-chave
        if (strpos($texto, 'IVA') !== false || strpos($texto, 'IMPOSTO SOBRE O VALOR ACRESCENTADO') !== false) {
            return 1; // IVA
        } elseif (strpos($texto, 'IRS') !== false || strpos($texto, 'IMPOSTO SOBRE O RENDIMENTO') !== false || strpos($texto, 'RETENé‡éO') !== false) {
            return 2; // IRS
        } elseif (strpos($texto, 'IRC') !== false || strpos($texto, 'IMPOSTO SOBRE O RENDIMENTO DAS PESSOAS COLECTIVAS') !== false) {
            return 3; // IRC
        } elseif (strpos($texto, 'SEGURANé‡A SOCIAL') !== false || strpos($texto, 'TSU') !== false || strpos($texto, 'CONTRIBUIé‡é•ES') !== false) {
            return 4; // Segurança Social
        } elseif (strpos($texto, 'MODELO 30') !== false || strpos($texto, 'M30') !== false) {
            return 5; // Modelo 30
        } elseif (strpos($texto, 'DMR') !== false || strpos($texto, 'DECLARAé‡éO MENSAL DE REMUNERAé‡é•ES') !== false) {
            return 6; // DMR
        }

        return 1; // Default: IVA
    }

    private function logImportacao($nomeficheiro, $tipo, $importados, $erros, $duplicados = 0, $empresa_id = null) {
        global $conn;

        $user_id = $_SESSION['user_id'] ?? null;
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $observacoes = "Ficheiro: $nomeficheiro | User: " . ($user_id ?? 'N/A') . " | IP: $ip";

        $stmt = $conn->prepare("INSERT INTO log_importacao_calendario (user_id, empresa_id, nome_ficheiro, tipo_ficheiro, registos_importados, registos_com_erro, registos_duplicados, ip_address, observacoes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissiiiss", $user_id, $empresa_id, $nomeficheiro, $tipo, $importados, $erros, $duplicados, $ip, $observacoes);
        $stmt->execute();
        $stmt->close();
    }    function getEstatisticas() {
        global $conn;

        try {
            // Contadores gerais
            $stats = [
                'total' => 0,
                'pendente' => 0,
                'concluida' => 0,
                'em_atraso' => 0,
                'este_mes' => 0,
                'proximos_7_dias' => 0
            ];

            // Total de obrigações
            if ($result = $conn->query("SELECT COUNT(*) as total FROM obrigacao_fiscal")) {
                $stats['total'] = $result->fetch_assoc()['total'];
            }

            // Obrigações por estado
            if ($result = $conn->query("SELECT estado, COUNT(*) as count FROM obrigacao_fiscal GROUP BY estado")) {
                while ($row = $result->fetch_assoc()) {
                    $stats[$row['estado']] = (int)$row['count'];
                }
            }

            // Obrigações este mês
            if ($result = $conn->query("SELECT COUNT(*) as count FROM obrigacao_fiscal WHERE MONTH(data_vencimento) = MONTH(CURDATE()) AND YEAR(data_vencimento) = YEAR(CURDATE())")) {
                $stats['este_mes'] = (int)$result->fetch_assoc()['count'];
            }

            // Próximos 7 dias
            if ($result = $conn->query("SELECT COUNT(*) as count FROM obrigacao_fiscal WHERE data_vencimento BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND estado = 'pendente'")) {
                $stats['proximos_7_dias'] = (int)$result->fetch_assoc()['count'];
            }

            return $stats;
        } catch (Exception $e) {
            return [
                'error' => true,
                'message' => 'Erro ao carregar estatísticas',
                'total' => 0,
                'pendente' => 0,
                'concluida' => 0,
                'em_atraso' => 0,
                'este_mes' => 0,
                'proximos_7_dias' => 0
            ];
        }
    }

    function getNotificacoes() {
        global $conn;

        $sql = "
            SELECT obrigacao_id, titulo, data_vencimento
            FROM obrigacao_fiscal
            WHERE data_vencimento BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY)
              AND estado = 'pendente'
            ORDER BY data_vencimento ASC
        ";

        $result = $conn->query($sql);
        $notificacoes = [];

        while ($row = $result->fetch_assoc()) {
            $notificacoes[] = $row;
        }

        return $notificacoes;
    }

    // Marca uma obrigação como concluída
    function marcarConcluida($id) {
        global $conn;
        $stmt = $conn->prepare("UPDATE obrigacao_fiscal SET estado = 'concluida' WHERE obrigacao_id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $affected = $stmt->affected_rows;
            $stmt->close();
            return ['success' => true, 'affected' => $affected];
        } else {
            $err = $conn->error;
            $stmt->close();
            return ['success' => false, 'error' => $err];
        }
    }
}
?>
