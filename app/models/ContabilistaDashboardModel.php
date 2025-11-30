<?php

class ContabilistaDashboardModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getKPIs() {
        $kpis = [
            'total_empresas' => 0,
            'total_registos' => 0,
            'ultima_atividade' => null
        ];

        // Total de empresas
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM empresas");
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $kpis['total_empresas'] = (int)$row['total'];
        }

        // Total de atividades registadas nos logs
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) as total
            FROM system_logs
            WHERE tipo IN ('upload', 'edit', 'delete', 'registro', 'info')
        ");
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $kpis['total_registos'] = (int)$row['total'];
        }

        // Última atividade
        $stmt = $this->conn->prepare("
            SELECT created_at
            FROM system_logs
            WHERE tipo IN ('upload', 'edit', 'delete', 'registro', 'info')
            ORDER BY created_at DESC
            LIMIT 1
        ");
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $kpis['ultima_atividade'] = $row['created_at'];
        }

        return $kpis;
    }

    public function getEstatisticasPorArea() {
        $stats = [
            'rh' => 0,
            'financeiro' => 0,
            'comercial' => 0
        ];

        // Contar atividades por categoria baseado nas tabelas mencionadas nos logs
        $stmt = $this->conn->prepare("
            SELECT
                SUM(CASE
                    WHEN descricao LIKE '%colaboradores%'
                    OR descricao LIKE '%mapa_vencimentos%'
                    OR descricao LIKE '%processamentos%'
                    OR acao LIKE '%Upload RH%'
                    THEN 1 ELSE 0
                END) as rh,
                SUM(CASE
                    WHEN descricao LIKE '%balancete%'
                    OR descricao LIKE '%balanco%'
                    OR descricao LIKE '%demonstracao_resultados%'
                    OR acao LIKE '%Upload Financeiro%'
                    THEN 1 ELSE 0
                END) as financeiro,
                SUM(CASE
                    WHEN descricao LIKE '%vendas_por_artigo%'
                    OR descricao LIKE '%compras_por_artigo%'
                    OR acao LIKE '%Upload Comercial%'
                    THEN 1 ELSE 0
                END) as comercial
            FROM system_logs
            WHERE tipo IN ('upload', 'edit', 'delete', 'registro', 'info')
        ");
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $stats['rh'] = (int)$row['rh'];
            $stats['financeiro'] = (int)$row['financeiro'];
            $stats['comercial'] = (int)$row['comercial'];
        }

        return $stats;
    }

    public function getEvolucaoUploads() {
        $evolucao = [];

        $stmt = $this->conn->prepare("
            SELECT
                DATE_FORMAT(created_at, '%Y-%m') as mes,
                COUNT(*) as total
            FROM system_logs
            WHERE (tipo = 'upload' OR acao LIKE '%Upload%')
            AND created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY mes
            ORDER BY mes ASC
        ");
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $evolucao[] = [
                'mes' => $row['mes'],
                'total' => (int)$row['total']
            ];
        }

        return $evolucao;
    }

    public function getTop5EmpresasRecentes() {
        $empresas = [];

        $stmt = $this->conn->prepare("
            SELECT
                e.id,
                e.nome_empresa,
                MAX(al.created_at) as ultima_atividade,
                COUNT(al.id) as total_atividades
            FROM empresas e
            INNER JOIN system_logs al ON e.id = al.empresa_id
            WHERE al.tipo IN ('upload', 'edit', 'delete', 'registro', 'info')
            AND al.created_at >= DATE_SUB(NOW(), INTERVAL 3 MONTH)
            GROUP BY e.id, e.nome_empresa
            ORDER BY ultima_atividade DESC, total_atividades DESC
        ");
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $empresas[] = [
                'id' => (int)$row['id'],
                'nome' => $row['nome_empresa'],
                'ultima_atividade' => $row['ultima_atividade'],
                'total_atividades' => (int)$row['total_atividades']
            ];
        }

        return $empresas;
    }

    public function getHistoricoAtividades($limite = 50) {
        $historico = [];

        $stmt = $this->conn->prepare("
            SELECT
                al.id,
                al.created_at,
                al.acao,
                al.descricao,
                al.tipo,
                u.email as usuario,
                u.id as user_id,
                u.tipo as tipo_usuario,
                e.nome_empresa
            FROM system_logs al
            LEFT JOIN users u ON al.user_id = u.id
            LEFT JOIN empresas e ON al.empresa_id = e.id
            WHERE (
                al.tipo IN ('upload', 'edit', 'delete', 'registro', 'info')
                OR al.acao LIKE '%Upload%'
                OR al.acao LIKE '%update%'
                OR al.acao LIKE '%delete%'
                OR al.acao LIKE '%Atualizar%'
                OR al.acao LIKE '%Delete%'
            )
            ORDER BY al.created_at DESC
            LIMIT ?
        ");
        $stmt->bind_param("i", $limite);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            // Extrair informações baseado no tipo de ação
            if ($row['tipo'] === 'upload') {
                $info = $this->extrairInfoUpload($row['acao'], $row['descricao']);
            } else {
                $info = $this->extrairInfoAcao($row['acao'], $row['descricao'], $row['tipo']);
            }

            $historico[] = [
                'id' => (int)$row['id'],
                'data_hora' => $row['created_at'],
                'empresa' => $row['nome_empresa'] ?? 'N/A',
                'tipo_acao' => $info['tipo'],
                'tabela' => $info['tabela'],
                'num_registos' => $info['registos'],
                'usuario' => $row['usuario']
            ];
        }

        return $historico;
    }

    private function extrairInfoUpload($acao, $descricao) {
        $info = [
            'tipo' => $acao, // "Upload RH", "Upload Financeiro", "Upload Comercial"
            'tabela' => 'N/A',
            'registos' => 0
        ];

        // Extrair tabela da descrição: "Upload de {tabela}:"
        if (preg_match('/Upload de ([^:]+):/i', $descricao, $matches)) {
            $info['tabela'] = trim($matches[1]);
        }

        // Extrair número total de registos: "(X total)"
        if (preg_match('/\((\d+)\s+total\)/i', $descricao, $matches)) {
            $info['registos'] = (int)$matches[1];
        }

        return $info;
    }

    private function extrairInfoAcao($acao, $descricao, $tipo) {
        $info = [
            'tipo' => 'Outro',
            'tabela' => 'N/A',
            'registos' => 1
        ];

        // Processar ações específicas antigas
        if (stripos($acao, 'Upload Balanço') !== false || stripos($acao, 'Upload Balanco') !== false) {
            $info['tipo'] = 'Upload Financeiro';
            $info['tabela'] = 'balanco';
            return $info;
        }

        if (stripos($acao, 'Atualizar Balanço') !== false || stripos($acao, 'Atualizar Balanco') !== false) {
            $info['tipo'] = 'Edição';
            $info['tabela'] = 'balanco';
            return $info;
        }

        if (stripos($acao, 'Delete Balancete') !== false || stripos($acao, 'Delete Balanco') !== false) {
            $info['tipo'] = 'Eliminação';
            $info['tabela'] = stripos($acao, 'Balancete') !== false ? 'balancete' : 'balanco';
            return $info;
        }

        // Mapear tipo para ação legível
        $tipos_map = [
            'edit' => 'Edição',
            'delete' => 'Eliminação',
            'registro' => 'Adição Manual',
            'update' => 'Edição',
            'info' => 'Outro'
        ];

        if ($tipo && isset($tipos_map[$tipo])) {
            $info['tipo'] = $tipos_map[$tipo];
        }

        // Refinar tipo baseado na ação/descrição
        if (stripos($acao, 'delete') !== false || stripos($descricao, 'eliminado') !== false) {
            $info['tipo'] = 'Eliminação';
        } elseif (stripos($acao, 'update') !== false || stripos($descricao, 'atualizado') !== false) {
            $info['tipo'] = 'Edição';
        }

        // Tentar extrair tabela da descrição (formato: "Tabela: {tabela}")
        if (preg_match('/Tabela:\s*(\w+)/i', $descricao, $matches)) {
            $info['tabela'] = $matches[1];
        }
        // Formato antigo: "... na tabela {tabela}"
        elseif (preg_match('/\btabela\s+(\w+)/i', $descricao, $matches)) {
            $info['tabela'] = $matches[1];
        } else {
            // Lista expandida de palavras-chave para tabelas
            $tabelas_map = [
                'colaboradores' => 'colaboradores',
                'mapa_vencimentos' => 'mapa_vencimentos',
                'processamentos' => 'processamentos',
                'balancete' => 'balancete',
                'balanco' => 'balanco',
                'balanço' => 'balanco',
                'demonstracao_resultados' => 'demonstracao_resultados',
                'demonstração' => 'demonstracao_resultados',
                'vendas_por_artigo' => 'vendas_por_artigo',
                'vendas_por_cliente' => 'vendas_por_cliente',
                'vendas_por_periodo' => 'vendas_por_periodo',
                'compras_por_artigo' => 'compras_por_artigo',
                'compras_por_fornecedor' => 'compras_por_fornecedor',
                'compras_por_periodo' => 'compras_por_periodo',
                'vendas' => 'vendas_por_artigo',
                'compras' => 'compras_por_artigo'
            ];

            $texto_completo = strtolower($acao . ' ' . $descricao);
            foreach ($tabelas_map as $palavra_chave => $nome_tabela) {
                if (stripos($texto_completo, $palavra_chave) !== false) {
                    $info['tabela'] = $nome_tabela;
                    break;
                }
            }
        }

        // Extrair número de registos
        if (preg_match('/Registro\s+[\w-]+/i', $descricao)) {
            // Formato: "Registro C00001-05 atualizado..."
            $info['registos'] = 1;
        } elseif (preg_match('/(\d+)\s+registo\(s\)\s+removido/i', $descricao, $matches)) {
            // Formato: "X registo(s) removido(s)" (eliminação em lote)
            $info['registos'] = (int)$matches[1];
        } elseif (preg_match('/(\d+)\s+registo/i', $descricao, $matches)) {
            // Formato genérico: "X registo"
            $info['registos'] = (int)$matches[1];
        }

        return $info;
    }

    public function getAllData() {
        $start = microtime(true);

        $kpis = $this->getKPIs();
        error_log("[PERF] getKPIs(): " . round((microtime(true) - $start) * 1000, 2) . "ms");

        $start = microtime(true);
        $stats = $this->getEstatisticasPorArea();
        error_log("[PERF] getEstatisticasPorArea(): " . round((microtime(true) - $start) * 1000, 2) . "ms");

        $start = microtime(true);
        $evolucao = $this->getEvolucaoUploads();
        error_log("[PERF] getEvolucaoUploads(): " . round((microtime(true) - $start) * 1000, 2) . "ms");

        $start = microtime(true);
        $top_empresas = $this->getTop5EmpresasRecentes();
        error_log("[PERF] getTop5EmpresasRecentes(): " . round((microtime(true) - $start) * 1000, 2) . "ms");

        $start = microtime(true);
        $historico = $this->getHistoricoAtividades(50);
        error_log("[PERF] getHistoricoAtividades(50): " . round((microtime(true) - $start) * 1000, 2) . "ms");

        return [
            'kpis' => $kpis,
            'stats_por_area' => $stats,
            'evolucao_uploads' => $evolucao,
            'top_empresas_recentes' => $top_empresas,
            'historico' => $historico
        ];
    }
}
