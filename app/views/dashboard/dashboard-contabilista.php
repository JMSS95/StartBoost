<?php
session_start();

// Verificar se esta logado como contabilista
if(!isset($_SESSION['contabilista'])){
    header('Location: /StartBoostV2/public/index.php');
    exit;
}

$nome_utilizador = $_SESSION['nome_contabilista'] ?? 'Contabilista';
$foto = $_SESSION['foto'] ?? '/StartBoostV2/public/assets/img/default-avatar.png';

// versao dos assets para cache-busting
define('ASSETS_VERSION', '1.0');
?>
<!DOCTYPE html>
<html lang="pt">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard Contabilista - StartBoost</title>
    <base href="/StartBoostV2/public/">

    <link rel="stylesheet" href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>">
    <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.0.1/styles/ag-grid.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.0.1/styles/ag-theme-alpine.min.css">
    <link rel="stylesheet" href="assets/css/shared/dashboard-shared.css?v=1.0">
    <link rel="stylesheet" href="assets/css/shared/gestao-dados.css">
    <style>
      /* Garantir que badges na grid têm texto branco */
      .ag-theme-alpine .badge {
        color: #fff !important;
      }

      /* Scroll customizado para lista de empresas */
      .card-body:has(#empresas-atividade-list)::-webkit-scrollbar {
        width: 6px;
      }

      .card-body:has(#empresas-atividade-list)::-webkit-scrollbar-track {
        background: #f1f3f5;
        border-radius: 3px;
      }

      .card-body:has(#empresas-atividade-list)::-webkit-scrollbar-thumb {
        background: #adb5bd;
        border-radius: 3px;
      }

      .card-body:has(#empresas-atividade-list)::-webkit-scrollbar-thumb:hover {
        background: #868e96;
      }

      /* Espaçamento entre itens da lista */
      #empresas-atividade-list .list-group-item {
        border-bottom: 1px solid #e9ecef;
      }

      #empresas-atividade-list .list-group-item:last-child {
        border-bottom: none;
      }
    </style>
  </head>
  <body>
    <div class="page">
      <!-- Navbar Horizontal -->
      <header class="navbar navbar-expand-md sticky-top d-print-none bg-body">
        <div class="container-xl">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="navbar-nav flex-row d-none d-md-flex">
            <?php include __DIR__ . '/../components/empresa-selector.php'; ?>
          </div>

          <div class="navbar-nav flex-row order-md-last ms-auto">
            <div class="nav-item dropdown">
              <a href="#" class="nav-link d-flex align-items-center lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Abrir menu de utilizador" aria-expanded="false">
                <span class="avatar avatar-sm avatar-header-dashboard">
                  <?php echo strtoupper(substr($nome_utilizador, 0, 1)); ?>
                </span>
                <div class="d-none d-xl-block ps-2">
                  <div><?php echo htmlspecialchars($nome_utilizador); ?></div>
                  <div class="mt-1 small text-secondary">Contabilista</div>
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

      <!-- Sidebar Inline -->
      <aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
        <div class="container-fluid">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu">
            <span class="navbar-toggler-icon"></span>
          </button>
          <h1 class="navbar-brand navbar-brand-autodark">
            <div class="d-flex align-items-center text-white text-decoration-none">
              <i class="ti ti-rocket me-2"></i>
              StartBoost
            </div>
          </h1>
          <div class="navbar-nav flex-row d-lg-none">
            <div class="nav-item dropdown">
              <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown">
                <span class="avatar avatar-sm" style="background-image: url('<?php echo $foto; ?>')"></span>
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
          <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">
              <!-- Dashboard -->
              <li class="nav-item active">
                <a class="nav-link" href="/StartBoostV2/app/views/dashboard/dashboard-contabilista.php">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <i class="ti ti-dashboard"></i>
                  </span>
                  <span class="nav-link-title">Dashboard</span>
                </a>
              </li>
              <!-- Dados Financeiros -->
              <li class="nav-item">
                <a class="nav-link" href="/StartBoostV2/app/views/dados/gestao-dados-financeiro.php">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <i class="ti ti-currency-dollar"></i>
                  </span>
                  <span class="nav-link-title">Dados Financeiros</span>
                </a>
              </li>
              <!-- Dados RH -->
              <li class="nav-item">
                <a class="nav-link" href="/StartBoostV2/app/views/dados/gestao-dados-rh.php">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <i class="ti ti-users"></i>
                  </span>
                  <span class="nav-link-title">Dados RH</span>
                </a>
              </li>
              <!-- Dados Comerciais -->
              <li class="nav-item">
                <a class="nav-link" href="/StartBoostV2/app/views/dados/gestao-dados-comercial.php">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <i class="ti ti-shopping-cart"></i>
                  </span>
                  <span class="nav-link-title">Dados Comerciais</span>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </aside>

      <!-- Page Content -->
      <div class="page-wrapper">
        <!-- Page Header -->
        <div class="page-header d-print-none">
          <div class="container-xl">
            <div class="row g-2 align-items-center mb-3">
              <div class="col">
                <h2 class="page-title mb-1">
                  <i class="ti ti-dashboard me-2"></i>
                  Dashboard Contabilista
                </h2>
                <div class="text-muted small">
                  <i class="ti ti-clock me-1"></i>
                  Última atividade: <span id="ultima-atividade-subtitle">-</span>
                </div>
              </div>
            </div>

            <!-- KPIs Principais -->
            <div class="row row-cards mt-4">
              <!-- Recursos Humanos -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Recursos Humanos</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-users text-blue" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1" id="stat-rh">0</div>
                    <div class="text-muted small">atividades registadas</div>
                  </div>
                </div>
              </div>

              <!-- Financeiro -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Financeiro</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-currency-dollar text-green" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1" id="stat-financeiro">0</div>
                    <div class="text-muted small">atividades registadas</div>
                  </div>
                </div>
              </div>

              <!-- Comercial -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Comercial</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-shopping-cart text-orange" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1" id="stat-comercial">0</div>
                    <div class="text-muted small">atividades registadas</div>
                  </div>
                </div>
              </div>

              <!-- Total Registos -->
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Total Registos</div>
                      <div class="ms-auto lh-1">
                        <i class="ti ti-database text-primary" style="font-size: 2.5rem;"></i>
                      </div>
                    </div>
                    <div class="h1 mb-1" id="total-registos">0</div>
                    <div class="text-muted small">em todas as áreas</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Page Body -->
        <div class="page-body">
          <div class="container-xl">

            <!-- Tabs Navigation -->
            <ul class="nav nav-tabs nav-fill mb-3" role="tablist">
              <li class="nav-item" role="presentation">
                <a href="#tab-visao-geral" class="nav-link active" data-bs-toggle="tab" aria-selected="true" role="tab">
                  <i class="ti ti-chart-bar me-1"></i>
                  Visão Geral
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a href="#tab-upload" class="nav-link" data-bs-toggle="tab" aria-selected="false" role="tab">
                  <i class="ti ti-upload me-1"></i>
                  Upload
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a href="#tab-historico" class="nav-link" data-bs-toggle="tab" aria-selected="false" role="tab">
                  <i class="ti ti-history me-1"></i>
                  Histórico
                </a>
              </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content">

                      <!-- Tab 1: Visão Geral -->
                      <div class="tab-pane active show" id="tab-visao-geral" role="tabpanel">

                        <!-- Layout: Lista de Empresas + Gráfico -->
                        <div class="row">
                          <!-- Lista de Empresas com Atividade - 30% -->
                          <div class="col-lg-4">
                            <div class="card" style="height: 500px;">
                              <div class="card-header">
                                <h3 class="card-title">
                                  <i class="ti ti-building me-2"></i>
                                  Empresas com Atividade Recente
                                </h3>
                              </div>
                              <div class="card-body p-0" style="overflow-y: auto; max-height: 440px; scrollbar-width: thin;">
                                <div class="list-group list-group-flush" id="empresas-atividade-list">
                                  <div class="text-center text-muted py-5">
                                    <div class="spinner-border spinner-border-sm" role="status"></div>
                                    <p class="mt-2 small">A carregar empresas...</p>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                          <!-- Gráfico Evolução - 70% -->
                          <div class="col-lg-8">
                            <div class="card" style="height: 500px;">
                              <div class="card-header">
                                <h3 class="card-title">Evolução de Uploads (Últimos 12 Meses)</h3>
                              </div>
                              <div class="card-body">
                                <div id="chart-evolucao-uploads" style="height: 420px;"></div>
                              </div>
                            </div>
                          </div>
                        </div>

                      </div>

                      <!-- Tab 2: Upload -->
                      <div class="tab-pane" id="tab-upload" role="tabpanel">
                        <div class="row">
                          <div class="col-12">

                            <!-- Upload Zone -->
                            <div class="card mb-3">
                              <div class="card-header">
                                <h3 class="card-title">Upload de Ficheiros CSV</h3>
                                <p class="text-muted mb-0 mt-1">O tipo de dados será detetado automaticamente</p>
                              </div>
                              <div class="card-body text-center p-0">
                                <input type="file" id="file-input" accept=".csv" multiple style="display: none;">
                                <label for="file-input" id="upload-zone" style="display: block; border: 2px dashed #206bc4; border-radius: 8px; padding: 3rem; cursor: pointer; margin: 0;">
                                  <i class="ti ti-cloud-upload" style="font-size: 4rem; color: #206bc4;"></i>
                                  <h3 class="mt-3">Arraste ficheiros CSV aqui</h3>
                                  <p class="text-primary mb-2">ou clique em qualquer parte desta área</p>
                                  <p class="text-muted small">Suporta múltiplos ficheiros e tipos diferentes</p>
                                </label>
                              </div>
                            </div>

                            <!-- Files List -->
                            <div class="row row-cards mt-3" id="files-section" style="display: none;">
                              <div class="col-12">
                                <div class="card">
                                  <div class="card-header">
                                    <h3 class="card-title">
                                      <i class="ti ti-files me-2"></i>
                                      Ficheiros Carregados
                                    </h3>
                                    <div class="card-actions">
                                      <button class="btn btn-danger" onclick="clearAllFiles()" id="clear-btn">
                                        <i class="ti ti-trash me-1"></i>
                                        Limpar Tudo
                                      </button>
                                      <button class="btn btn-primary ms-2" onclick="processAllFiles()" id="process-btn">
                                        <i class="ti ti-upload me-1"></i>
                                        Processar Ficheiros
                                      </button>
                                    </div>
                                  </div>
                                  <div class="card-body p-0">
                                    <div class="list-group list-group-flush" id="files-list"></div>
                                  </div>
                                </div>
                              </div>
                            </div>

                            <!-- Preview Modal -->
                            <div class="modal fade" id="preview-modal" tabindex="-1" style="z-index: 9999;">
                              <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="preview-title">Pré-visualização do Ficheiro</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                  </div>
                                  <div class="modal-body">
                                    <div class="table-responsive">
                                      <table class="table table-striped table-hover table-sm" id="preview-table">
                                        <thead class="table-light" id="preview-headers"></thead>
                                        <tbody id="preview-data"></tbody>
                                      </table>
                                    </div>
                                  </div>
                                  <div class="modal-footer">
                                    <div class="me-auto">
                                      <small class="text-muted" id="preview-info"></small>
                                    </div>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                  </div>
                                </div>
                              </div>
                            </div>

                          </div>
                        </div>
                      </div>

                      <!-- Tab 3: Histórico -->
                      <div class="tab-pane" id="tab-historico" role="tabpanel">
                        <div class="row">
                          <div class="col-12">
                            <div class="card">
                              <div class="card-header">
                                <h3 class="card-title">Histórico de Atividades</h3>
                              </div>
                              <div class="card-body p-0">
                                <div id="grid-historico" class="ag-theme-alpine" style="height: 400px; width: 100%;"></div>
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

    <!-- Scripts -->
    <script src="assets/vendor/jquery/jquery-3.7.1.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/tabler-core/tabler.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/apexcharts/apexcharts.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/ag-grid-community@31.0.1/dist/ag-grid-community.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Empresa Selector -->
    <script src="assets/js/shared/empresa-selector.js?v=<?= ASSETS_VERSION ?>"></script>

    <script src="assets/js/contabilista/dashboard-contabilista.js?v=<?= ASSETS_VERSION ?>"></script>
  </body>
</html>
