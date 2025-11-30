<?php
session_start();

// Verificar se está logado como consultor
if(!isset($_SESSION['consultor'])){
    header('Location: /StartBoostV2/public/index.php');
    exit;
}

// Definir variáveis da sessão
$nome_utilizador = $_SESSION['nome_consultor'] ?? 'Consultor';
$tipo_utilizador = 'Consultor';
$foto = 'assets/img/perfil_consultor.png';

// versão dos assets para cache-busting
define('ASSETS_VERSION', '1.0');
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <title>Dashboard Consultor - StartBoost</title>
  <base href="/StartBoostV2/public/">

  <!-- Tabler CSS -->
  <link href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>" rel="stylesheet" />
    <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>">
  <link rel="stylesheet" href="assets/vendor/fontawesome/all.min.css?v=<?= ASSETS_VERSION ?>">
  <link rel="stylesheet" href="assets/css/shared/dashboard-shared.css?v=1.0">

  <style>
    /* Garantir que todos os badges tm texto branco */
    .badge {
      color: white !important;
    }

    .stat-card {
      transition: transform 0.2s;
    }
    .stat-card:hover {
      transform: translateY(-5px);
    }
    .client-avatar {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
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
            <a href="#" class="nav-link d-flex align-items-center lh-1 text-reset p-0 nav-link-dropdown" data-bs-toggle="dropdown" aria-label="Abrir menu de utilizador" aria-expanded="false">
              <span class="avatar avatar-sm avatar-header-consultor">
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
    <?php $current_page = 'dashboard';
    include __DIR__ . '/../components/sidebar-consultor.php'; ?>

    <!-- Page Content -->
    <div class="page-wrapper">
      <div class="page-header d-print-none">
        <div class="container-xl">
          <div class="row g-2 align-items-center">
            <div class="col">
              <h2 class="page-title">
                <i class="fa-solid fa-chart-pie me-2"></i>Dashboard do Consultor
              </h2>
              <p class="text-secondary mt-1">Viso geral da sua atividade de consultoria</p>
            </div>
            <div class="col-auto ms-auto">
              <div class="btn-list">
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

          <!-- KPIs -->
          <div class="row row-deck row-cards mb-3">
            <div class="col-sm-6 col-lg-3">
              <div class="card stat-card">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="subheader">Clientes Ativos</div>
                  </div>
                  <div class="h1 mb-3">8</div>
                  <div class="d-flex mb-2">
                    <div class="text-success">
                      <i class="fa-solid fa-arrow-up"></i> 2 novos este ms
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-sm-6 col-lg-3">
              <div class="card stat-card">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="subheader">Horas Faturadas</div>
                  </div>
                  <div class="h1 mb-3">156h</div>
                  <div class="d-flex mb-2">
                    <div>Este ms</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-sm-6 col-lg-3">
              <div class="card stat-card">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="subheader">Receita Mensal</div>
                  </div>
                  <div class="h1 mb-3">€7.800</div>
                  <div class="d-flex mb-2">
                    <div class="text-success">
                      <i class="fa-solid fa-arrow-up"></i> +12%
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-sm-6 col-lg-3">
              <div class="card stat-card">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="subheader">Tarefas Pendentes</div>
                  </div>
                  <div class="h1 mb-3">12</div>
                  <div class="d-flex mb-2">
                    <div class="text-warning">
                      <i class="fa-solid fa-clock"></i> 3 urgentes
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <!-- Prximas Reuniões -->
            <div class="col-md-6 mb-3">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">
                    <i class="fa-solid fa-calendar-check me-2"></i>Prximas Reuniões
                  </h3>
                </div>
                <div class="list-group list-group-flush">
                  <div class="list-group-item">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="client-avatar" style="background-color: #2fb344;">TC</span>
                      </div>
                      <div class="col">
                        <strong>TechCorp Lda</strong>
                        <div class="text-secondary small">Análise Trimestral</div>
                      </div>
                      <div class="col-auto">
                        <div class="badge bg-primary">Hoje 14:00</div>
                      </div>
                    </div>
                  </div>

                  <div class="list-group-item">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="client-avatar" style="background-color: #f59f00;">IC</span>
                      </div>
                      <div class="col">
                        <strong>InovaCom SA</strong>
                        <div class="text-secondary small">Planeamento Fiscal</div>
                      </div>
                      <div class="col-auto">
                        <div class="badge bg-secondary">Amanh 10:00</div>
                      </div>
                    </div>
                  </div>

                  <div class="list-group-item">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="client-avatar" style="background-color: #0054a6;">DS</span>
                      </div>
                      <div class="col">
                        <strong>DataSoft Lda</strong>
                        <div class="text-secondary small">Reviso de Estratégia</div>
                      </div>
                      <div class="col-auto">
                        <div class="badge bg-secondary">Sex 15:30</div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-footer">
                  <a href="/StartBoost/public/consultor/agenda" class="btn btn-link">Ver toda a agenda</a>
                </div>
              </div>
            </div>

            <!-- Tarefas Urgentes -->
            <div class="col-md-6 mb-3">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">
                    <i class="fa-solid fa-tasks me-2"></i>Tarefas Urgentes
                  </h3>
                </div>
                <div class="list-group list-group-flush">
                  <div class="list-group-item">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="task1">
                      <label class="form-check-label" for="task1">
                        <strong>Relatrio Trimestral - TechCorp</strong>
                        <div class="text-secondary small">
                          <i class="fa-solid fa-clock text-danger"></i> Vence hoje
                        </div>
                      </label>
                    </div>
                  </div>

                  <div class="list-group-item">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="task2">
                      <label class="form-check-label" for="task2">
                        <strong>Análise de Custos - InovaCom</strong>
                        <div class="text-secondary small">
                          <i class="fa-solid fa-clock text-warning"></i> Vence amanh
                        </div>
                      </label>
                    </div>
                  </div>

                  <div class="list-group-item">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="task3">
                      <label class="form-check-label" for="task3">
                        <strong>Follow-up Proposta - GlobalTech</strong>
                        <div class="text-secondary small">
                          <i class="fa-solid fa-clock"></i> Vence em 2 dias
                        </div>
                      </label>
                    </div>
                  </div>
                </div>
                <div class="card-footer">
                  <a href="/StartBoost/public/consultor/agenda" class="btn btn-link">Ver todas as tarefas</a>
                </div>
              </div>
            </div>
          </div>

          <!-- Clientes Recentes -->
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">
                    <i class="fa-solid fa-building me-2"></i>Clientes Ativos
                  </h3>
                </div>
                <div class="table-responsive">
                  <table class="table table-vcenter card-table">
                    <thead>
                      <tr>
                        <th>Empresa</th>
                        <th>Setor</th>
                        <th>Última Interao</th>
                        <th>Status</th>
                        <th>Prxima Ao</th>
                        <th class="w-1"></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>
                          <div class="d-flex align-items-center">
                            <span class="client-avatar me-2" style="background-color: #2fb344;">TC</span>
                            <strong>TechCorp Lda</strong>
                          </div>
                        </td>
                        <td>Tecnologia</td>
                        <td>Há 2 dias</td>
                        <td><span class="badge bg-success">Ativo</span></td>
                        <td>Reunio hoje 14:00</td>
                        <td>
                          <a href="/StartBoost/public/consultor/clientes" class="btn btn-sm btn-primary">Ver</a>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="d-flex align-items-center">
                            <span class="client-avatar me-2" style="background-color: #f59f00;">IC</span>
                            <strong>InovaCom SA</strong>
                          </div>
                        </td>
                        <td>Comércio</td>
                        <td>Há 5 dias</td>
                        <td><span class="badge bg-success">Ativo</span></td>
                        <td>Análise fiscal pendente</td>
                        <td>
                          <a href="/StartBoost/public/consultor/clientes" class="btn btn-sm btn-primary">Ver</a>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="d-flex align-items-center">
                            <span class="client-avatar me-2" style="background-color: #0054a6;">DS</span>
                            <strong>DataSoft Lda</strong>
                          </div>
                        </td>
                        <td>Software</td>
                        <td>Há 1 semana</td>
                        <td><span class="badge bg-warning">Em reviso</span></td>
                        <td>Relatrio mensal</td>
                        <td>
                          <a href="/StartBoost/public/consultor/clientes" class="btn btn-sm btn-primary">Ver</a>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="card-footer">
                  <a href="/StartBoost/public/consultor/clientes" class="btn btn-link">Ver todos os clientes</a>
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
