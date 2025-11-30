<?php
session_start();

// Verificar se está logado como contabilista
if(!isset($_SESSION['contabilista'])){
    header('Location: /StartBoostV2/public/index.php');
    exit;
}

// Definir variáveis da sessão
$nome_utilizador = $_SESSION['nome_contabilista'] ?? 'Contabilista';
$foto = $_SESSION['foto'] ?? 'assets/img/perfil_contabilista.png';

// versão dos assets para cache-busting
define('ASSETS_VERSION', '1.0');
?>
<!DOCTYPE html>
<html lang="pt">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Gestão de Dados Comerciais - StartBoost</title>
    <base href="/StartBoostV2/public/">

    <link rel="stylesheet" href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>">
    <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>">
    <link rel="stylesheet" href="assets/vendor/sweetalert2/sweetalert2.css?v=<?= ASSETS_VERSION ?>">

    <link rel="stylesheet" href="assets/css/shared/ag-grid-unified.css?v=<?= ASSETS_VERSION ?>">

    <!-- Dashboard Shared CSS -->
    <link rel="stylesheet" href="assets/css/shared/dashboard-shared.css?v=<?= ASSETS_VERSION ?>">

    <link rel="stylesheet" href="assets/css/shared/gestao-dados.css?v=<?= ASSETS_VERSION ?>">
  </head>
  <body>
    <div class="page">
      <!-- Navbar -->
      <header class="navbar navbar-expand-md sticky-top d-print-none bg-body">
        <div class="container-xl">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="navbar-nav flex-row d-none d-md-flex">
            <?php include __DIR__ . '/../components/empresa-selector.php'; ?>
          </div>

          <div class="navbar-nav flex-row order-md-last ms-auto">{
            <div class="nav-item dropdown">
              <a href="#" class="nav-link d-flex align-items-center lh-1 text-reset p-0 nav-link-dropdown" data-bs-toggle="dropdown" aria-label="Abrir menu de utilizador" aria-expanded="false">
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
                <span class="avatar avatar-sm" style="background-image: url('<?php echo htmlspecialchars($foto); ?>')"></span>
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
              <li class="nav-item">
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
                <a class="nav-link active" href="/StartBoostV2/app/views/dados/gestao-dados-comercial.php">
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

      <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
          <div class="container-xl">
            <div class="row align-items-center">
              <div class="col">
                <h2 class="page-title mb-1">Gestão de Dados Comerciais</h2>
                <div class="text-muted small">
                  <i class="ti ti-clock me-1"></i>
                  Última atividade: <span id="ultima-atividade-subtitle">-</span>
                </div>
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
                <a class="nav-link active" data-bs-toggle="tab" href="#compras-artigo-tab" role="tab">
                  <i class="ti ti-chart-dots me-1"></i>
                  Compras por Artigo
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#compras-fornecedor-tab" role="tab">
                  <i class="ti ti-users me-1"></i>
                  Compras por Fornecedor
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#compras-periodo-tab" role="tab">
                  <i class="ti ti-calendar me-1"></i>
                  Compras por periodo
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#vendas-artigo-tab" role="tab">
                  <i class="ti ti-shopping-cart me-1"></i>
                  Vendas por Artigo
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#vendas-cliente-tab" role="tab">
                  <i class="ti ti-users me-1"></i>
                  Vendas por Cliente
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#vendas-periodo-tab" role="tab">
                  <i class="ti ti-calendar me-1"></i>
                  Vendas por periodo
                </a>
              </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content">
              <!-- Compras por Artigo Tab -->
              <div class="tab-pane fade show active" id="compras-artigo-tab" role="tabpanel">
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Dados Existentes</h3>
                        <div class="card-actions d-flex align-items-center">
                          <!-- Campo de Pesquisa -->
                          <input type="text" id="search-compras-artigo" class="form-control form-control-sm me-2 search-table-input" placeholder="Pesquisar..." oninput="pesquisarComprasArtigo(this.value)">

                          <!-- Botão Eliminar Selecionados -->
                          <button id="btn-delete-selected-compras-artigo" class="btn btn-danger btn-sm btn-fixed-height me-2" style="display: none;" onclick="deleteSelectedComprasArtigo()">
                            <i class="ti ti-trash me-1"></i>
                            Eliminar (<span id="count-selected-compras-artigo">0</span>)
                          </button>

                          <button class="btn btn-primary btn-sm btn-fixed-height" data-bs-toggle="modal" data-bs-target="#modal-compras-artigo">
                            <i class="ti ti-plus me-1"></i>
                            Adicionar Compra
                          </button>
                        </div>
                      </div>
                      <div class="card-body p-0">
                        <div id="grid-compras-artigo" class="ag-theme-quartz ag-grid-container overflow-hidden gestao-dados"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Compras por Fornecedor Tab -->
              <div class="tab-pane fade" id="compras-fornecedor-tab" role="tabpanel">
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Dados Existentes</h3>
                        <div class="card-actions d-flex align-items-center">
                          <!-- Campo de Pesquisa -->
                          <input type="text" id="search-compras-fornecedor" class="form-control form-control-sm me-2 search-table-input" placeholder="Pesquisar..." oninput="pesquisarComprasFornecedor(this.value)">

                          <!-- Botão Eliminar Selecionados -->
                          <button id="btn-delete-selected-compras-fornecedor" class="btn btn-danger btn-sm btn-fixed-height me-2" style="display: none;" onclick="deleteSelectedComprasFornecedor()">
                            <i class="ti ti-trash me-1"></i>
                            Eliminar (<span id="count-selected-compras-fornecedor">0</span>)
                          </button>

                          <button class="btn btn-primary btn-sm btn-fixed-height" data-bs-toggle="modal" data-bs-target="#modal-compras-fornecedor">
                            <i class="ti ti-plus me-1"></i>
                            Adicionar Compra
                          </button>
                        </div>
                      </div>
                      <div class="card-body p-0">
                        <div id="grid-compras-fornecedor" class="ag-theme-quartz ag-grid-container overflow-hidden gestao-dados"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Compras por periodo Tab -->
              <div class="tab-pane fade" id="compras-periodo-tab" role="tabpanel">
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Dados Existentes</h3>
                        <div class="card-actions d-flex align-items-center">
                          <!-- Campo de Pesquisa -->
                          <input type="text" id="search-compras-periodo" class="form-control form-control-sm me-2 search-table-input" placeholder="Pesquisar..." oninput="pesquisarComprasPeriodo(this.value)">

                          <!-- Botão Eliminar Selecionados -->
                          <button id="btn-delete-selected-compras-periodo" class="btn btn-danger btn-sm btn-fixed-height me-2" style="display: none;" onclick="deleteSelectedComprasPeriodo()">
                            <i class="ti ti-trash me-1"></i>
                            Eliminar (<span id="count-selected-compras-periodo">0</span>)
                          </button>

                          <button class="btn btn-primary btn-sm btn-fixed-height" data-bs-toggle="modal" data-bs-target="#modal-compras-periodo">
                            <i class="ti ti-plus me-1"></i>
                            Adicionar Compra
                          </button>
                        </div>
                      </div>
                      <div class="card-body p-0">
                        <div id="grid-compras-periodo" class="ag-theme-quartz ag-grid-container overflow-hidden gestao-dados"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Vendas por Artigo Tab -->
              <div class="tab-pane fade" id="vendas-artigo-tab" role="tabpanel">
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Dados Existentes</h3>
                        <div class="card-actions d-flex align-items-center">
                          <!-- Campo de Pesquisa -->
                          <input type="text" id="search-vendas-artigo" class="form-control form-control-sm me-2 search-table-input" placeholder="Pesquisar..." oninput="pesquisarVendasArtigo(this.value)">

                          <!-- Botão Eliminar Selecionados -->
                          <button id="btn-delete-selected-vendas-artigo" class="btn btn-danger btn-sm btn-fixed-height me-2" style="display: none;" onclick="deleteSelectedVendasArtigo()">
                            <i class="ti ti-trash me-1"></i>
                            Eliminar (<span id="count-selected-vendas-artigo">0</span>)
                          </button>

                          <button class="btn btn-primary btn-sm btn-fixed-height" data-bs-toggle="modal" data-bs-target="#modal-vendas-artigo">
                            <i class="ti ti-plus me-1"></i>
                            Adicionar Venda
                          </button>
                        </div>
                      </div>
                      <div class="card-body p-0">
                        <div id="grid-vendas-artigo" class="ag-theme-quartz ag-grid-container overflow-hidden gestao-dados"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Vendas por Cliente Tab -->
              <div class="tab-pane fade" id="vendas-cliente-tab" role="tabpanel">
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Dados Existentes</h3>
                        <div class="card-actions d-flex align-items-center">
                          <!-- Campo de Pesquisa -->
                          <input type="text" id="search-vendas-cliente" class="form-control form-control-sm me-2 search-table-input" placeholder="Pesquisar..." oninput="pesquisarVendasCliente(this.value)">

                          <!-- Botão Eliminar Selecionados -->
                          <button id="btn-delete-selected-vendas-cliente" class="btn btn-danger btn-sm btn-fixed-height me-2" style="display: none;" onclick="deleteSelectedVendasCliente()">
                            <i class="ti ti-trash me-1"></i>
                            Eliminar (<span id="count-selected-vendas-cliente">0</span>)
                          </button>

                          <button class="btn btn-primary btn-sm btn-fixed-height" data-bs-toggle="modal" data-bs-target="#modal-vendas-cliente">
                            <i class="ti ti-plus me-1"></i>
                            Adicionar Venda
                          </button>
                        </div>
                      </div>
                      <div class="card-body p-0">
                        <div id="grid-vendas-cliente" class="ag-theme-quartz ag-grid-container overflow-hidden gestao-dados"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Vendas por periodo Tab -->
              <div class="tab-pane fade" id="vendas-periodo-tab" role="tabpanel">
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Dados Existentes</h3>
                        <div class="card-actions d-flex align-items-center">
                          <!-- Campo de Pesquisa -->
                          <input type="text" id="search-vendas-periodo" class="form-control form-control-sm me-2 search-table-input" placeholder="Pesquisar..." oninput="pesquisarVendasPeriodo(this.value)">

                          <!-- Botão Eliminar Selecionados -->
                          <button id="btn-delete-selected-vendas-periodo" class="btn btn-danger btn-sm btn-fixed-height me-2" style="display: none;" onclick="deleteSelectedVendasPeriodo()">
                            <i class="ti ti-trash me-1"></i>
                            Eliminar (<span id="count-selected-vendas-periodo">0</span>)
                          </button>

                          <button class="btn btn-primary btn-sm btn-fixed-height" data-bs-toggle="modal" data-bs-target="#modal-vendas-periodo">
                            <i class="ti ti-plus me-1"></i>
                            Adicionar Venda
                          </button>
                        </div>
                      </div>
                      <div class="card-body p-0">
                        <div id="grid-vendas-periodo" class="ag-theme-quartz ag-grid-container overflow-hidden gestao-dados"></div>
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

    <!-- Modal Compras por Artigo -->
    <div class="modal modal-blur fade" id="modal-compras-artigo" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-centered modal-dialog-scrollable modal-dialog-70vw" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Adicionar Compra por Artigo</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form id="form-compras-artigo" method="POST">
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label required">Artigo</label>
                  <input type="text" class="form-control" name="Artigo" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Descrição</label>
                  <input type="text" class="form-control" name="Descricao">
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Total de Compras</label>
                  <input type="number" class="form-control" name="TotalCompras" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Total Compras Homólogas</label>
                  <input type="number" class="form-control" name="TotalComprasHomologas" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Variação de Compras</label>
                  <input type="number" class="form-control" name="VariacaoCompras" step="0.01" required>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-check me-1"></i>
                Confirmar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Compras por Fornecedor -->
    <div class="modal modal-blur fade" id="modal-compras-fornecedor" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-centered modal-dialog-scrollable modal-dialog-70vw" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Adicionar Compra por Fornecedor</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form id="form-compras-fornecedor" method="POST">
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label required">Fornecedor</label>
                  <input type="text" class="form-control" name="Fornecedor" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Nome</label>
                  <input type="text" class="form-control" name="Nome">
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Volume Líquido Compras</label>
                  <input type="number" class="form-control" name="VolumeLiquidoCompras" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Volume Líquido Compras (Homólogo)</label>
                  <input type="number" class="form-control" name="VolumeLiquidoComprasHomologo" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Variação</label>
                  <input type="number" class="form-control" name="Variacao" step="0.01" required>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-check me-1"></i>
                Confirmar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Compras por periodo -->
    <div class="modal modal-blur fade" id="modal-compras-periodo" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-centered modal-dialog-scrollable modal-dialog-70vw" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Adicionar Compra por periodo</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form id="form-compras-periodo" method="POST">
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-3">
                  <label class="form-label required">Mês</label>
                  <select class="form-select" name="Mes" required>
                    <option value="">Selecione...</option>
                    <option value="janeiro">Janeiro</option>
                    <option value="fevereiro">Fevereiro</option>
                    <option value="março">Março</option>
                    <option value="abril">Abril</option>
                    <option value="maio">Maio</option>
                    <option value="junho">Junho</option>
                    <option value="julho">Julho</option>
                    <option value="agosto">Agosto</option>
                    <option value="setembro">Setembro</option>
                    <option value="outubro">Outubro</option>
                    <option value="novembro">Novembro</option>
                    <option value="dezembro">Dezembro</option>
                  </select>
                </div>
                <div class="col-md-3">
                  <label class="form-label required">Volume Líquido Compras</label>
                  <input type="number" class="form-control" name="VolumeLiquidoCompras" step="0.01" required>
                </div>
                <div class="col-md-3">
                  <label class="form-label required">Volume Líquido Compras Corrente</label>
                  <input type="number" class="form-control" name="VolumeLiquidoComprasCorrente" step="0.01" required>
                </div>
                <div class="col-md-3">
                  <label class="form-label required">Variação</label>
                  <input type="number" class="form-control" name="Variacao" step="0.01" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label required">Volume Líquido Compras (Homólogo)</label>
                  <input type="number" class="form-control" name="VolumeLiquidoComprasHomologo" step="0.01" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label required">Volume Líquido Compras Corrente (Homólogo)</label>
                  <input type="number" class="form-control" name="VolumeLiquidoComprasCorrenteHomologo" step="0.01" required>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-check me-1"></i>
                Confirmar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Vendas por Artigo -->
    <div class="modal modal-blur fade" id="modal-vendas-artigo" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-centered modal-dialog-scrollable modal-dialog-70vw" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Adicionar Venda por Artigo</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form id="form-vendas-artigo" method="POST">
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label required">Artigo</label>
                  <input type="text" class="form-control" name="Artigo" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Descrição</label>
                  <input type="text" class="form-control" name="Descricao">
                </div>
                <div class="col-md-3">
                  <label class="form-label required">Total de Vendas</label>
                  <input type="number" class="form-control" name="TotalVendas" step="0.01" required>
                </div>
                <div class="col-md-3">
                  <label class="form-label required">Total Vendas Homólogas</label>
                  <input type="number" class="form-control" name="TotalVendasHomologas" step="0.01" required>
                </div>
                <div class="col-md-3">
                  <label class="form-label required">Variação de Vendas</label>
                  <input type="number" class="form-control" name="VariacaoVendas" step="0.01" required>
                </div>
                <div class="col-md-3">
                  <label class="form-label required">Margem</label>
                  <input type="number" class="form-control" name="Margem" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Margem Homóloga</label>
                  <input type="number" class="form-control" name="MargemHomologa" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Variação da Margem</label>
                  <input type="number" class="form-control" name="VariacaoMargem" step="0.01" required>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-check me-1"></i>
                Confirmar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Vendas por Cliente -->
    <div class="modal modal-blur fade" id="modal-vendas-cliente" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-centered modal-dialog-scrollable modal-dialog-70vw" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Adicionar Venda por Cliente</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form id="form-vendas-cliente" method="POST">
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label required">Cliente</label>
                  <input type="text" class="form-control" name="Cliente" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Nome</label>
                  <input type="text" class="form-control" name="Nome">
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Volume Líquido Vendas</label>
                  <input type="number" class="form-control" name="VolumeLiquidoVendas" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Volume Líquido Vendas (Homólogo)</label>
                  <input type="number" class="form-control" name="VolumeLiquidoVendasHomologo" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Variação</label>
                  <input type="number" class="form-control" name="Variacao" step="0.01" required>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-check me-1"></i>
                Confirmar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Vendas por periodo -->
    <div class="modal modal-blur fade" id="modal-vendas-periodo" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-centered modal-dialog-scrollable modal-dialog-70vw" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Adicionar Venda por periodo</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form id="form-vendas-periodo" method="POST">
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-3">
                  <label class="form-label required">Mês</label>
                  <select class="form-select" name="Mes" required>
                    <option value="">Selecione...</option>
                    <option value="janeiro">Janeiro</option>
                    <option value="fevereiro">Fevereiro</option>
                    <option value="março">Março</option>
                    <option value="abril">Abril</option>
                    <option value="maio">Maio</option>
                    <option value="junho">Junho</option>
                    <option value="julho">Julho</option>
                    <option value="agosto">Agosto</option>
                    <option value="setembro">Setembro</option>
                    <option value="outubro">Outubro</option>
                    <option value="novembro">Novembro</option>
                    <option value="dezembro">Dezembro</option>
                  </select>
                </div>
                <div class="col-md-3">
                  <label class="form-label required">Volume Líquido Vendas</label>
                  <input type="number" class="form-control" name="VolumeLiquidoVendas" step="0.01" required>
                </div>
                <div class="col-md-3">
                  <label class="form-label required">Volume Líquido Vendas Corrente</label>
                  <input type="number" class="form-control" name="VolumeLiquidoVendasCorrente" step="0.01" required>
                </div>
                <div class="col-md-3">
                  <label class="form-label required">Variação</label>
                  <input type="number" class="form-control" name="Variacao" step="0.01" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label required">Volume Líquido Vendas (Homólogo)</label>
                  <input type="number" class="form-control" name="VolumeLiquidoVendasHomologo" step="0.01" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label required">Volume Líquido Vendas Corrente (Homólogo)</label>
                  <input type="number" class="form-control" name="VolumeLiquidoVendasCorrenteHomologo" step="0.01" required>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-check me-1"></i>
                Confirmar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAIS DE EDIÇÍO (Padrão Dados Financeiros) -->
    <!-- ========================================== -->

    <!-- Modal Editar Compras por Artigo -->
    <div class="modal modal-blur fade" id="modal-editar-compras-artigo" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <form id="form-editar-compras-artigo">
            <input type="hidden" name="action" value="update">
            <input type="hidden" id="edit-compra-artigo-id" name="id">
            <div class="modal-header">
              <h5 class="modal-title">Editar Compras por Artigo</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label required">Artigo</label>
                  <input type="text" class="form-control" id="edit-compra-artigo-artigo" name="Artigo" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label required">Descrição</label>
                  <input type="text" class="form-control" id="edit-compra-artigo-descricao" name="Descricao" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Total Compras</label>
                  <input type="number" class="form-control" id="edit-compra-artigo-total" name="TotalCompras" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Total Homólogo</label>
                  <input type="number" class="form-control" id="edit-compra-artigo-homologo" name="TotalComprasHomologas" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Variação (%)</label>
                  <input type="number" class="form-control" id="edit-compra-artigo-variacao" name="VariacaoCompras" step="0.01" required>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Editar Compras por Fornecedor -->
    <div class="modal modal-blur fade" id="modal-editar-compras-fornecedor" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <form id="form-editar-compras-fornecedor">
            <input type="hidden" name="action" value="update">
            <input type="hidden" id="edit-compra-fornecedor-id" name="id">
            <div class="modal-header">
              <h5 class="modal-title">Editar Compras por Fornecedor</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label required">Fornecedor</label>
                  <input type="text" class="form-control" id="edit-compra-fornecedor-fornecedor" name="Fornecedor" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label required">Nome</label>
                  <input type="text" class="form-control" id="edit-compra-fornecedor-nome" name="Nome" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Volume Líquido</label>
                  <input type="number" class="form-control" id="edit-compra-fornecedor-volume" name="VolumeLiquidoCompras" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Volume Homólogo</label>
                  <input type="number" class="form-control" id="edit-compra-fornecedor-homologo" name="VolumeLiquidoComprasHomologo" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Variação (%)</label>
                  <input type="number" class="form-control" id="edit-compra-fornecedor-variacao" name="Variacao" step="0.01" required>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Editar Compras por periodo -->
    <div class="modal modal-blur fade" id="modal-editar-compras-periodo" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <form id="form-editar-compras-periodo">
            <input type="hidden" name="action" value="update">
            <input type="hidden" id="edit-compra-periodo-id" name="id">
            <div class="modal-header">
              <h5 class="modal-title">Editar Compras por periodo</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-12">
                  <label class="form-label required">Mês</label>
                  <select class="form-select" id="edit-compra-periodo-mes" name="Mes" required>
                    <option value="">Selecione...</option>
                    <option value="janeiro">Janeiro</option>
                    <option value="fevereiro">Fevereiro</option>
                    <option value="março">Março</option>
                    <option value="abril">Abril</option>
                    <option value="maio">Maio</option>
                    <option value="junho">Junho</option>
                    <option value="julho">Julho</option>
                    <option value="agosto">Agosto</option>
                    <option value="setembro">Setembro</option>
                    <option value="outubro">Outubro</option>
                    <option value="novembro">Novembro</option>
                    <option value="dezembro">Dezembro</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label required">Volume Líquido</label>
                  <input type="number" class="form-control" id="edit-compra-periodo-volume" name="VolumeLiquidoCompras" step="0.01" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label required">Volume Corrente</label>
                  <input type="number" class="form-control" id="edit-compra-periodo-corrente" name="VolumeLiquidoComprasCorrente" step="0.01" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label required">Volume Homólogo</label>
                  <input type="number" class="form-control" id="edit-compra-periodo-homologo" name="VolumeLiquidoComprasHomologo" step="0.01" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label required">Volume Corrente Homólogo</label>
                  <input type="number" class="form-control" id="edit-compra-periodo-corrente-homologo" name="VolumeLiquidoComprasCorrenteHomologo" step="0.01" required>
                </div>
                <div class="col-md-12">
                  <label class="form-label required">Variação (%)</label>
                  <input type="number" class="form-control" id="edit-compra-periodo-variacao" name="Variacao" step="0.01" required>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Editar Vendas por Artigo -->
    <div class="modal modal-blur fade" id="modal-editar-vendas-artigo" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <form id="form-editar-vendas-artigo">
            <input type="hidden" name="action" value="update">
            <input type="hidden" id="edit-venda-artigo-id" name="id">
            <div class="modal-header">
              <h5 class="modal-title">Editar Vendas por Artigo</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label required">Artigo</label>
                  <input type="text" class="form-control" id="edit-venda-artigo-artigo" name="Artigo" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label required">Descrição</label>
                  <input type="text" class="form-control" id="edit-venda-artigo-descricao" name="Descricao" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Total Vendas</label>
                  <input type="number" class="form-control" id="edit-venda-artigo-total" name="TotalVendas" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Total Homólogo</label>
                  <input type="number" class="form-control" id="edit-venda-artigo-homologo" name="TotalVendasHomologas" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Variação Vendas (%)</label>
                  <input type="number" class="form-control" id="edit-venda-artigo-variacao-vendas" name="VariacaoVendas" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Margem</label>
                  <input type="number" class="form-control" id="edit-venda-artigo-margem" name="Margem" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Margem Homóloga</label>
                  <input type="number" class="form-control" id="edit-venda-artigo-margem-homologa" name="MargemHomologa" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Variação Margem (%)</label>
                  <input type="number" class="form-control" id="edit-venda-artigo-variacao-margem" name="VariacaoMargem" step="0.01" required>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Editar Vendas por Cliente -->
    <div class="modal modal-blur fade" id="modal-editar-vendas-cliente" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <form id="form-editar-vendas-cliente">
            <input type="hidden" name="action" value="update">
            <input type="hidden" id="edit-venda-cliente-id" name="id">
            <div class="modal-header">
              <h5 class="modal-title">Editar Vendas por Cliente</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label required">Cliente</label>
                  <input type="text" class="form-control" id="edit-venda-cliente-cliente" name="Cliente" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label required">Nome</label>
                  <input type="text" class="form-control" id="edit-venda-cliente-nome" name="Nome" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Volume Líquido</label>
                  <input type="number" class="form-control" id="edit-venda-cliente-volume" name="VolumeLiquidoVendas" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Volume Homólogo</label>
                  <input type="number" class="form-control" id="edit-venda-cliente-homologo" name="VolumeLiquidoVendasHomologo" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Variação (%)</label>
                  <input type="number" class="form-control" id="edit-venda-cliente-variacao" name="Variacao" step="0.01" required>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Editar Vendas por periodo -->
    <div class="modal modal-blur fade" id="modal-editar-vendas-periodo" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <form id="form-editar-vendas-periodo">
            <input type="hidden" name="action" value="update">
            <input type="hidden" id="edit-venda-periodo-id" name="id">
            <div class="modal-header">
              <h5 class="modal-title">Editar Vendas por periodo</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-12">
                  <label class="form-label required">Mês</label>
                  <select class="form-select" id="edit-venda-periodo-mes" name="Mes" required>
                    <option value="">Selecione...</option>
                    <option value="janeiro">Janeiro</option>
                    <option value="fevereiro">Fevereiro</option>
                    <option value="março">Março</option>
                    <option value="abril">Abril</option>
                    <option value="maio">Maio</option>
                    <option value="junho">Junho</option>
                    <option value="julho">Julho</option>
                    <option value="agosto">Agosto</option>
                    <option value="setembro">Setembro</option>
                    <option value="outubro">Outubro</option>
                    <option value="novembro">Novembro</option>
                    <option value="dezembro">Dezembro</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label required">Volume Líquido</label>
                  <input type="number" class="form-control" id="edit-venda-periodo-volume" name="VolumeLiquidoVendas" step="0.01" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label required">Volume Corrente</label>
                  <input type="number" class="form-control" id="edit-venda-periodo-corrente" name="VolumeLiquidoVendasCorrente" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Variação (%)</label>
                  <input type="number" class="form-control" id="edit-venda-periodo-variacao" name="Variacao" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Volume Homólogo</label>
                  <input type="number" class="form-control" id="edit-venda-periodo-homologo" name="VolumeLiquidoVendasHomologo" step="0.01" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Volume Corrente Homólogo</label>
                  <input type="number" class="form-control" id="edit-venda-periodo-corrente-homologo" name="VolumeLiquidoVendasCorrenteHomologo" step="0.01" required>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script src="assets/vendor/tabler-core/tabler.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/sweetalert2/sweetalert2.all.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/jquery/jquery-3.7.1.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/ag-grid/ag-grid-community-34.2.0.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/js/shared/debug.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/js/shared/empresa-selector.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/js/comercial/gestao-dados.js?v=<?= ASSETS_VERSION ?>"></script>
  </body>
</html>
