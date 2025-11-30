<?php
class SimuladorFiscal {

    function calcularSimulacao($conta_7, $conta_79, $conta_61, $conta_62, $conta_63, $conta_69, $valor_vendas_base, $valor_compras_base, $taxa_iva, $artigo_41b) {
        global $conn;

        try {
            // Validação dos valores
            if (!is_numeric($conta_7) || !is_numeric($conta_79) || !is_numeric($conta_61) ||
                !is_numeric($conta_62) || !is_numeric($conta_63) || !is_numeric($conta_69) ||
                !is_numeric($valor_vendas_base) || !is_numeric($valor_compras_base) ||
                !is_numeric($taxa_iva)) {
                throw new Exception('Todos os valores devem ser numéricos');
            }

            // Cálculo do RAI
            $total_rendimentos = floatval($conta_7) + floatval($conta_79);
            $total_gastos = floatval($conta_61) + floatval($conta_62) + floatval($conta_63) + floatval($conta_69);
        // Debug dos valores recebidos
        error_log("Valores recebidos: " . json_encode([
            'total_rendimentos' => $total_rendimentos,
            'total_gastos' => $total_gastos,
            'conta_7' => $conta_7,
            'conta_79' => $conta_79
        ]));

        $rai = $total_rendimentos - $total_gastos;

        // Debug do RAI calculado
        error_log("RAI calculado: " . $rai);

        // Debug dos valores antes do cálculo
        error_log(sprintf(
            "Valores para cálculo - RAI: %.2f, Artigo 41b: %d",
            $rai,
            $artigo_41b
        ));

        // Inicialização das variáveis
        $irc = 0;
        $irc_normal = 0;
        $poupanca_fiscal = 0;
        $taxa_efetiva = 0;

        // Só calcula se RAI for positivo
        if ($rai > 0) {
            // Calcula o IRC normal (21%) para referência
            $irc_normal = round($rai * 0.21, 2);

            if ($artigo_41b == 1) {
                // Com Artigo 41º-B (Benefício Fiscal)
                if ($rai <= 50000) {
                    // Se RAI <= 50.000€, aplica taxa reduzida de 12,5%
                    $irc = round($rai * 0.125, 2);
                } else {
                    // Se RAI > 50.000€:
                    // Primeiros 50.000€ a 12,5% = 6.250€
                    // Restante a 21%
                    $excesso = $rai - 50000;
                    $irc = round(6250 + ($excesso * 0.21), 2);
                }
                // Calcula a poupança fiscal
                $poupanca_fiscal = round($irc_normal - $irc, 2);
            } else {
                // Sem Artigo 41º-B, usa taxa normal de 21%
                $irc = $irc_normal;
                $poupanca_fiscal = 0;
            }

            // Calcula a taxa efetiva
            $taxa_efetiva = round(($irc / $rai) * 100, 2);
        }

        // Debug dos resultados
        error_log(sprintf(
            "Resultados - IRC: %.2f, IRC Normal: %.2f, Poupança: %.2f, Taxa Efetiva: %.2f%%",
            $irc,
            $irc_normal,
            $poupanca_fiscal,
            $taxa_efetiva
        ));

        // Cálculo do IVA
        $taxa_iva_decimal = $taxa_iva / 100;
        $iva_liquidado = round($valor_vendas_base * $taxa_iva_decimal, 2);
        $iva_dedutivel = round($valor_compras_base * $taxa_iva_decimal, 2);
        $iva_entregar_recuperar = round($iva_liquidado - $iva_dedutivel, 2);

        // Obter empresa_id e user_id da sessão
        $empresa_id = $_SESSION['empresa_id'] ?? null;
        $user_id = $_SESSION['user_id'] ?? null;

        // Query com todos os campos explícitos
        $query = "INSERT INTO simulacao_fiscal (
            empresa_id, user_id,
            conta_7, conta_79, conta_61, conta_62, conta_63, conta_69,
            valor_vendas_base, valor_compras_base, taxa_iva, artigo_41b,
            total_rendimentos, total_gastos, rai, irc, taxa_efetiva,
            poupanca_fiscal, iva_liquidado, iva_dedutivel, iva_entregar_recuperar
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?, ?, ?, ?, ?
        )";

        if (!($stmt = $conn->prepare($query))) {
            throw new Exception('Erro na preparação: ' . $conn->error);
        }

        // Converter artigo_41b para inteiro
        $artigo_41b = (int)$artigo_41b;

        // Primeiro, verificamos se todos os parâmetros estão definidos
        $params = [
            $empresa_id, $user_id,
            $conta_7, $conta_79, $conta_61, $conta_62, $conta_63, $conta_69,
            $valor_vendas_base, $valor_compras_base, $taxa_iva, $artigo_41b,
            $total_rendimentos, $total_gastos, $rai, $irc, $taxa_efetiva,
            $poupanca_fiscal, $iva_liquidado, $iva_dedutivel, $iva_entregar_recuperar
        ];

        foreach ($params as $i => $param) {
            if (!isset($param)) {
                throw new Exception("Parâmetro " . ($i + 1) . " não está definido");
            }
        }

        // i para inteiro, d para double (números decimais)
        if (!$stmt->bind_param(
            "iidddddddddiddddddddd",
            $empresa_id, $user_id,
            $conta_7, $conta_79, $conta_61, $conta_62, $conta_63, $conta_69,
            $valor_vendas_base, $valor_compras_base, $taxa_iva, $artigo_41b,
            $total_rendimentos, $total_gastos, $rai, $irc, $taxa_efetiva,
            $poupanca_fiscal, $iva_liquidado, $iva_dedutivel, $iva_entregar_recuperar
        )) {
            throw new Exception('Erro no bind_param: ' . $stmt->error);
        }

        if (!$stmt->execute()) {
            throw new Exception('Erro ao guardar simulação: ' . $stmt->error);
        }

        $resultado = [
            'sucesso' => true,
            'simulacao_id' => $conn->insert_id,
            'total_rendimentos' => number_format($total_rendimentos, 2, ',', '.'),
            'total_gastos' => number_format($total_gastos, 2, ',', '.'),
            'rai' => number_format($rai, 2, ',', '.'),
            'irc' => number_format($irc, 2, ',', '.'),
            'taxa_efetiva' => number_format($taxa_efetiva, 2, ',', '.'),
            'poupanca_fiscal' => number_format($poupanca_fiscal, 2, ',', '.'),
            'iva_liquidado' => number_format($iva_liquidado, 2, ',', '.'),
            'iva_dedutivel' => number_format($iva_dedutivel, 2, ',', '.'),
            'iva_entregar_recuperar' => number_format($iva_entregar_recuperar, 2, ',', '.'),
            'artigo_41b' => $artigo_41b
        ];

            $stmt->close();
            return json_encode($resultado, JSON_THROW_ON_ERROR);
        } catch (Exception $e) {
            return json_encode(['erro' => $e->getMessage()], JSON_THROW_ON_ERROR);
        }
    }

    function listarSimulacoes() {
        global $conn;
        try {
            // Obter empresa_id da sessão
            $empresa_id = $_SESSION['empresa_id'] ?? null;

            // Preparar a consulta - filtrar por empresa se houver empresa_id
            if ($empresa_id) {
                $sql = "SELECT * FROM simulacao_fiscal WHERE empresa_id = ? ORDER BY created_at DESC LIMIT 10";
                $stmt = $conn->prepare($sql);
                if (!$stmt) {
                    throw new Exception("Erro ao preparar consulta: " . $conn->error);
                }
                $stmt->bind_param("i", $empresa_id);
            } else {
                $sql = "SELECT * FROM simulacao_fiscal ORDER BY created_at DESC LIMIT 10";
                $stmt = $conn->prepare($sql);
                if (!$stmt) {
                    throw new Exception("Erro ao preparar consulta: " . $conn->error);
                }
            }

            // Executar a consulta
            if (!$stmt->execute()) {
                throw new Exception("Erro ao executar consulta: " . $stmt->error);
            }

            // Obter resultados
            $result = $stmt->get_result();
            if ($result === false) {
                throw new Exception("Erro ao obter resultados: " . $stmt->error);
            }

            $simulacoes = [];
            while ($row = $result->fetch_assoc()) {
                // Formatar valores numéricos
                foreach ($row as $key => $value) {
                    if (is_numeric($value) && !in_array($key, ['simulacao_id', 'empresa_id', 'user_id', 'artigo_41b'])) {
                        $row[$key] = number_format(floatval($value), 2, ',', '.');
                    } elseif ($key === 'created_at') {
                        $row[$key] = date('d/m/Y H:i:s', strtotime($value));
                    }
                }
                $simulacoes[] = $row;
            }

            $stmt->close();
            return json_encode(['sucesso' => true, 'dados' => $simulacoes], JSON_THROW_ON_ERROR);
        } catch (Exception $e) {
            return json_encode(['sucesso' => false, 'erro' => $e->getMessage()], JSON_THROW_ON_ERROR);
        }
    }

    function exportarSimulacaoCSV($simulacao_id) {
        global $conn;

        try {
            if (!is_numeric($simulacao_id)) {
                throw new Exception("ID da simulação inválido");
            }

            $stmt = $conn->prepare("SELECT * FROM simulacao_fiscal WHERE simulacao_id = ?");
            if (!$stmt) {
                throw new Exception("Erro ao preparar consulta: " . $conn->error);
            }

            if (!$stmt->bind_param("i", $simulacao_id)) {
                throw new Exception("Erro ao vincular parâmetros: " . $stmt->error);
            }

            if (!$stmt->execute()) {
                throw new Exception("Erro ao executar consulta: " . $stmt->error);
            }

            $result = $stmt->get_result();
            if ($result->num_rows == 0) {
                throw new Exception("Simulação não encontrada");
            }

            $simulacao = $result->fetch_assoc();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment;filename="simulacao_fiscal_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');

        fputcsv($output, ['Descrição', 'Valor'], ';');

        fputcsv($output, ['Data da Simulação', date('d/m/Y', strtotime($simulacao['created_at']))], ';');
        fputcsv($output, ['Conta 7 - Vendas e Serviços', '€ ' . number_format($simulacao['conta_7'], 2, ',', '.')], ';');
        fputcsv($output, ['Conta 79 - Rendimentos Financeiros', '€ ' . number_format($simulacao['conta_79'], 2, ',', '.')], ';');
        fputcsv($output, ['Conta 61 - CMVMC', '€ ' . number_format($simulacao['conta_61'], 2, ',', '.')], ';');
        fputcsv($output, ['Conta 62 - FSE', '€ ' . number_format($simulacao['conta_62'], 2, ',', '.')], ';');
        fputcsv($output, ['Conta 63 - Gastos com Pessoal', '€ ' . number_format($simulacao['conta_63'], 2, ',', '.')], ';');
        fputcsv($output, ['Conta 69 - Gastos Financeiros', '€ ' . number_format($simulacao['conta_69'], 2, ',', '.')], ';');
        fputcsv($output, ['Taxa IVA (%)', number_format($simulacao['taxa_iva'], 0)], ';');
        fputcsv($output, ['Valor base vendas', '€ ' . number_format($simulacao['valor_vendas_base'], 2, ',', '.')], ';');
        fputcsv($output, ['Valor base compras', '€ ' . number_format($simulacao['valor_compras_base'], 2, ',', '.')], ';');
        fputcsv($output, ['Artigo 41º-B', $simulacao['artigo_41b'] ? 'Sim' : 'Não'], ';');
        fputcsv($output, ['', ''], ';');

        fputcsv($output, ['RESULTADOS', ''], ';');
        fputcsv($output, ['Total Rendimentos', '€ ' . number_format($simulacao['total_rendimentos'], 2, ',', '.')], ';');
        fputcsv($output, ['Total Gastos', '€ ' . number_format($simulacao['total_gastos'], 2, ',', '.')], ';');
        fputcsv($output, ['RAI', '€ ' . number_format($simulacao['rai'], 2, ',', '.')], ';');
        fputcsv($output, ['IRC', '€ ' . number_format($simulacao['irc'], 2, ',', '.')], ';');
        fputcsv($output, ['Taxa Efetiva (%)', number_format($simulacao['taxa_efetiva'], 2, ',', '.')], ';');
        fputcsv($output, ['Poupança Fiscal', '€ ' . number_format($simulacao['poupanca_fiscal'], 2, ',', '.')], ';');
        fputcsv($output, ['IVA Liquidado', '€ ' . number_format($simulacao['iva_liquidado'], 2, ',', '.')], ';');
        fputcsv($output, ['IVA Dedutível', '€ ' . number_format($simulacao['iva_dedutivel'], 2, ',', '.')], ';');
        fputcsv($output, ['IVA a Entregar/Recuperar', '€ ' . number_format($simulacao['iva_entregar_recuperar'], 2, ',', '.')], ';');

            fclose($output);
            $stmt->close();
            exit;
        } catch (Exception $e) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['erro' => $e->getMessage()]);
            exit;
        }
    }
}
?>
