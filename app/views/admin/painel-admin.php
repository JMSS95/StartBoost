<?php
session_start();

// Verificar se está logado como admin
if(!isset($_SESSION['admin'])){
    header('Location: /StartBoostV2/public/index.php');
    exit;
}

// Definir variáveis da sessão
$nome_utilizador = $_SESSION['nome_admin'] ?? 'Admin';
$tipo_utilizador = 'Administrador';

// versão dos assets para cache-busting
define('ASSETS_VERSION', '1.0');
?>
<!DOCTYPE html>
<html lang="pt">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Painel de administração - StartBoost</title>
    <base href="/StartBoostV2/public/">

    <!-- Tabler CSS -->
    <link href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>" rel="stylesheet" />
    <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>">

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Painel Admin CSS -->
    <link rel="stylesheet" href="assets/css/admin/painel-admin.css?v=<?php echo time(); ?>">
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
              <a href="#" class="nav-link d-flex lh-1 text-reset p-0 nav-link-dropdown" data-bs-toggle="dropdown" aria-label="Open user menu">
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
      <?php $current_page = 'admin';
        include __DIR__ . '/../components/sidebar-dashboard.php'; ?>

      <!-- Page wrapper -->
      <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
          <div class="container-xl">
            <div class="row g-2 align-items-center">
              <div class="col">
                <h2 class="page-title">
                  <i class="fa-solid fa-user-shield me-2"></i>Painel de administração
                </h2>
                <div class="text-secondary mt-1">Gestáo do sistema StartBoost</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Page body -->
        <div class="page-body">
          <div class="container-xl">

            <!-- Perfil Admin -->
            <div class="card mb-4">
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-auto">
                    <span class="avatar avatar-xl avatar-content-xl">
                      <?php echo strtoupper(substr($nome_utilizador, 0, 1)); ?>
                    </span>
                  </div>
                  <div class="col">
                    <h3 class="mb-1"><?php echo htmlspecialchars($nome_utilizador); ?></h3>
                    <div class="text-secondary">
                      <i class="fa-solid fa-envelope me-1"></i>
                      <?php echo htmlspecialchars($_SESSION['email_admin'] ?? 'admin@startboost.pt'); ?>
                    </div>
                    <div class="mt-2">
                      <span class="badge bg-primary">Admin</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Acesso Rãpido -->
            <div class="row row-cards">
              <div class="col-md-6">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                      <div class="me-3">
                        <span class="avatar avatar-lg bg-primary-lt">
                          <i class="fa-solid fa-users fa-lg"></i>
                        </span>
                      </div>
                      <div>
                        <h3 class="card-title mb-1">Gestáo de Utilizadores</h3>
                        <div class="text-secondary">Ver e gerir empresas, contabilistas e consultores</div>
                      </div>
                    </div>
                    <div class="mt-4">
                      <a href="/StartBoostV2/app/views/admin/admin-utilizadores.php" class="btn btn-primary">
                        <i class="fa-solid fa-arrow-right me-2"></i>Aceder
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                      <div class="me-3">
                        <span class="avatar avatar-lg bg-info-lt">
                          <i class="fa-solid fa-list fa-lg"></i>
                        </span>
                      </div>
                      <div>
                        <h3 class="card-title mb-1">Logs e Atividades</h3>
                        <div class="text-secondary">Ver histórico de aães e eventos do sistema</div>
                      </div>
                    </div>
                    <div class="mt-4">
                      <a href="/StartBoostV2/app/views/admin/admin-logs.php" class="btn btn-info">
                        <i class="fa-solid fa-arrow-right me-2"></i>Aceder
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Estatsticas Rãpidas -->
            <div class="row row-cards mt-3">
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Total Empresas</div>
                    </div>
                    <div class="h1 mb-3" id="totalEmpresas">0</div>
                    <div class="text-secondary">
                      <i class="fa-solid fa-building me-1"></i>
                      Empresas registadas
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Contabilistas</div>
                    </div>
                    <div class="h1 mb-3" id="totalContabilistas">0</div>
                    <div class="text-secondary">
                      <i class="fa-solid fa-calculator me-1"></i>
                      Contabilistas ativos
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Consultores</div>
                    </div>
                    <div class="h1 mb-3" id="totalConsultores">0</div>
                    <div class="text-secondary">
                      <i class="fa-solid fa-user-tie me-1"></i>
                      Consultores registados
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Total Utilizadores</div>
                    </div>
                    <div class="h1 mb-3" id="totalUtilizadores">0</div>
                    <div class="text-secondary">
                      <i class="fa-solid fa-users me-1"></i>
                      Utilizadores no sistema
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

    <script src="assets/js/admin/painel-admin.js"></script>

    <script>
    </script>
  </body>
</html>
