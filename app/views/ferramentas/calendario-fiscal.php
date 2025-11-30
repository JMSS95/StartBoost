<?php
session_start();

// Verificar se está logado (admin ou empresa)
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
} else if(isset($_SESSION['empresa'])){
    $nome_utilizador = $_SESSION['nome'] ?? $_SESSION['nome_empresa'] ?? 'Empresa';
    $tipo_utilizador = 'Empresa';
}

// versão dos assets para cache-busting
define('ASSETS_VERSION', '1.0');
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title>Calendário Fiscal - StartBoost</title>
    <base href="/StartBoostV2/public/">

    <!-- Tabler CSS -->
    <link href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>" rel="stylesheet"/>
    <link href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>" rel="stylesheet"/>

    <!-- Dashboard Shared CSS -->
    <link rel="stylesheet" href="assets/css/shared/dashboard-shared.css?v=<?= ASSETS_VERSION ?>">

    <!-- SweetAlert2 CSS -->
    <link href="assets/vendor/sweetalert2/sweetalert2.min.css?v=<?= ASSETS_VERSION ?>" rel="stylesheet"/>

    <!-- Select2 CSS -->
    <link href="assets/vendor/select2/select2.min.css?v=<?= ASSETS_VERSION ?>" rel="stylesheet"/>

    <!-- Scripts - jQuery PRIMEIRO -->
    <script src="assets/vendor/jquery/jquery-3.7.1.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/sweetalert2/sweetalert2.all.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/select2/select2.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/fullcalendar/fullcalendar.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/js/calendario/calendario.js?v=<?= time() ?>"></script>

    <style>
        .fc-event {
            border-radius: 4px;
            border: none !important;
        }
        .fc-daygrid-event {
            margin: 1px 2px;
        }
        .stats-card {
            transition: transform 0.2s;
        }
        .stats-card:hover {
            transform: translateY(-2px);
        }
        .alert-fiscal {
            border-left: 4px solid #dc3545;
        }
    </style>
</head>
<body>
    <div class="page">
        <!-- Navbar -->
        <header class="navbar navbar-expand-md sticky-top d-print-none bg-body">
            <div class="container-xl">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="navbar-nav flex-row order-md-last ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex align-items-center lh-1 text-reset p-0 nav-link-dropdown" data-bs-toggle="dropdown" aria-label="Abrir menu de utilizador" aria-expanded="false">
                            <span class="avatar avatar-sm avatar-header-dashboard">
                                <?php echo strtoupper(substr($nome_utilizador ?? 'U', 0, 1)); ?>
                            </span>
                            <div class="d-none d-xl-block ps-2">
                                <div><?php echo htmlspecialchars($nome_utilizador ?? 'Utilizador'); ?></div>
                                <div class="mt-1 small text-secondary"><?php echo $tipo_utilizador; ?></div>
                            </div>
                            <i class="ti ti-chevron-down ms-2"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <a href="/StartBoostV2/app/views/auth/alterar-password.php" class="dropdown-item">
                                <i class="ti ti-key me-2"></i>
                                Alterar Password
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="/StartBoostV2/app/controllers/AuthController.php?op=3" class="dropdown-item">
                                <i class="ti ti-logout me-2"></i>
                                Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Sidebar -->
        <?php $current_page = 'calendario';
        include __DIR__ . '/../components/sidebar-dashboard.php'; ?>

        <!-- Page wrapper -->
        <div class="page-wrapper">
            <div class="page-header d-print-none">
                <div class="container-xl">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <h2 class="page-title">Calendário Fiscal</h2>
                            <div class="text-muted">Gerir obrigações fiscais e calendário fiscal português</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page body -->
            <div class="page-body">
                <div class="container-xl">
                    <div class="row row-deck row-cards">
                        <!-- Stats Cards -->
                        <div class="col-sm-6 col-lg-3">
                            <div class="card stats-card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="subheader">Total de Obrigações</div>
                                    </div>
                                    <div class="d-flex align-items-baseline">
                                        <div class="h1 mb-0 me-2" id="totalObrigacoes">0</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="card stats-card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="subheader">Pendentes</div>
                                    </div>
                                    <div class="d-flex align-items-baseline">
                                        <div class="h1 mb-0 me-2 text-yellow" id="obrigacoesPendentes">0</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="card stats-card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="subheader">Concluídas</div>
                                    </div>
                                    <div class="d-flex align-items-baseline">
                                        <div class="h1 mb-0 me-2 text-green" id="obrigacoesConcluidas">0</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="card stats-card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="subheader">Em Atraso</div>
                                    </div>
                                    <div class="d-flex align-items-baseline">
                                        <div class="h1 mb-0 me-2 text-red" id="obrigacoesAtraso">0</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Alert Cards -->
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Alertas Fiscais</h3>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="alert alert-important alert-warning alert-fiscal">
                                                <div class="d-flex">
                                                    <div>
                                                        <svg class="icon alert-icon" width="24" height="24"><use xlink:href="#tabler-alert-triangle"></use></svg>
                                                    </div>
                                                    <div>
                                                        <h4 class="alert-title text-white">Próximos 7 Dias</h4>
                                                        <div class="text-white">
                                                            <span id="obrigacoesProximos7Dias">0</span> obrigações fiscais com vencimento nos próximos 7 dias.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="alert alert-important alert-info alert-fiscal">
                                                <div class="d-flex">
                                                    <div>
                                                        <svg class="icon alert-icon" width="24" height="24"><use xlink:href="#tabler-info-circle"></use></svg>
                                                    </div>
                                                    <div>
                                                        <h4 class="alert-title text-white">Este Mês</h4>
                                                        <div class="text-white">
                                                            <span id="obrigacoesEsteMes">0</span> obrigações fiscais para este mês.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Calendário -->
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div id="calendario"></div>
                                </div>
                                <div class="card-footer text-center">
                                    <input type="file" id="ficheiroICS" accept=".ics" style="display: none;">
                                    <button class="btn btn-primary" id="btnImportarICS">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-upload" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" /><path d="M7 9l5 -5l5 5" /><path d="M12 4l0 12" /></svg>
                                        Importar ICS
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Notificações -->
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Notificações</h3>
                                </div>
                                <div class="card-body" id="notificacoes-list">
                                    <!-- As notificações serão carregadas aqui via JavaScript -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Detalhes do Evento -->
    <div class="modal modal-blur fade" id="modalEventDetails" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="eventDetailsTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="eventDetailsBody">
                    <!-- Content will be injected by JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" id="btnRemoverEvento">Remover</button>
                    <button type="button" class="btn" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Tabler Icons Sprite -->
    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
        <symbol id="tabler-alert-triangle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4"></path><path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"></path><path d="M12 16h.01"></path></symbol>
        <symbol id="tabler-info-circle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path><path d="M12 9h.01"></path><path d="M11 12h1v4h1"></path></symbol>
    </svg>

    <!-- Tabler Core JS -->
    <script src="assets/vendor/tabler-core/tabler.min.js?v=<?= ASSETS_VERSION ?>"></script>
</body>
</html>
