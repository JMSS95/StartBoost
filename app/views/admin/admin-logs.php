ï»¿<?php
session_start();

// Verificar se está logado como admin
if(!isset($_SESSION['admin'])){
    header('Location: /StartBoostV2/public/index.php');
    exit;
}

// Definir variáveis da sessão
$nome_utilizador = $_SESSION['nome_admin'] ?? 'Admin';
$tipo_utilizador = 'Administrador';

define('ASSETS_VERSION', '1.0');
?>
<!DOCTYPE html>
<html lang="pt">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Logs e Atividades - StartBoost Admin</title>
    <base href="/StartBoostV2/public/">

    <!-- Tabler CSS -->
    <link href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>" rel="stylesheet" />
    <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="assets/vendor/fontawesome/all.min.css?v=<?= ASSETS_VERSION ?>">

    <!-- AG Grid Unified Styles (inclui CDN base + customizações) -->
    <link rel="stylesheet" href="assets/css/shared/ag-grid-unified.css?v=<?php echo time(); ?>">

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="assets/vendor/sweetalert2/sweetalert2.min.css?v=<?= ASSETS_VERSION ?>">

    <!-- Admin Logs CSS -->
    <link rel="stylesheet" href="assets/css/admin/admin-logs.css?v=<?php echo time(); ?>">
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
              <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="avatar avatar-sm avatar-header-sm">
                  <?php echo strtoupper(substr($nome_utilizador, 0, 1)); ?>
                </span>
                <div class="d-none d-xl-block ps-2">
                  <div><?php echo htmlspecialchars($nome_utilizador); ?></div>
                  <div class="mt-1 small text-secondary"><?php echo $tipo_utilizador; ?></div>
                </div>
              </a>
                            <div class="dropdown-menu dropdown-menu-end">
                <a href="/StartBoostV2/app/views/auth/alterar-password.php" class="dropdown-item">
                  <i class="ti ti-key me-2"></i>Alterar Password
                </a>
                <div class="dropdown-divider"></div>
                <a href="/StartBoostV2/app/controllers/AuthController.php?op=3" class="dropdown-item">
                  <i class="ti ti-logout me-2"></i>Sair
                </a>
              </div>
            </div>
          </div>
        </div>
      </header>

      <!-- Sidebar -->
      <aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
        <div class="container-fluid">
          <h1 class="navbar-brand navbar-brand-autodark">
            <div class="d-flex align-items-center text-white text-decoration-none">
              <i class="ti ti-rocket me-2"></i>
              StartBoost
            </div>
          </h1>
          <div class="collapse navbar-collapse" id="sidebar-menu">
            <!-- Admin Sidebar -->
            <ul class="navbar-nav pt-lg-3">
              <li class="nav-item">
                <a class="nav-link" href="/StartBoostV2/app/views/dashboard/dashboard-principal.php">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <i class="ti ti-home"></i>
                  </span>
                  <span class="nav-link-title">Home</span>
                </a>
              </li>

              <!-- Divider -->
              <li class="nav-item">
                <hr class="navbar-divider my-3">
              </li>

              <li class="nav-item">
                <a class="nav-link" href="/StartBoostV2/app/views/dashboard/dashboard-executivo.php">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <i class="ti ti-currency-dollar"></i>
                  </span>
                  <span class="nav-link-title">Gestáo Financeira</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="/StartBoostV2/app/views/dashboard/dashboard-comercial.php">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <i class="ti ti-shopping-cart"></i>
                  </span>
                  <span class="nav-link-title">Gestáo Comercial</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="/StartBoostV2/app/views/dashboard/dashboard-rh.php">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <i class="ti ti-users"></i>
                  </span>
                  <span class="nav-link-title">Gestáo de RH</span>
                </a>
              </li>

              <!-- Divider -->
              <li class="nav-item">
                <hr class="navbar-divider my-3">
              </li>

              <!-- Ferramentas -->
              <li class="nav-item">
                <a class="nav-link" href="/StartBoostV2/app/views/ferramentas/calendario-fiscal.php">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <i class="ti ti-calendar"></i>
                  </span>
                  <span class="nav-link-title">Calendário Fiscal</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="/StartBoostV2/app/views/ferramentas/simulador-fiscal.php">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <i class="ti ti-calculator"></i>
                  </span>
                  <span class="nav-link-title">Simulador Fiscal</span>
                </a>
              </li>

              <!-- Divider -->
              <li class="nav-item">
                <hr class="navbar-divider my-3">
              </li>

              <!-- Painel de administração -->
              <li class="nav-item active">
                <a class="nav-link" href="/StartBoostV2/app/views/admin/painel-admin.php">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <i class="ti ti-settings"></i>
                  </span>
                  <span class="nav-link-title">Painel de administração</span>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </aside>

      <!-- Page Content -->
      <div class="page-wrapper">
        <div class="page-header d-print-none">
          <div class="container-xl">
            <div class="row g-2 align-items-center">
              <div class="col">
                <h2 class="page-title">
                  <i class="fa-solid fa-list me-2"></i>Logs e Atividades do Sistema
                </h2>
              </div>
            </div>
          </div>
        </div>

        <div class="page-body">
          <div class="container-xl">

            <!-- Cards de Estatãsticas -->
            <div class="row row-cards mb-3">
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Total de Logs</div>
                    </div>
                    <div class="h1 mb-0" id="totalLogs">0</div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Logins</div>
                    </div>
                    <div class="h1 mb-0 text-success" id="totalLogins">0</div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Uploads</div>
                    </div>
                    <div class="h1 mb-0 text-primary" id="totalUploads">0</div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Erros</div>
                    </div>
                    <div class="h1 mb-0 text-danger" id="totalErros">0</div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Filtros e Aãães -->
            <div class="card mb-3">
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-md-3">
                    <label class="form-label">Tipo de Utilizador</label>
                    <select class="form-select" id="filtroTipoUtilizador">
                      <option value="todos">Todos</option>
                      <option value="empresa">Empresas</option>
                      <option value="admin">Administradores</option>
                      <option value="contabilista">Contabilistas</option>
                      <option value="consultor">Consultores</option>
                    </select>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">Tipo de Log</label>
                    <select class="form-select" id="filtroTipoLog">
                      <option value="todos">Todos</option>
                      <option value="login">Login</option>
                      <option value="logout">Logout</option>
                      <option value="registro">Registro</option>
                      <option value="upload">Upload</option>
                      <option value="edit">Edição</option>
                      <option value="delete">Delete</option>
                      <option value="error">Erro</option>
                    </select>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Pesquisar</label>
                    <input type="text" class="form-control" id="searchLogs" placeholder="Pesquisar em logs...">
                  </div>

                  <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-danger w-100" id="btnLimparLogs" title="Limpar logs com mais de 90 dias">
                      <i class="fa-solid fa-trash me-2"></i>Limpar Antigos
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Tabela de Logs -->
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Histãrico de Atividades</h3>
              </div>
              <div class="card-body p-0">
                <div id="logsGrid" class="ag-theme-quartz ag-grid-container overflow-hidden"></div>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>

    <!-- Scripts -->
    <script src="assets/vendor/bootstrap/popper.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/bootstrap/bootstrap.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/tabler-core/tabler.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/ag-grid/ag-grid-community-34.2.0.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/sweetalert2/sweetalert2.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- Admin Logs JS -->
    <script src="assets/js/admin/admin-logs.js?v=1.0"></script>
  </body>
