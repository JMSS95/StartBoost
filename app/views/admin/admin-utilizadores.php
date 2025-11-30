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
    <title>Gestáo de Utilizadores - StartBoost</title>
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

    <!-- Admin Utilizadores CSS -->
    <link rel="stylesheet" href="assets/css/admin/admin-utilizadores.css?v=1.0">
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

              <li class="nav-item active">
                <a class="nav-link" href="/StartBoostV2/app/views/admin/painel-admin.php">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <i class="ti ti-settings"></i>
                  </span>
                  <span class="nav-link-title">Painel de administração
                  </span>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </aside>

      <!-- Page wrapper -->
      <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
          <div class="container-xl">
            <div class="row g-2 align-items-center">
              <div class="col">
                <h2 class="page-title">
                  <i class="fa-solid fa-users me-2"></i>Gestáo de Utilizadores
                </h2>
                <div class="text-secondary mt-1">Ver e gerir empresas, contabilistas e consultores</div>
              </div>
              <div class="col-auto ms-auto">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCriarUtilizador">
                  <i class="fa-solid fa-plus me-2"></i>Criar Utilizador
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Page body -->
        <div class="page-body">
          <div class="container-xl">

            <div class="card">
              <div class="card-body">

                <!-- Filtros -->
                <div class="row mb-3">
                  <div class="col-md-3">
                    <label class="form-label">Tipo de Utilizador</label>
                    <select class="form-select" id="filterTipo">
                      <option value="">Todos os tipos</option>
                      <option value="empresa">Empresas</option>
                      <option value="contabilista">Contabilistas</option>
                      <option value="consultor">Consultores</option>
                      <option value="admin">Admins</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="filterStatus">
                      <option value="">Todos os status</option>
                      <option value="confirmação">confirmaçãos</option>
                      <option value="Pendente">No confirmaçãos</option>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Pesquisar</label>
                    <input type="text" class="form-control" id="searchUtilizadores" placeholder="Pesquisar por email, nome...">
                  </div>
                </div>

                <!-- Grid AG Grid -->
                <div id="gridUtilizadores" class="ag-theme-quartz ag-grid-container overflow-hidden"></div>

              </div>
            </div>

          </div>
        </div>

      </div>
    </div>

    <!-- Modal Criar Utilizador -->
    <div class="modal fade" id="modalCriarUtilizador" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">
              <i class="fa-solid fa-user-plus me-2"></i>Criar Novo Utilizador
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <form id="formCriarUtilizador">
            <div class="modal-body">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label required">Tipo de Utilizador</label>
                  <select class="form-select" id="criarTipo" name="tipo" required>
                    <option value="">Selecione...</option>
                    <option value="empresa">Empresa</option>
                    <option value="contabilista">Contabilista</option>
                    <option value="consultor">Consultor</option>
                    <option value="admin">Administrador</option>
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label required">Email</label>
                  <input type="email" class="form-control" id="criarEmail" name="email" placeholder="exemplo@email.com" required>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label required">Nome</label>
                  <input type="text" class="form-control" id="criarNome" name="nome" placeholder="Nome completo" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label required">Password</label>
                  <input type="password" class="form-control" id="criarPassword" name="password" placeholder="Mnimo 6 caracteres" autocomplete="new-password" required minlength="6">
                </div>
              </div>

              <!-- Campos especficos por tipo -->
              <div id="camposEmpresa" class="campos-especificos" style="display:none;">
                <h4 class="mb-3">informaãães da Empresa</h4>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">NIF</label>
                    <input type="text" class="form-control" name="nif" placeholder="123456789">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Telefone</label>
                    <input type="text" class="form-control" name="telefone" placeholder="+351 912345678">
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label">Morada</label>
                  <input type="text" class="form-control" name="morada" placeholder="Rua, Cdigo Postal, Cidade">
                </div>
              </div>

              <div id="camposContabilista" class="campos-especificos" style="display:none;">
                <h4 class="mb-3">informaãães do Contabilista</h4>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">NIF</label>
                    <input type="text" class="form-control" name="nif_contabilista" placeholder="123456789">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Telefone</label>
                    <input type="text" class="form-control" name="telefone_contabilista" placeholder="+351 912345678">
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label">Nãmero da Ordem</label>
                  <input type="text" class="form-control" name="numero_ordem" placeholder="Ex: 12345">
                </div>
              </div>

              <div id="camposConsultor" class="campos-especificos" style="display:none;">
                <h4 class="mb-3">informaãães do Consultor</h4>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Telefone</label>
                    <input type="text" class="form-control" name="telefone_consultor" placeholder="+351 912345678">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">ãrea de Especialização</label>
                    <input type="text" class="form-control" name="area_especializacao" placeholder="Ex: Finanas, RH, etc">
                  </div>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-check">
                  <input type="checkbox" class="form-check-input" id="criarconfirmação" name="confirmação" value="1" checked>
                  <span class="form-check-label">Marcar como confirmação (utilizador pode fazer login imediatamente)</span>
                </label>
              </div>

              <div id="alertCriar"></div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save me-2"></i>Criar Utilizador
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Scripts -->
    <script src="assets/vendor/bootstrap/popper.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/bootstrap/bootstrap.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/tabler-core/tabler.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/ag-grid/ag-grid-community-34.2.0.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/sweetalert2/sweetalert2.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- Admin Utilizadores JS -->
    <script src="assets/js/admin/admin-utilizadores.js?v=1.0"></script>
  </body>
</html>
