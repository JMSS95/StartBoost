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
    <title>Gestão de RH</title>
    <base href="/StartBoostV2/public/">

    <!-- Tabler CSS -->
    <link
      href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>"
      rel="stylesheet"
    />
    <link
      href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>"
      rel="stylesheet"
    />



    <!-- AG Grid Unified Styles (PADRONIZADO) -->
    <link rel="stylesheet" href="assets/css/shared/ag-grid-unified.css?v=<?= ASSETS_VERSION ?>">

    <!-- Dashboard Shared CSS -->
    <link rel="stylesheet" href="assets/css/shared/dashboard-shared.css?v=<?= ASSETS_VERSION ?>">

    <!-- Gestao Dados CSS (Tab Styling) -->
    <link rel="stylesheet" href="assets/css/shared/gestao-dados.css?v=<?= ASSETS_VERSION ?>">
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
      <?php $current_page = 'rh';
        include __DIR__ . '/../components/sidebar-dashboard.php'; ?>
      <!-- Page wrapper -->

      <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
          <div class="container-xl">
            <div class="row g-2 align-items-center">
              <div class="col">
                <div class="page-pretitle">
                  administração e Controle de Pessoal
                </div>
                <h2 class="page-title">Gestão de RH</h2>
              </div>
            </div>

            <!-- KPIs Principais -->
            <div class="row row-cards mt-4">
              <!-- Remunerações Totais -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Remunerações Totais</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-currency-euro text-primary" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1 kpi-total-remuneracoes">€0</div>
                    <div class="text-muted small">vencimentos</div>
                  </div>
                </div>
              </div>

              <!-- Pagamentos Líquidos -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Pagamentos Líquidos</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-cash text-green" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1 kpi-total-liquido">€0</div>
                    <div class="text-muted small">processamentos</div>
                  </div>
                </div>
              </div>

              <!-- Custo Total -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Custo Total</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-chart-pie text-orange" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1 kpi-cost-total">€46.913</div>
                    <div class="text-muted small">despesas totais</div>
                  </div>
                </div>
              </div>

              <!-- Total Colaboradores -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Total Colaboradores</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-users text-blue" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1 kpi-total-colaboradores">0</div>
                    <div class="text-muted small">recursos humanos</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Page body -->
        <div class="page-body">
          <div class="container-xl">
            <!-- Charts Row - Análise Estratégica/Financeira -->
            <div class="row row-cards mt-2">
              <div class="col-md-6">
                <div class="card h-100">
                  <div class="card-header">
                    <h3 class="card-title">
                      <i class="ti ti-briefcase me-2"></i>
                      Top 5 Colaboradores por Custo
                    </h3>
                  </div>
                  <div class="card-body">
                    <div
                      class="chart-container-large"
                      id="top5-colaboradores-chart"
                    ></div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="card h-100">
                  <div class="card-header">
                    <h3 class="card-title">
                      <i class="ti ti-circle me-2"></i>
                      Peso Relativo dos Top 5
                    </h3>
                  </div>
                  <div class="card-body">
                    <div
                      class="chart-container-large"
                      id="peso-relativo-chart"
                    ></div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Dados Detalhados: Tabs Estilo Tabler -->
            <div class="row row-cards mt-2">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs nav-fill" data-bs-toggle="tabs" role="tablist">
                      <li class="nav-item" role="presentation">
                        <a href="#tab-mapa-vencimentos" class="nav-link active" data-bs-toggle="tab" role="tab">
                          <i class="ti ti-users me-1"></i>
                          Mapa de Vencimentos
                        </a>
                      </li>
                      <li class="nav-item" role="presentation">
                        <a href="#tab-processamentos" class="nav-link" data-bs-toggle="tab" role="tab">
                          <i class="ti ti-user-plus me-1"></i>
                          Processamento Detalhado
                        </a>
                      </li>
                    </ul>
                  </div>
                  <div class="card-body">
                    <div class="tab-content">
                      <!-- TAB 1: Mapa de Vencimentos -->
                      <div class="tab-pane active show" id="tab-mapa-vencimentos" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                          <div>
                            <h3 class="mb-1">Resumo por Colaborador</h3>
                            <p class="text-secondary mb-0 small">Vista consolidada: vencimentos, lquido e encargos</p>
                          </div>
                          <div class="input-icon">
                            <span class="input-icon-addon">
                              <i class="ti ti-circle"></i>
                            </span>
                            <input type="text" class="form-control" id="search-mapa-vencimentos" placeholder="Pesquisar..." autocomplete="off">
                          </div>
                        </div>
                        <div id="grid-mapa-vencimentos" class="ag-theme-quartz ag-grid-container overflow-hidden"></div>
                      </div>

                      <!-- TAB 2: Processamentos -->
                      <div class="tab-pane" id="tab-processamentos" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                          <div>
                            <h3 class="mb-1">Movimentos Detalhados</h3>
                            <p class="text-secondary mb-0 small">Remuneraões e deduões linha a linha</p>
                          </div>
                          <div class="input-icon">
                            <span class="input-icon-addon">
                              <i class="ti ti-circle"></i>
                            </span>
                            <input type="text" class="form-control" id="search-processamentos" placeholder="Pesquisar..." autocomplete="off">
                          </div>
                        </div>
                        <div id="grid-processamentos" class="ag-theme-quartz ag-grid-container overflow-hidden"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- jQuery -->
    <script src="assets/vendor/jquery/jquery-3.7.1.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- ApexCharts -->
    <script src="assets/vendor/apexcharts/apexcharts.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- AG Grid JS -->
    <script src="assets/vendor/ag-grid/ag-grid-community-34.2.0.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- Tabler Core -->
    <script src="assets/vendor/tabler-core/tabler.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- Custom JS -->
    <script src="assets/js/rh/dashboard.js?v=<?= ASSETS_VERSION ?>"></script>

  </body>
</html>
