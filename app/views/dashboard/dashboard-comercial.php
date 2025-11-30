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
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, viewport-fit=cover"
    />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Gestão Comercial - StartBoost</title>
    <base href="/StartBoostV2/public/">

    <!-- Tabler CSS -->
    <link
      href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>">

    <!-- jQuery -->
    <script src="assets/vendor/jquery/jquery-3.7.1.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- AG Grid Unified Styles (PADRONIZADO) -->
    <link rel="stylesheet" href="assets/css/shared/ag-grid-unified.css?v=<?php echo time(); ?>">

    <!-- Dashboard Shared CSS -->
    <link rel="stylesheet" href="assets/css/shared/dashboard-shared.css?v=<?= ASSETS_VERSION ?>">

    <!-- Dashboard Comercial CSS -->
    <link rel="stylesheet" href="assets/css/comercial/dashboard-comercial.css?v=1.0">
  </head>

  <body>
    <div class="page">
      <!-- Navbar -->
      <header class="navbar navbar-expand-md sticky-top d-print-none bg-body">
        <div class="container-xl">
          <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#sidebar-menu"
            aria-controls="sidebar-menu"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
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
      <?php $current_page = 'comercial';
        include __DIR__ . '/../components/sidebar-dashboard.php'; ?>
      <!-- Page wrapper -->

      <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
          <div class="container-xl">
            <div class="row g-2 align-items-center">
              <div class="col">
                <div class="page-pretitle">
                  Dashboard e Controle de Vendas
                </div>
                <h2 class="page-title">Gestão Comercial</h2>
              </div>
            </div>

            <!-- KPIs Principais -->
            <div class="row row-cards mt-4">
              <!-- Rentabilidade Mensal -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Rentabilidade Mensal</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-trending-up text-primary" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1 kpi-rentabilidade-mensal">0%</div>
                    <div class="text-muted small">performance comercial</div>
                  </div>
                </div>
              </div>

              <!-- Custo Aquisição Médio -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Custo Aquisição Médio</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-cash text-green" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1 kpi-custo-aquisicao-medio">€0</div>
                    <div class="text-muted small">compras</div>
                  </div>
                </div>
              </div>

              <!-- Margem Operacional -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Margem Operacional</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-percentage text-orange" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1 kpi-margem-operacional">0%</div>
                    <div class="text-muted small">lucratividade</div>
                  </div>
                </div>
              </div>

              <!-- Ticket Médio Global -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Ticket Médio Global</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-receipt text-blue" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1 kpi-ticket-medio-global">€0</div>
                    <div class="text-muted small">vendas</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Page body -->
        <div class="page-body">
          <div class="container-xl">
            <!-- Charts Row 1: Performance Comercial (Linha completa) -->
            <div class="row row-cards mt-2">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">
                      <i class="ti ti-shopping-cart me-2"></i>
                      Performance Comercial & Margem (Jan-Jul)
                    </h3>
                  </div>
                  <div class="card-body">
                    <div
                      class="chart-container-large"
                      id="compras-vendas-chart"
                    ></div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Charts Row 2: Vendas por Produto & Top Clientes (35/65 split) -->
            <div class="row row-cards mt-2">
              <div class="col-md-4">
                <div class="card h-100">
                  <div class="card-header">
                    <h3 class="card-title">
                      <i class="ti ti-users me-2"></i>
                      Vendas por Produto
                    </h3>
                  </div>
                  <div class="card-body">
                    <div
                      class="chart-container-large"
                      id="vendas-artigo-chart"
                    ></div>
                  </div>
                </div>
              </div>
              <div class="col-md-8">
                <div class="card h-100">
                  <div class="card-header">
                    <h3 class="card-title">
                      <i class="ti ti-users me-2"></i>
                      Top Clientes por Volume de Vendas
                    </h3>
                    <div class="card-actions">
                      <div class="d-flex gap-2 align-items-center">
                        <div class="input-icon">
                          <span class="input-icon-addon">
                            <i class="ti ti-circle"></i>
                          </span>
                          <input type="text" class="form-control form-control-sm search-table-input" id="search-top-clientes" placeholder="Pesquisar..." autocomplete="off">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card-body">
                    <!-- AG Grid Table -->
                    <div id="top-clientes-table">
                      <div
                        id="agGridTopClientes"
                        class="ag-theme-quartz"
                      ></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Charts Row 3: Projeções de Receita (Full Width) -->
            <div class="row row-cards mt-2">
              <div class="col-12">
                <div class="card h-100">
                  <div class="card-header">
                    <h3 class="card-title">
                      <i class="ti ti-circle me-2"></i>
                      Projeções de Receita
                    </h3>
                  </div>
                  <div class="card-body">
                    <div
                      class="chart-container-large"
                      id="projecoes-receita-chart"
                    ></div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Fourth Row: Compras por Artigo + Compras vs Vendas por Fornecedor -->
            <div class="row row-cards mt-2">
              <div class="col-md-8">
                <div class="card h-100">
                  <div class="card-header">
                    <h3 class="card-title">
                      <i class="ti ti-circle me-2"></i>
                      Compras por Artigo
                    </h3>
                    <div class="card-actions">
                      <div class="d-flex gap-2 align-items-center">
                        <div class="input-icon">
                          <span class="input-icon-addon">
                            <i class="ti ti-circle"></i>
                          </span>
                          <input type="text" class="form-control form-control-sm search-table-input" id="search-compras" placeholder="Pesquisar..." autocomplete="off">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card-body">
                    <!-- AG Grid Table -->
                    <div id="compras-table">
                      <div
                        id="agGridCompras"
                        class="ag-theme-quartz w-100"
                      ></div>
                    </div>

                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card h-100">
                  <div class="card-header">
                    <h3 class="card-title">
                      <i class="ti ti-truck me-2"></i>
                      Compras vs Vendas por Fornecedor
                    </h3>
                  </div>
                  <div class="card-body">
                    <div
                      class="chart-container-large"
                      id="compras-vendas-fornecedor-chart"
                    ></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ApexCharts -->
    <script src="assets/vendor/apexcharts/apexcharts.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- AG Grid JS -->
    <script src="assets/vendor/ag-grid/ag-grid-community-34.2.0.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- Tabler Core -->
    <script src="assets/vendor/tabler-core/tabler.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- Dashboard Comercial JS -->
    <script src="assets/js/comercial/dashboard.js"></script>
  </body>
</html>
