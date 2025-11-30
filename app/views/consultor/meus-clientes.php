<?php
session_start();

// Verificar se está logado como consultor
if(!isset($_SESSION['consultor'])){
    header('Location: /StartBoostV2/public/index.php');
    exit;
}

// Definir variáveis da sessão
$nome_utilizador = $_SESSION['nome'] ?? 'Consultor';
$tipo_utilizador = 'Consultor';

// versão dos assets para cache-busting
define('ASSETS_VERSION', '1.0');
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <title>Meus Clientes - StartBoost</title>
  <base href="/StartBoostV2/public/">

  <!-- Tabler CSS -->
  <link href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>" rel="stylesheet" />
  <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>">
  <link rel="stylesheet" href="assets/vendor/sweetalert2/sweetalert2.min.css?v=<?= ASSETS_VERSION ?>">
  <link rel="stylesheet" href="assets/css/shared/dashboard-shared.css?v=1.0">

  <style>
    /* Garantir que todos os badges tm texto branco */
    .badge {
      color: white !important;
    }

    .client-card {
      transition: all 0.3s;
      cursor: pointer;
    }
    .client-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .client-avatar-lg {
      width: 60px;
      height: 60px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 24px;
      color: white;
    }
  </style>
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
            <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu" style="cursor: pointer;">
              <span class="avatar avatar-sm avatar-header-consultor">
                <?php echo strtoupper(substr($nome_utilizador, 0, 1)); ?>
              </span>
              <div class="d-none d-xl-block ps-2">
                <div><?php echo htmlspecialchars($nome_utilizador); ?></div>
                <div class="mt-1 small text-secondary"><?php echo $tipo_utilizador; ?></div>
              </div>
            </a>
            <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
              <a href="/StartBoostV2/app/views/auth/alterar-password.php" class="dropdown-item">
                <i class="ti ti-key me-2"></i>Alterar Password
              </a>
              <div class="dropdown-divider"></div>
              <a href="/StartBoostV2/app/controllers/AuthController.php?op=3" class="dropdown-item">
                <i class="ti ti-logout me-2"></i>Logout
              </a>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Sidebar -->
    <?php $current_page = 'clientes';
    include __DIR__ . '/../components/sidebar-consultor.php'; ?>

    <!-- Page Content -->
    <div class="page-wrapper">
      <div class="page-header d-print-none">
        <div class="container-xl">
          <div class="row g-2 align-items-center">
            <div class="col">
              <h2 class="page-title">
                <i class="fa-solid fa-users me-2"></i>Meus Clientes
              </h2>
              <p class="text-secondary mt-1">Gestão completa dos seus clientes e projetos</p>
            </div>
            <div class="col-auto ms-auto">
              <div class="btn-list">
                <button class="btn btn-outline-secondary">
                  <i class="fa-solid fa-filter me-2"></i>Filtrar
                </button>
                <button class="btn btn-primary">
                  <i class="fa-solid fa-plus me-2"></i>Novo Cliente
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="page-body">
        <div class="container-xl">

          <!-- Filtros Rápidos -->
          <div class="row mb-3">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="row g-2">
                    <div class="col-md-3">
                      <input type="text" class="form-control" placeholder="Pesquisar cliente...">
                    </div>
                    <div class="col-md-2">
                      <select class="form-select">
                        <option>Todos os status</option>
                        <option>Ativo</option>
                        <option>Em reviso</option>
                        <option>Inativo</option>
                      </select>
                    </div>
                    <div class="col-md-2">
                      <select class="form-select">
                        <option>Todos os setores</option>
                        <option>Tecnologia</option>
                        <option>Comércio</option>
                        <option>Servios</option>
                        <option>Indústria</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Grid de Clientes -->
          <div class="row row-cards">

            <!-- Cliente 1 -->
            <div class="col-md-6 col-lg-4">
              <div class="card client-card">
                <div class="card-body">
                  <div class="row align-items-center mb-3">
                    <div class="col-auto">
                      <span class="client-avatar-lg" style="background-color: #2fb344;">TC</span>
                    </div>
                    <div class="col">
                      <h3 class="mb-0">TechCorp Lda</h3>
                      <div class="text-secondary">Tecnologia</div>
                    </div>
                    <div class="col-auto">
                      <span class="badge bg-success">Ativo</span>
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="row">
                      <div class="col-6">
                        <div class="text-secondary small">NIF</div>
                        <div><strong>501234567</strong></div>
                      </div>
                      <div class="col-6">
                        <div class="text-secondary small">Desde</div>
                        <div><strong>Jan 2024</strong></div>
                      </div>
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="text-secondary small mb-1">Contacto</div>
                    <div class="small">
                      <i class="fa-solid fa-envelope me-1"></i> info@techcorp.pt<br>
                      <i class="fa-solid fa-phone me-1"></i> +351 21 234 5678
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="text-secondary small mb-1">Última interao</div>
                    <div>Há 2 dias - Análise trimestral</div>
                  </div>

                  <div class="d-flex gap-2">
                    <button class="btn btn-primary flex-fill">
                      <i class="fa-solid fa-chart-line me-1"></i> Ver Dashboard
                    </button>
                    <button class="btn btn-outline-primary">
                      <i class="fa-solid fa-ellipsis-v"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Cliente 2 -->
            <div class="col-md-6 col-lg-4">
              <div class="card client-card">
                <div class="card-body">
                  <div class="row align-items-center mb-3">
                    <div class="col-auto">
                      <span class="client-avatar-lg" style="background-color: #f59f00;">IC</span>
                    </div>
                    <div class="col">
                      <h3 class="mb-0">InovaCom SA</h3>
                      <div class="text-secondary">Comércio</div>
                    </div>
                    <div class="col-auto">
                      <span class="badge bg-success">Ativo</span>
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="row">
                      <div class="col-6">
                        <div class="text-secondary small">NIF</div>
                        <div><strong>502345678</strong></div>
                      </div>
                      <div class="col-6">
                        <div class="text-secondary small">Desde</div>
                        <div><strong>Mar 2024</strong></div>
                      </div>
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="text-secondary small mb-1">Contacto</div>
                    <div class="small">
                      <i class="fa-solid fa-envelope me-1"></i> geral@inovacom.pt<br>
                      <i class="fa-solid fa-phone me-1"></i> +351 22 345 6789
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="text-secondary small mb-1">Última interao</div>
                    <div>Há 5 dias - Planeamento fiscal</div>
                  </div>

                  <div class="d-flex gap-2">
                    <button class="btn btn-primary flex-fill">
                      <i class="fa-solid fa-chart-line me-1"></i> Ver Dashboard
                    </button>
                    <button class="btn btn-outline-primary">
                      <i class="fa-solid fa-ellipsis-v"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Cliente 3 -->
            <div class="col-md-6 col-lg-4">
              <div class="card client-card">
                <div class="card-body">
                  <div class="row align-items-center mb-3">
                    <div class="col-auto">
                      <span class="client-avatar-lg" style="background-color: #0054a6;">DS</span>
                    </div>
                    <div class="col">
                      <h3 class="mb-0">DataSoft Lda</h3>
                      <div class="text-secondary">Software</div>
                    </div>
                    <div class="col-auto">
                      <span class="badge bg-warning">Em reviso</span>
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="row">
                      <div class="col-6">
                        <div class="text-secondary small">NIF</div>
                        <div><strong>503456789</strong></div>
                      </div>
                      <div class="col-6">
                        <div class="text-secondary small">Desde</div>
                        <div><strong>Mai 2023</strong></div>
                      </div>
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="text-secondary small mb-1">Contacto</div>
                    <div class="small">
                      <i class="fa-solid fa-envelope me-1"></i> contact@datasoft.pt<br>
                      <i class="fa-solid fa-phone me-1"></i> +351 21 456 7890
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="text-secondary small mb-1">Última interao</div>
                    <div>Há 1 semana - Relatrio mensal</div>
                  </div>

                  <div class="d-flex gap-2">
                    <button class="btn btn-primary flex-fill">
                      <i class="fa-solid fa-chart-line me-1"></i> Ver Dashboard
                    </button>
                    <button class="btn btn-outline-primary">
                      <i class="fa-solid fa-ellipsis-v"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Cliente 4 -->
            <div class="col-md-6 col-lg-4">
              <div class="card client-card">
                <div class="card-body">
                  <div class="row align-items-center mb-3">
                    <div class="col-auto">
                      <span class="client-avatar-lg" style="background-color: #d63939;">GT</span>
                    </div>
                    <div class="col">
                      <h3 class="mb-0">GlobalTech SA</h3>
                      <div class="text-secondary">Tecnologia</div>
                    </div>
                    <div class="col-auto">
                      <span class="badge bg-info">Proposta</span>
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="row">
                      <div class="col-6">
                        <div class="text-secondary small">NIF</div>
                        <div><strong>504567890</strong></div>
                      </div>
                      <div class="col-6">
                        <div class="text-secondary small">Desde</div>
                        <div><strong>-</strong></div>
                      </div>
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="text-secondary small mb-1">Contacto</div>
                    <div class="small">
                      <i class="fa-solid fa-envelope me-1"></i> info@globaltech.pt<br>
                      <i class="fa-solid fa-phone me-1"></i> +351 22 567 8901
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="text-secondary small mb-1">Última interao</div>
                    <div>Há 3 dias - Envio de proposta</div>
                  </div>

                  <div class="d-flex gap-2">
                    <button class="btn btn-primary flex-fill">
                      <i class="fa-solid fa-file-invoice me-1"></i> Ver Proposta
                    </button>
                    <button class="btn btn-outline-primary">
                      <i class="fa-solid fa-ellipsis-v"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Cliente 5 -->
            <div class="col-md-6 col-lg-4">
              <div class="card client-card">
                <div class="card-body">
                  <div class="row align-items-center mb-3">
                    <div class="col-auto">
                      <span class="client-avatar-lg" style="background-color: #206bc4;">EB</span>
                    </div>
                    <div class="col">
                      <h3 class="mb-0">EcoBuilders Lda</h3>
                      <div class="text-secondary">Construo</div>
                    </div>
                    <div class="col-auto">
                      <span class="badge bg-success">Ativo</span>
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="row">
                      <div class="col-6">
                        <div class="text-secondary small">NIF</div>
                        <div><strong>505678901</strong></div>
                      </div>
                      <div class="col-6">
                        <div class="text-secondary small">Desde</div>
                        <div><strong>Jul 2023</strong></div>
                      </div>
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="text-secondary small mb-1">Contacto</div>
                    <div class="small">
                      <i class="fa-solid fa-envelope me-1"></i> geral@ecobuilders.pt<br>
                      <i class="fa-solid fa-phone me-1"></i> +351 21 678 9012
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="text-secondary small mb-1">Última interao</div>
                    <div>Há 4 dias - Consultoria fiscal</div>
                  </div>

                  <div class="d-flex gap-2">
                    <button class="btn btn-primary flex-fill">
                      <i class="fa-solid fa-chart-line me-1"></i> Ver Dashboard
                    </button>
                    <button class="btn btn-outline-primary">
                      <i class="fa-solid fa-ellipsis-v"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Cliente 6 -->
            <div class="col-md-6 col-lg-4">
              <div class="card client-card">
                <div class="card-body">
                  <div class="row align-items-center mb-3">
                    <div class="col-auto">
                      <span class="client-avatar-lg" style="background-color: #ae3ec9;">FS</span>
                    </div>
                    <div class="col">
                      <h3 class="mb-0">FashionStore SA</h3>
                      <div class="text-secondary">Retalho</div>
                    </div>
                    <div class="col-auto">
                      <span class="badge bg-secondary">Inativo</span>
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="row">
                      <div class="col-6">
                        <div class="text-secondary small">NIF</div>
                        <div><strong>506789012</strong></div>
                      </div>
                      <div class="col-6">
                        <div class="text-secondary small">Desde</div>
                        <div><strong>Dez 2022</strong></div>
                      </div>
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="text-secondary small mb-1">Contacto</div>
                    <div class="small">
                      <i class="fa-solid fa-envelope me-1"></i> info@fashionstore.pt<br>
                      <i class="fa-solid fa-phone me-1"></i> +351 22 789 0123
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="text-secondary small mb-1">Última interao</div>
                    <div>Há 2 meses - Encerramento de contrato</div>
                  </div>

                  <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary flex-fill">
                      <i class="fa-solid fa-history me-1"></i> Ver Histrico
                    </button>
                    <button class="btn btn-outline-primary">
                      <i class="fa-solid fa-ellipsis-v"></i>
                    </button>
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
  <script src="assets/vendor/tabler-core/tabler.min.js?v=<?= ASSETS_VERSION ?>"></script>
</body>
</html>

</body>
</html>
