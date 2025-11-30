<?php
session_start();

// Verificar se esta logado como contabilista
if(!isset($_SESSION['contabilista'])){
    header('Location: /StartBoostV2/public/index.php');
    exit;
}

$nome_utilizador = $_SESSION['nome_contabilista'] ?? 'Contabilista';
$foto = $_SESSION['foto'] ?? 'assets/img/perfil_contabilista.png';

// versao dos assets para cache-busting
define('ASSETS_VERSION', '1.0');
?>
<!DOCTYPE html>
<html lang="pt">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Upload de Dados - StartBoost</title>
    <base href="/StartBoostV2/public/">

    <link rel="stylesheet" href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>">
    <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>">
    <link rel="stylesheet" href="assets/vendor/sweetalert2/sweetalert2.css?v=<?= ASSETS_VERSION ?>">
    <link rel="stylesheet" href="assets/css/shared/dashboard-shared.css?v=1.0">
    <link rel="stylesheet" href="assets/css/shared/gestao-dados.css">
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

      <!-- Sidebar -->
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
              <!-- Upload CSV -->
              <li class="nav-item">
                <a class="nav-link active" href="/StartBoostV2/app/views/dados/upload.php">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <i class="ti ti-file"></i>
                  </span>
                  <span class="nav-link-title">Upload CSV</span>
                </a>
              </li>
              <!-- Dados Financeiros -->
              <li class="nav-item">
                <a class="nav-link" href="/StartBoostV2/app/views/dados/gestao-dados-financeiro.php">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <i class="ti ti-table"></i>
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
                    <i class="ti ti-activity"></i>
                  </span>
                  <span class="nav-link-title">Dados Comerciais</span>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </aside>

      <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
          <div class="container-xl">
            <div class="row align-items-center">
              <div class="col">
                <h2 class="page-title">Upload de Dados</h2>
                <div class="text-muted mt-1">
                  Carregue ficheiros CSV - O sistema deteta automaticamente o tipo de dados
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Page body -->
        <div class="page-body">
          <div class="container-xl">
            <!-- Upload Zone -->
            <div class="row row-cards">
              <div class="col-12">
                <div class="card">
                  <div class="card-body p-0">
                    <div class="upload-zone" id="upload-zone">
                      <input type="file" id="file-input" multiple accept=".csv" style="display: none;">

                      <i class="ti ti-file-upload mb-3 text-muted"></i>

                      <h3 class="mb-2">Arraste os ficheiros CSV ou clique aqui</h3>
                      <p class="text-primary">O tipo de dados será detetado automaticamente</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Files List -->
            <div class="row row-cards mt-4" id="files-section" style="display: none;">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Ficheiros Carregados</h3>
                    <div class="card-actions">
                      <button class="btn btn-sm btn-outline-danger" onclick="clearAllFiles()" id="clear-btn">Limpar Tudo</button>
                      <button class="btn btn-sm btn-success ms-2" onclick="processAllFiles()" id="process-btn">Processar Ficheiros</button>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="list-group list-group-flush" id="files-list"></div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Hidden button to trigger the modal programmatically -->
            <button id="trigger-preview-modal" type="button" class="d-none" data-bs-toggle="modal" data-bs-target="#preview-modal">Trigger</button>

            <!-- Preview Modal -->
            <div class="modal fade" id="preview-modal" tabindex="-1" style="z-index: 9999;">
              <div class="modal-dialog modal-xl">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="preview-title">Pr�-visualizao do Ficheiro</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <div class="table-responsive">
                      <table class="table table-striped table-hover" id="preview-table">
                        <thead id="preview-headers"></thead>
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
    </div>

    <script src="assets/vendor/tabler-core/tabler.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/sweetalert2/sweetalert2.all.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/js/shared/empresa-selector.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/js/dados/upload.js?v=<?php echo time(); ?>"></script>
  </body>
</html>
