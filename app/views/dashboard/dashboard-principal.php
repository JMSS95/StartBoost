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
$foto = 'assets/img/default-avatar.jpg';

if(isset($_SESSION['admin'])){
    $nome_utilizador = $_SESSION['nome_admin'] ?? 'Admin';
    $tipo_utilizador = 'Administrador';
    $foto = 'assets/img/perfil_admin.png';
    // Admin sempre vê dados da StartBoost (empresa_id = 1)
    if(!isset($_SESSION['empresa_id'])){
        $_SESSION['empresa_id'] = 1;
    }
} else if(isset($_SESSION['empresa'])){
    $nome_utilizador = $_SESSION['nome_empresa'] ?? 'Empresa';
    $tipo_utilizador = 'Empresa';
    $foto = 'assets/img/perfil_empresa.png';
    // Se empresa não tem empresa_id definido, usar o ID da empresa logada
    if(!isset($_SESSION['empresa_id']) && isset($_SESSION['id_empresa'])){
        $_SESSION['empresa_id'] = $_SESSION['id_empresa'];
    }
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
    <title>Visão Geral - StartBoost</title>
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

    <!-- jQuery -->
    <script src="assets/vendor/jquery/jquery-3.7.1.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- ApexCharts -->
    <script src="assets/vendor/apexcharts/apexcharts.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <link rel="stylesheet" href="assets/css/shared/ag-grid-unified.css?v=<?= ASSETS_VERSION ?>">

    <!-- Dashboard Shared CSS -->
    <link rel="stylesheet" href="assets/css/shared/dashboard-shared.css?v=<?= ASSETS_VERSION ?>">

    <!-- Year Filter CSS -->
    <link rel="stylesheet" href="assets/css/shared/navbar-year-filter.css?v=<?= ASSETS_VERSION ?>">

    <!-- AG Grid JS -->
    <script src="assets/vendor/ag-grid/ag-grid-community-34.2.0.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- Dashboard Principal CSS -->
    <link rel="stylesheet" href="assets/css/dashboard/principal.css?v=<?= ASSETS_VERSION ?>">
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
      <?php $current_page = 'home';
        include __DIR__ . '/../components/sidebar-dashboard.php'; ?>

      <!-- Page wrapper -->
      <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
          <div class="container-xl">
            <div class="row g-2 align-items-center">
              <div class="col">
                <div class="page-pretitle">
                  Resumo consolidado de todas as áreas
                </div>
                <h2 class="page-title">Viso Geral</h2>
              </div>
            </div>

            <!-- KPIs Principais -->
            <div class="row row-cards mt-4">
              <!-- Receita Total (Financeiro) -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Receita Total</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-currency-dollar text-primary" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1 kpi-receita-total">€0</div>
                    <div class="text-muted small">financeiro</div>
                  </div>
                </div>
              </div>

              <!-- Total Vendas (Comercial) -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Total Vendas</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-shopping-cart text-green" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1 kpi-total-vendas">€0</div>
                    <div class="text-muted small">comercial</div>
                  </div>
                </div>
              </div>

              <!-- Remunerações Totais (RH) -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Remunerações Totais</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-users text-blue" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1 kpi-remuneracoes-totais">€0</div>
                    <div class="text-muted small">recursos humanos</div>
                  </div>
                </div>
              </div>

              <!-- Resultado Líquido (Financeiro) -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Resultado Líquido</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-chart-line text-orange" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1 kpi-resultado-liquido">€0</div>
                    <div class="text-muted small">financeiro</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Page body -->
        <div class="page-body">
          <div class="container-xl">
            <!-- Row 1: Timeline Alertas + Viso Integrada -->
            <div class="row row-cards mt-3">
              <!-- Timeline Vertical - Alertas Fiscais -->
              <div class="col-lg-4">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">
                      <i class="ti ti-calendar me-2"></i>
                      Alertas Fiscais
                    </h3>
                  </div>
                  <div class="card-body">
                    <div id="timeline-alertas-fiscais" class="timeline-alertas-container">
                      <!-- Timeline será preenchida via JavaScript -->
                      <div class="text-center text-muted py-5">
                        <div class="spinner-border spinner-border-sm" role="status"></div>
                        <div class="mt-2 small">A carregar alertas...</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Viso Integrada - 3 áreas Correlacionadas -->
              <div class="col-lg-8">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">
                      <i class="ti ti-activity me-2"></i>
                      Viso Integrada do Negócio
                    </h3>
                  </div>
                  <div class="card-body">
                    <div id="chart-visao-integrada" class="chart-container-lg"></div>
                  </div>
                  <div class="card-footer">
                    <div class="row">
                      <div class="col-auto d-flex align-items-center">
                        <span class="legend-indicator bg-primary"></span>
                        <span class="text-muted small ms-2">Receita Total</span>
                      </div>
                      <div class="col-auto d-flex align-items-center">
                        <span class="legend-indicator bg-success"></span>
                        <span class="text-muted small ms-2">Vendas</span>
                      </div>
                      <div class="col-auto d-flex align-items-center">
                        <span class="legend-indicator bg-warning"></span>
                        <span class="text-muted small ms-2">Custos RH</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Row 2: Rentabilidade + Cash Flow -->
            <div class="row row-cards mt-3">
              <!-- Rentabilidade -->
              <div class="col-lg-6">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">
                      <i class="ti ti-currency-dollar me-2"></i>
                      Rentabilidade
                    </h3>
                  </div>
                  <div class="card-body">
                    <div id="chart-rentabilidade" class="chart-container-md"></div>
                  </div>
                </div>
              </div>

              <!-- Cash Flow -->
              <div class="col-lg-6">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">
                      <i class="ti ti-building me-2"></i>
                      Cash Flow Operacional
                    </h3>
                  </div>
                  <div class="card-body">
                    <div id="chart-cashflow" class="chart-container-md"></div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Row 3: Custos RH -->
            <div class="row row-cards mt-3">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">
                      <i class="ti ti-users me-2"></i>
                      Fluxo de Custos com Recursos Humanos
                    </h3>
                  </div>
                  <div class="card-body">
                    <div id="chart-custos-rh" class="chart-container-sm"></div>
                  </div>
                  <div class="card-footer">
                    <div class="row">
                      <div class="col-auto d-flex align-items-center">
                        <span class="legend-indicator bg-success"></span>
                        <span class="text-muted small ms-2">Remuneraões Brutas</span>
                      </div>
                      <div class="col-auto d-flex align-items-center">
                        <span class="legend-indicator bg-warning"></span>
                        <span class="text-muted small ms-2">Encargos Empresa</span>
                      </div>
                      <div class="col-auto d-flex align-items-center">
                        <span class="legend-indicator bg-danger"></span>
                        <span class="text-muted small ms-2">Deduões (IRS + SS)</span>
                      </div>
                      <div class="col-auto d-flex align-items-center">
                        <span class="legend-indicator bg-primary"></span>
                        <span class="text-muted small ms-2">Lquido Pago</span>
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

    <!-- Tabler Core -->
    <script src="assets/vendor/tabler-core/tabler.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- Year Filter Script -->
    <script src="assets/js/shared/navbar-year-filter.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- Dashboard Script -->
    <script src="assets/js/shared/dashboard-principal.js?v=<?= ASSETS_VERSION ?>"></script>
  </body>
</html>
