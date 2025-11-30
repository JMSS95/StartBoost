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
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Agenda & Tarefas - StartBoost</title>
  <base href="/StartBoostV2/public/">
  <link href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>" rel="stylesheet" />
  <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>">
  <link rel="stylesheet" href="assets/vendor/sweetalert2/sweetalert2.min.css?v=<?= ASSETS_VERSION ?>">
  <link rel="stylesheet" href="assets/css/shared/dashboard-shared.css?v=1.0">
  <style>
    /* Garantir que todos os badges tm texto branco */
    .badge {
      color: white !important;
    }

    .calendar-day { min-height: 100px; border: 1px solid #e9ecef; padding: 8px; position: relative; }
    .calendar-day.today { background-color: #e8f4f8; }
    .calendar-event { font-size: 11px; padding: 2px 6px; margin-bottom: 2px; border-radius: 4px; cursor: pointer; }
    .calendar-event.meeting { background-color: #d1e7dd; color: #0f5132; }
    .calendar-event.task { background-color: #fff3cd; color: #856404; }
  </style>
</head>
<body>
  <div class="page">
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
    <?php $current_page = 'agenda';
    include __DIR__ . '/../components/sidebar-consultor.php'; ?>

    <div class="page-wrapper">
      <div class="page-header d-print-none">
        <div class="container-xl">
          <div class="row g-2 align-items-center">
            <div class="col">
              <h2 class="page-title"><i class="fa-solid fa-calendar me-2"></i>Agenda & Tarefas</h2>
            </div>
            <div class="col-auto ms-auto">
              <div class="btn-list">
                <button class="btn btn-outline-primary"><i class="fa-solid fa-plus me-2"></i>Nova Reunio</button>
                <button class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>Nova Tarefa</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="page-body">
        <div class="container-xl">
          <div class="row">

            <!-- Calendário -->
            <div class="col-lg-8 mb-3">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Outubro 2025</h3>
                  <div class="card-actions">
                    <button class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-chevron-left"></i></button>
                    <button class="btn btn-sm btn-outline-primary ms-1"><i class="fa-solid fa-chevron-right"></i></button>
                  </div>
                </div>
                <div class="card-body p-0">
                  <div class="table-responsive">
                    <table class="table table-sm m-0">
                      <thead>
                        <tr>
                          <th class="text-center">Seg</th><th class="text-center">Ter</th><th class="text-center">Qua</th>
                          <th class="text-center">Qui</th><th class="text-center">Sex</th><th class="text-center">Sáb</th><th class="text-center">Dom</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="calendar-day"></td><td class="calendar-day"></td><td class="calendar-day">1</td>
                          <td class="calendar-day">2</td><td class="calendar-day">3</td><td class="calendar-day">4</td><td class="calendar-day">5</td>
                        </tr>
                        <tr>
                          <td class="calendar-day">6</td><td class="calendar-day">7</td><td class="calendar-day">8</td>
                          <td class="calendar-day">9</td><td class="calendar-day">10</td><td class="calendar-day">11</td><td class="calendar-day">12</td>
                        </tr>
                        <tr>
                          <td class="calendar-day">13</td><td class="calendar-day">14</td><td class="calendar-day">15</td>
                          <td class="calendar-day">16</td><td class="calendar-day">17</td><td class="calendar-day">18</td><td class="calendar-day">19</td>
                        </tr>
                        <tr>
                          <td class="calendar-day">20</td><td class="calendar-day">21</td>
                          <td class="calendar-day today">
                            <strong>22</strong>
                            <div class="calendar-event meeting">14:00 TechCorp</div>
                            <div class="calendar-event task">Relatrio</div>
                          </td>
                          <td class="calendar-day">
                            23
                            <div class="calendar-event meeting">10:00 InovaCom</div>
                          </td>
                          <td class="calendar-day">24</td><td class="calendar-day">25</td><td class="calendar-day">26</td>
                        </tr>
                        <tr>
                          <td class="calendar-day">27</td><td class="calendar-day">28</td><td class="calendar-day">29</td>
                          <td class="calendar-day">30</td><td class="calendar-day">31</td><td class="calendar-day"></td><td class="calendar-day"></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <!-- Lista de Tarefas -->
            <div class="col-lg-4">
              <div class="card mb-3">
                <div class="card-header">
                  <h3 class="card-title"><i class="fa-solid fa-tasks me-2"></i>Tarefas Urgentes</h3>
                </div>
                <div class="list-group list-group-flush">
                  <div class="list-group-item">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="t1">
                      <label class="form-check-label" for="t1">
                        <strong>Relatrio Trimestral - TechCorp</strong>
                        <div class="text-danger small"><i class="fa-solid fa-clock"></i> Vence hoje</div>
                      </label>
                    </div>
                  </div>
                  <div class="list-group-item">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="t2">
                      <label class="form-check-label" for="t2">
                        <strong>Análise Custos - InovaCom</strong>
                        <div class="text-warning small"><i class="fa-solid fa-clock"></i> Vence amanh</div>
                      </label>
                    </div>
                  </div>
                  <div class="list-group-item">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="t3">
                      <label class="form-check-label" for="t3">
                        <strong>Follow-up Proposta - GlobalTech</strong>
                        <div class="small"><i class="fa-solid fa-clock"></i> Vence em 2 dias</div>
                      </label>
                    </div>
                  </div>
                </div>
              </div>

              <div class="card">
                <div class="card-header">
                  <h3 class="card-title"><i class="fa-solid fa-calendar-check me-2"></i>Prximas Reuniões</h3>
                </div>
                <div class="list-group list-group-flush">
                  <div class="list-group-item">
                    <div class="badge bg-primary mb-1">Hoje 14:00</div>
                    <div><strong>Análise Trimestral</strong></div>
                    <div class="text-secondary small">TechCorp Lda</div>
                  </div>
                  <div class="list-group-item">
                    <div class="badge bg-secondary mb-1">Amanh 10:00</div>
                    <div><strong>Planeamento Fiscal</strong></div>
                    <div class="text-secondary small">InovaCom SA</div>
                  </div>
                  <div class="list-group-item">
                    <div class="badge bg-secondary mb-1">Sex 15:30</div>
                    <div><strong>Reviso Estratégia</strong></div>
                    <div class="text-secondary small">DataSoft Lda</div>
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
