<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar se está logado
if(!isset($_SESSION['admin']) && !isset($_SESSION['empresa'])){
    header('Location: /StartBoostV2/public/index.php');
    exit;
}

// Definir variáveis da sessão
$nome_utilizador = '';
$tipo_utilizador = '';

if(isset($_SESSION['admin'])){
    $nome_utilizador = $_SESSION['nome_admin'] ?? 'Admin';
    $tipo_utilizador = 'Administrador';
    // Configurar empresa_id para admin visualizar dados da StartBoost
    if (!isset($_SESSION['empresa_id'])) {
        $_SESSION['empresa_id'] = 1;
    }
} else if(isset($_SESSION['empresa'])){
    $nome_utilizador = $_SESSION['nome_empresa'] ?? 'Empresa';
    $tipo_utilizador = 'Empresa';
}

define('ASSETS_VERSION', '1.0');
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title>Simulador Fiscal - StartBoost</title>
    <base href="/StartBoostV2/public/">

    <!-- Tabler CSS -->
    <link href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>" rel="stylesheet"/>
    <link href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>" rel="stylesheet"/>

    <!-- SweetAlert2 CSS -->
    <link href="assets/vendor/sweetalert2/sweetalert2.min.css?v=<?= ASSETS_VERSION ?>" rel="stylesheet"/>

    <!-- Select2 CSS -->
    <link href="assets/vendor/select2/select2.min.css?v=<?= ASSETS_VERSION ?>" rel="stylesheet"/>

    <!-- DataTables CSS -->
    <link href="assets/vendor/datatables/datatables.min.css?v=<?= ASSETS_VERSION ?>" rel="stylesheet"/>
</head>
<body>
    <div class="page">
        <!-- Navbar -->
        <header class="navbar navbar-expand-md sticky-top d-print-none bg-body">
            <div class="container-xl">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="navbar-nav flex-row order-md-last ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown">
                            <span class="avatar avatar-sm">
                                <?php echo strtoupper(substr($nome_utilizador, 0, 1)); ?>
                            </span>
                            <div class="d-none d-xl-block ps-2">
                                <div><?php echo htmlspecialchars($nome_utilizador); ?></div>
                                <div class="mt-1 small text-secondary"><?php echo $tipo_utilizador; ?></div>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <a href="/StartBoostV2/public/auth/alterar-password.php" class="dropdown-item">
                                <i class="ti ti-key me-2"></i>Alterar Password
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="/StartBoostV2/app/controllers/AuthController.php?op=3" class="dropdown-item">
                                <i class="ti ti-logout me-2"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Sidebar -->
        <?php $current_page = 'simulador';
            include __DIR__ . '/../components/sidebar-dashboard.php'; ?>

        <!-- Page wrapper -->
        <div class="page-wrapper">
            <div class="page-header d-print-none">
                <div class="container-xl">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <h2 class="page-title">Simulador Fiscal</h2>
                            <div class="text-muted mt-1">Calcule os impostos e custos da sua empresa</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="page-body">
                <div class="container-xl">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Dados da Empresa</h3>
                                </div>
                                <div class="card-body">
                                    <form>
                                        <h5 class="mb-3">Contas de Rendimentos</h5>

                                        <div class="mb-3">
                                            <label class="form-label required">Conta 7 - Vendas e Serviços (€)</label>
                                            <input type="number" step="0.01" class="form-control" id="conta7" placeholder="Ex: 500000">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Conta 79 - Rendimentos Financeiros (€)</label>
                                            <input type="number" step="0.01" class="form-control" id="conta79" placeholder="Ex: 5000">
                                        </div>

                                        <hr class="my-4">
                                        <h5 class="mb-3">Contas de Gastos</h5>

                                        <div class="mb-3">
                                            <label class="form-label required">Conta 61 - CMVMC (€)</label>
                                            <input type="number" step="0.01" class="form-control" id="conta61" placeholder="Ex: 200000">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label required">Conta 62 - FSE (€)</label>
                                            <input type="number" step="0.01" class="form-control" id="conta62" placeholder="Ex: 100000">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label required">Conta 63 - Gastos com Pessoal (€)</label>
                                            <input type="number" step="0.01" class="form-control" id="conta63" placeholder="Ex: 150000">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Conta 69 - Gastos Financeiros (€)</label>
                                            <input type="number" step="0.01" class="form-control" id="conta69" placeholder="Ex: 2000">
                                        </div>

                                        <hr class="my-4">
                                        <h5 class="mb-3">Cálculo do IRC</h5>

                                        <div class="mb-3">
                                            <label class="form-check">
                                                <input type="checkbox" class="form-check-input" id="artigo41b">
                                                <span class="form-check-label">Aplicar Artigo 41º-B (Benefício Fiscal)</span>
                                            </label>
                                            <div class="form-hint">Benefício fiscal para empresas com RAI até 50.000€</div>
                                        </div>

                                        <hr class="my-4">
                                        <h5 class="mb-3">Dados para Cálculo de IVA</h5>

                                        <div class="mb-3">
                                            <label class="form-label required">Taxa de IVA (%)</label>
                                            <select class="form-select" id="taxaIva">
                                                <option value="">Selecione a taxa</option>
                                                <option value="23">23% - Taxa Normal</option>
                                                <option value="13">13% - Taxa Intermédia</option>
                                                <option value="6">6% - Taxa Reduzida</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label required">Valor base do produto vendido (€)</label>
                                            <input type="number" step="0.01" class="form-control" id="valorVendasBase" placeholder="Ex: 120000">
                                            <div class="form-hint">Valor base das vendas para calcular IVA liquidado</div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label required">Valor base do produto adquirido (€)</label>
                                            <input type="number" step="0.01" class="form-control" id="valorComprasBase" placeholder="Ex: 80000">
                                            <div class="form-hint">Valor base das compras para calcular IVA dedutível</div>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer">
                                    <button type="button" class="btn btn-primary" id="btnCalcular">
                                        <i class="ti ti-calculator me-2"></i>
                                        Calcular Simulação
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div id="resultados">
                                <div class="card">
                                    <div class="card-body text-center text-muted">
                                        <div class="empty-icon mb-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler-calculator" width="48" height="48" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <rect x="4" y="3" width="16" height="18" rx="2"/>
                                                <rect x="8" y="7" width="8" height="3" rx="1"/>
                                                <circle cx="8" cy="14" r="1"/>
                                                <circle cx="12" cy="14" r="1"/>
                                                <circle cx="16" cy="14" r="1"/>
                                                <circle cx="8" cy="17" r="1"/>
                                                <circle cx="12" cy="17" r="1"/>
                                                <circle cx="16" cy="17" r="1"/>
                                            </svg>
                                        </div>
                                        <p class="empty-title">Preencha os dados e calcule</p>
                                        <p class="empty-subtitle text-muted">Os resultados da simulação fiscal aparecerão aqui</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12" id="simulacoesAnteriores"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="assets/vendor/jquery/jquery-3.7.1.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- Tabler Core -->
    <script src="assets/vendor/tabler-core/tabler.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- SweetAlert2 JS -->
    <script src="assets/vendor/sweetalert2/sweetalert2.all.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- Select2 JS -->
    <script src="assets/vendor/select2/select2.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- DataTables JS -->
    <script src="assets/vendor/datatables/datatables.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- Simulador JS -->
    <script src="assets/js/simulador/simulador.js?v=<?= ASSETS_VERSION ?>"></script>
</body>
</html>
