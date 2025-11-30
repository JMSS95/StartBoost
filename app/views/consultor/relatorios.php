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
  <title>Relatórios - StartBoost</title>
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
    <?php $current_page = 'relatorios';
    include __DIR__ . '/../components/sidebar-consultor.php'; ?>

    <div class="page-wrapper">
      <div class="page-header d-print-none">
        <div class="container-xl">
          <div class="row g-2 align-items-center">
            <div class="col">
              <h2 class="page-title"><i class="fa-solid fa-chart-line me-2"></i>Relatrios Consolidados</h2>
            </div>
            <div class="col-auto ms-auto">
              <button class="btn btn-primary"><i class="fa-solid fa-file-export me-2"></i>Exportar PDF</button>
            </div>
          </div>
        </div>
      </div>

      <div class="page-body">
        <div class="container-xl">

          <!-- Filtros -->
          <div class="row mb-3">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="row g-2">
                    <div class="col-md-3">
                      <label class="form-label">Cliente</label>
                      <select class="form-select">
                        <option>Todos os clientes</option>
                        <option>TechCorp Lda</option>
                        <option>InovaCom SA</option>
                        <option>DataSoft Lda</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label">Perodo</label>
                      <select class="form-select">
                        <option>Último ms</option>
                        <option>Último trimestre</option>
                        <option>Último ano</option>
                        <option>Personalizado</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label">Tipo de Relatrio</label>
                      <select class="form-select">
                        <option>Todos</option>
                        <option>Financeiro</option>
                        <option>Fiscal</option>
                        <option>RH</option>
                      </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                      <button class="btn btn-primary w-100"><i class="fa-solid fa-filter me-2"></i>Aplicar</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- KPIs Consolidados -->
          <div class="row row-cards mb-3">
            <div class="col-sm-6 col-lg-3">
              <div class="card">
                <div class="card-body">
                  <div class="subheader">Receita Total Clientes</div>
                  <div class="h1">€425.300</div>
                  <div class="text-success"><i class="fa-solid fa-arrow-up"></i> +18%</div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-3">
              <div class="card">
                <div class="card-body">
                  <div class="subheader">Margem Média</div>
                  <div class="h1">28,5%</div>
                  <div class="text-success"><i class="fa-solid fa-arrow-up"></i> +2.1%</div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-3">
              <div class="card">
                <div class="card-body">
                  <div class="subheader">Liquidez Média</div>
                  <div class="h1">1,82</div>
                  <div class="text-warning"><i class="fa-solid fa-minus"></i> Estável</div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-3">
              <div class="card">
                <div class="card-body">
                  <div class="subheader">Endividamento Médio</div>
                  <div class="h1">45,2%</div>
                  <div class="text-danger"><i class="fa-solid fa-arrow-down"></i> -3.5%</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Tabela de Relatrios -->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Relatrios Recentes</h3>
            </div>
            <div class="table-responsive">
              <table class="table table-vcenter card-table">
                <thead>
                  <tr>
                    <th>Cliente</th>
                    <th>Tipo</th>
                    <th>Data</th>
                    <th>Status</th>
                    <th>Valor</th>
                    <th class="w-1"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><strong>TechCorp Lda</strong></td>
                    <td><span class="badge bg-primary">Financeiro</span></td>
                    <td>20/10/2025</td>
                    <td><span class="badge bg-success">Aprovado</span></td>
                    <td>€125.400</td>
                    <td>
                      <button class="btn btn-sm btn-primary"><i class="fa-solid fa-download"></i></button>
                    </td>
                  </tr>
                  <tr>
                    <td><strong>InovaCom SA</strong></td>
                    <td><span class="badge bg-warning">Fiscal</span></td>
                    <td>18/10/2025</td>
                    <td><span class="badge bg-info">Em reviso</span></td>
                    <td>€89.200</td>
                    <td>
                      <button class="btn btn-sm btn-primary"><i class="fa-solid fa-download"></i></button>
                    </td>
                  </tr>
                  <tr>
                    <td><strong>DataSoft Lda</strong></td>
                    <td><span class="badge bg-success">RH</span></td>
                    <td>15/10/2025</td>
                    <td><span class="badge bg-success">Aprovado</span></td>
                    <td>€54.700</td>
                    <td>
                      <button class="btn btn-sm btn-primary"><i class="fa-solid fa-download"></i></button>
                    </td>
                  </tr>
                  <tr>
                    <td><strong>GlobalTech SA</strong></td>
                    <td><span class="badge bg-primary">Financeiro</span></td>
                    <td>12/10/2025</td>
                    <td><span class="badge bg-warning">Pendente</span></td>
                    <td>€156.000</td>
                    <td>
                      <button class="btn btn-sm btn-primary"><i class="fa-solid fa-download"></i></button>
                    </td>
                  </tr>
                </tbody>
              </table>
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
