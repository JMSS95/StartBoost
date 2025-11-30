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
define('ASSETS_VERSION', '1.1');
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
    <title>Gestão Financeira</title>
    <base href="/StartBoostV2/public/">

    <!-- Tabler CSS -->
    <link
      href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>">

    <!-- jQuery -->
    <script src="assets/vendor/jquery/jquery-3.7.1.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- ApexCharts -->
    <script src="assets/vendor/apexcharts/apexcharts.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- AG Grid Unified Styles (inclui CDN base + customizaões) -->
    <link rel="stylesheet" href="assets/css/shared/ag-grid-unified.css?v=<?= ASSETS_VERSION ?>">

    <!-- Dashboard Shared CSS -->
    <link rel="stylesheet" href="assets/css/shared/dashboard-shared.css?v=<?= ASSETS_VERSION ?>">

    <!-- Year Filter CSS -->
    <link rel="stylesheet" href="assets/css/shared/navbar-year-filter.css?v=<?= ASSETS_VERSION ?>">

    <!-- Gestao Dados CSS (Tabs Estilizadas) -->
    <link rel="stylesheet" href="assets/css/shared/gestao-dados.css?v=<?= ASSETS_VERSION ?>">

    <!-- AG Grid JS -->
    <script src="assets/vendor/ag-grid/ag-grid-community-34.2.0.min.js?v=<?= ASSETS_VERSION ?>"></script>
  </head>

  <body>
    <div class="page">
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

          <!-- Filtro de Ano - Lado Esquerdo -->
          <?php include __DIR__ . '/../components/navbar-year-filter.php'; ?>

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
      <?php $current_page = 'financeiro';
        include __DIR__ . '/../components/sidebar-dashboard.php'; ?>

      <!-- Page wrapper -->
      <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
          <div class="container-xl">
            <div class="row g-2 align-items-center">
              <div class="col">
                <div class="page-pretitle">
                  Análise Estratégica e Performance
                </div>
                <h2 class="page-title">Gestão Financeira</h2>
              </div>
            </div>
          </div>
        </div>

        <!-- Page body -->
        <div class="page-body">
          <div class="container-xl">
            <!-- Tabs Navigation -->
            <ul class="nav nav-tabs nav-fill mb-3" role="tablist">
              <li class="nav-item" role="presentation">
                <a href="#tabs-balancete" class="nav-link active" data-bs-toggle="tab" role="tab">
                  <i class="ti ti-rotate-clockwise me-1"></i>
                  Balancete
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a href="#tabs-balanco" class="nav-link" data-bs-toggle="tab" role="tab">
                  <i class="ti ti-calendar-event me-1"></i>
                  Balanço
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a href="#tabs-demonstracoes" class="nav-link" data-bs-toggle="tab" role="tab">
                  <i class="ti ti-file-text me-1"></i>
                  Demonstração de Resultados
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a href="#tabs-fluxo" class="nav-link" data-bs-toggle="tab" role="tab">
                  <i class="ti ti-trending-up me-1"></i>
                  Fluxo de Caixa
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a href="#tabs-racios" class="nav-link" data-bs-toggle="tab" role="tab">
                  <i class="ti ti-calculator me-1"></i>
                  Análise de Rácios
                </a>
              </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content">
                  <!-- TAB: BALANCETE -->
                  <div class="tab-pane active show" id="tabs-balancete" role="tabpanel">
                    <!-- KPI Cards for Balancete -->
                    <div class="row row-cards mt-1 mb-3">
                      <!-- Card 1: Vendas (Contas 72 + 75) -->
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Vendas</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-chart-line text-green" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="kpi-vendas">€0</div>
                            <div class="text-muted small">Contas 72 + 75</div>
                          </div>
                        </div>
                      </div>

                      <!-- Card 2: Custos (Contas 62 + 63 + 64 + 69) -->
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Custos</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-trending-down text-red" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="kpi-custos">€0</div>
                            <div class="text-muted small">Contas 62+63+64+69</div>
                          </div>
                        </div>
                      </div>

                      <!-- Card 3: Dvidas a Receber (Contas 21 + 29) -->
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Dvidas a Receber</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-credit-card text-blue" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="kpi-dividas-receber">€0</div>
                            <div class="text-muted small">Contas 21 + 29</div>
                          </div>
                        </div>
                      </div>

                      <!-- Card 4: Disponibilidades (Contas 12 + 13) -->
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Disponibilidades</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-wallet text-cyan" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="kpi-disponibilidades">€0</div>
                            <div class="text-muted small">Contas 12 + 13</div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Table for Balancete -->
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">
                          <i class="ti ti-file-invoice me-2"></i>
                          Balancete Detalhado
                        </h3>
                        <div class="card-actions d-flex align-items-center">
                          <div class="input-icon">
                            <span class="input-icon-addon">
                              <i class="ti ti-search"></i>
                            </span>
                            <input type="text" class="form-control form-control-sm search-input-compact" placeholder="Pesquisar..." autocomplete="off" id="balancete-search">
                          </div>
                          <div class="btn-group ms-1" role="group">
                            <button type="button" class="btn btn-primary btn-sm" id="btn-chart-balancete" title="Gráfico">
                              <i class="ti ti-chart-line"></i>
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-table-balancete" title="Tabela">
                              <i class="ti ti-table"></i>
                            </button>
                          </div>
                        </div>
                      </div>
                      <div class="card-body p-3">
                        <div id="balancete-chart" class="chart-container dashboard-executivo-chart"></div>
                        <div id="grid-balancete" class="ag-theme-quartz ag-grid-container dashboard-executivo-grid overflow-hidden"></div>
                      </div>
                    </div>
                  </div>

                  <!-- TAB: BALANO -->
                  <div class="tab-pane" id="tabs-balanco" role="tabpanel">
                    <!-- KPI Cards for Balano (4 cards) -->
                    <div class="row row-cards mt-1 mb-3">
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Ativo Total</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-currency-dollar text-success" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="kpi-ativo">€0</div>
                            <div class="text-muted small">ativo</div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Passivo Total</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-alert-triangle text-warning" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="kpi-passivo">€0</div>
                            <div class="text-muted small">passivo</div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Capital Prprio</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-info-circle text-info" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="kpi-capital-proprio">€0</div>
                            <div class="text-muted small">capital próprio</div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Fundo de Maneio</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-shield text-primary" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="kpi-fundo-maneio">€0</div>
                            <div class="text-muted small">fundo maneio</div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Table for Balano -->
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">
                          <i class="ti ti-calendar-event me-2"></i>
                          Balano Patrimonial
                        </h3>
                        <div class="card-actions d-flex align-items-center">
                          <div class="input-icon">
                            <span class="input-icon-addon">
                              <i class="ti ti-search"></i>
                            </span>
                            <input type="text" class="form-control form-control-sm search-input-compact" placeholder="Pesquisar..." autocomplete="off" id="balanco-search">
                          </div>
                          <div class="btn-group ms-1" role="group">
                            <button type="button" class="btn btn-primary btn-sm" id="btn-chart-balanco" title="Gráfico">
                              <i class="ti ti-chart-line"></i>
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-table-balanco" title="Tabela">
                              <i class="ti ti-table"></i>
                            </button>
                          </div>
                        </div>
                      </div>
                      <div class="card-body p-3">
                        <div id="balanco-chart" class="chart-container dashboard-executivo-chart"></div>
                        <div id="grid-balanco" class="ag-theme-quartz ag-grid-container dashboard-executivo-grid overflow-hidden"></div>
                      </div>
                    </div>
                  </div>

                  <!-- TAB: DEMONSTRAÕES -->
                  <div class="tab-pane" id="tabs-demonstracoes" role="tabpanel">
                    <!-- KPI Cards for Demonstrao de Resultados (4 cards) -->
                    <div class="row row-cards mt-1 mb-3">
                      <div class="col-sm-6 col-lg-3">
                        <div class="card" style="min-height: 130px;">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Total Rendimentos</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-currency-euro text-success" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="kpi-total-rendimentos">€0</div>
                            <div class="text-muted small">rendimentos</div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Total Gastos</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-alert-octagon text-danger" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="kpi-total-gastos">€0</div>
                            <div class="text-muted small">gastos</div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Resultado Antes Deprec.</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-circle text-primary" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="kpi-resultado-antes-depreciacao">€0</div>
                            <div class="text-muted small">antes depreciações</div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Resultado Lquido</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-circle text-info" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="kpi-resultado-liquido">€0</div>
                            <div class="text-muted small">resultado líquido</div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Table for Demonstraões -->
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">
                          <i class="ti ti-file-text me-2"></i>
                          Demonstrao de Resultados Detalhada
                        </h3>
                        <div class="card-actions d-flex align-items-center">
                          <div class="input-icon">
                            <span class="input-icon-addon">
                              <i class="ti ti-search"></i>
                            </span>
                            <input type="text" class="form-control form-control-sm search-input-compact" placeholder="Pesquisar..." autocomplete="off" id="demonstracoes-search">
                          </div>
                          <div class="btn-group ms-1" role="group">
                            <button type="button" class="btn btn-primary btn-sm" id="btn-chart-demonstracoes" title="Gráfico">
                              <i class="ti ti-chart-line"></i>
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-table-demonstracoes" title="Tabela">
                              <i class="ti ti-table"></i>
                            </button>
                          </div>
                        </div>
                      </div>
                      <div class="card-body p-3">
                        <div id="demonstracoes-chart" class="chart-container dashboard-executivo-chart"></div>
                        <div id="grid-demonstracoes" class="ag-theme-quartz ag-grid-container dashboard-executivo-grid overflow-hidden"></div>
                      </div>
                    </div>
                  </div>

                  <!-- TAB: FLUXO DE CAIXA -->
                  <div class="tab-pane" id="tabs-fluxo" role="tabpanel">
                    <!-- KPI Cards for Fluxo -->
                    <div class="row row-cards mt-1 mb-3">
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Fluxo Operacional</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-calendar-stats text-primary" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="fluxo-operacional">€0</div>
                            <div class="text-muted small">operacional líquido</div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Fluxo Investimento</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-trending-up text-info" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="fluxo-investimento">€0</div>
                            <div class="text-muted small">investimento</div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Fluxo Financiamento</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-currency-dollar text-success" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="fluxo-financiamento">€0</div>
                            <div class="text-muted small">financiamento</div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Variação de Caixa</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-arrows-diff text-cyan" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="variacao-caixa">+€0</div>
                            <div class="text-muted small">variação total</div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Table for Fluxo -->
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">
                          <i class="ti ti-file-text me-2"></i>
                          Demonstrao dos Fluxos de Caixa
                        </h3>
                        <div class="card-actions d-flex align-items-center">
                          <div class="input-icon">
                            <span class="input-icon-addon">
                              <i class="ti ti-search"></i>
                            </span>
                            <input type="text" class="form-control form-control-sm search-input-compact" placeholder="Pesquisar..." autocomplete="off" id="fluxo-search">
                          </div>
                          <div class="btn-group ms-1" role="group">
                            <button type="button" class="btn btn-primary btn-sm" id="btn-chart-fluxo" title="Gráfico">
                              <i class="ti ti-chart-line"></i>
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-table-fluxo" title="Tabela">
                              <i class="ti ti-table"></i>
                            </button>
                          </div>
                        </div>
                      </div>
                      <div class="card-body p-3">
                        <div id="fluxo-chart" class="chart-container dashboard-executivo-chart"></div>
                        <div id="grid-fluxo" class="ag-theme-quartz ag-grid-container dashboard-executivo-grid overflow-hidden"></div>
                      </div>
                    </div>
                  </div>

                  <!-- TAB: ANLISE DE RCIOS -->
                  <div class="tab-pane" id="tabs-racios" role="tabpanel">
                    <!-- KPI Cards for Rácios -->
                    <div class="row row-cards mt-2 mb-3">
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Rentab. Capital Próprio</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-percentage text-primary" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="rentabilidade-cp">0%</div>
                            <div class="text-muted small">ROE</div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Rentab. dos Ativos</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-chart-pie text-success" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="rentabilidade-ativos">0%</div>
                            <div class="text-muted small">ROA</div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Liquidez Geral</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-droplet text-info" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="liquidez-geral">0</div>
                            <div class="text-muted small">índice liquidez</div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-6 col-lg-3">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex align-items-center">
                              <div class="subheader">Autonomia Financeira</div>
                              <div class="ms-auto lh-1">
                                <i class="ti ti-shield-check text-cyan" style="font-size: 2.5rem;"></i>
                              </div>
                            </div>
                            <div class="h1 mb-1" id="autonomia-financeira">0%</div>
                            <div class="text-muted small">solvabilidade</div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Table for Rácios -->
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">
                          <i class="ti ti-currency-dollar me-2"></i>
                          Rácios Financeiros
                        </h3>
                        <div class="card-actions d-flex align-items-center">
                          <div class="input-icon">
                            <span class="input-icon-addon">
                              <i class="ti ti-search"></i>
                            </span>
                            <input type="text" class="form-control form-control-sm search-input-compact" placeholder="Pesquisar..." autocomplete="off" id="racios-search">
                          </div>
                          <div class="btn-group ms-1" role="group">
                            <button type="button" class="btn btn-primary btn-sm" id="btn-chart-racios" title="Gráfico">
                              <i class="ti ti-chart-line"></i>
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-table-racios" title="Tabela">
                              <i class="ti ti-table"></i>
                            </button>
                          </div>
                        </div>
                      </div>
                      <div class="card-body p-3">
                        <div id="racios-chart" class="chart-container dashboard-executivo-chart"></div>
                        <div id="racios-grid" class="ag-theme-quartz dashboard-executivo-grid"></div>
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

    <!-- ApexCharts -->
    <script src="assets/vendor/apexcharts/apexcharts.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- Tabler Core -->
    <script src="assets/vendor/tabler-core/tabler.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- AG Grid JS -->
    <script src="assets/vendor/ag-grid/ag-grid-community-34.2.0.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- Year Filter Script -->
    <script src="assets/js/shared/navbar-year-filter.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- Dashboard Executivo - JavaScript único para todas as tabs -->
    <script src="assets/js/executivo/dashboard.js?v=<?= ASSETS_VERSION ?>"></script>

  </body>
</html>
