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
    <title>Gestão de Dados Financeiros - StartBoost</title>
    <base href="/StartBoostV2/public/">

    <link rel="stylesheet" href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>">
    <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>">
    <link rel="stylesheet" href="assets/vendor/sweetalert2/sweetalert2.css?v=<?= ASSETS_VERSION ?>">

    <!-- AG Grid Unified Styles (inclui CDN base + customizações) -->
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

          <!-- Seletor de Empresa no lado esquerdo (apenas contabilista) -->
          <div class="navbar-nav flex-row d-none d-md-flex">
            <?php include __DIR__ . '/../components/empresa-selector.php'; ?>
          </div>

          <!-- Utilizador no lado direito -->
          <div class="navbar-nav flex-row order-md-last ms-auto">
            <div class="nav-item dropdown">
              <a href="#" class="nav-link d-flex align-items-center lh-1 text-reset p-0 nav-link-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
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
                <a href="#" class="dropdown-item">
                  <i class="ti ti-key me-2"></i>
                  Alterar Password
                </a>
                <div class="dropdown-divider"></div>
                <a href="/StartBoostV2/app/controllers/ContabilistaController.php?op=3" class="dropdown-item">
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
                <a class="nav-link active" href="/StartBoostV2/app/views/dados/gestao-dados-financeiro.php">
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

      <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
          <div class="container-xl">
            <div class="row align-items-center">
              <div class="col">
                <h2 class="page-title mb-1">Gestão de Dados Financeiros</h2>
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
                <a class="nav-link active" data-bs-toggle="tab" href="#balancete-tab" role="tab">
                  <i class="ti ti-file me-1"></i>
                  Balancete
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#balanco-tab" role="tab">
                  <i class="ti ti-table me-1"></i>
                  Balanço
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#dr-tab" role="tab">
                  <i class="ti ti-currency-dollar me-1"></i>
                  Demonstração Resultados
                </a>
              </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content">
              <!-- Balancete Tab -->
              <div class="tab-pane fade show active" id="balancete-tab" role="tabpanel">
                <div class="row">
                  <!-- Data Grid -->
                  <div class="col-12">
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Dados Existentes</h3>
                        <div class="card-actions d-flex align-items-center">
                          <!-- Filtro por ano -->
                          <select id="filtro-ano-balancete" class="form-select form-select-sm me-2 filter-year-select" onchange="filtrarBalancetePorAno()">
                            <option value="">Selecionar ano...</option>
                          </select>

                          <!-- Campo de pesquisa -->
                          <input type="text" id="search-balancete" class="form-control form-control-sm me-2 search-table-input" placeholder="Pesquisar..." oninput="pesquisarBalancete(this.value)">

                          <!-- Boto eliminar -->
                          <button class="btn btn-danger btn-sm btn-fixed-height" onclick="eliminarBalanceteAtual()">
                            <i class="ti ti-trash me-1"></i>
                            Eliminar
                          </button>
                        </div>
                      </div>
                      <div class="card-body p-0">
                        <div id="grid-balancete" class="ag-theme-quartz ag-grid-container overflow-hidden gestao-dados"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Balanço Tab -->
              <div class="tab-pane fade" id="balanco-tab" role="tabpanel">
                <div class="row">
                  <!-- Data Grid -->
                  <div class="col-12">
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Dados Existentes</h3>
                        <div class="card-actions d-flex align-items-center">
                          <!-- Filtro por Ano (na ponta esquerda) -->
                          <select id="filtro-ano-balanco" class="form-select form-select-sm me-2 filter-year-select" onchange="filtrarBalancoPorAno()">
                            <option value="">Selecionar ano...</option>
                          </select>

                          <!-- Campo de pesquisa -->
                          <input type="text" id="search-balanco" class="form-control form-control-sm me-2 search-table-input" placeholder="Pesquisar..." oninput="pesquisarBalanco(this.value)">

                          <button class="btn btn-primary btn-sm me-2 btn-fixed-height" data-bs-toggle="modal" data-bs-target="#modal-balanco" onclick="resetarModalBalanco()">
                            <i class="ti ti-plus me-1"></i>
                            Adicionar Balanço
                          </button>
                          <button class="btn btn-info btn-sm me-2 btn-fixed-height" onclick="abrirModalEditarBalanco()">
                            <i class="ti ti-edit me-1"></i>
                            Editar Balanço
                          </button>

                          <!-- Boto Eliminar (na ponta direita) -->
                          <button class="btn btn-danger btn-sm btn-fixed-height" onclick="eliminarBalancoAtual()">
                            <i class="ti ti-trash me-1"></i>
                            Eliminar
                          </button>
                        </div>
                      </div>
                      <div class="card-body p-0">
                        <div id="grid-balanco" class="ag-theme-quartz ag-grid-container overflow-hidden gestao-dados"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- DR Tab -->
              <div class="tab-pane fade" id="dr-tab" role="tabpanel">
                <div class="row">
                  <!-- Data Grid -->
                  <div class="col-12">
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Dados Existentes</h3>
                        <div class="card-actions d-flex align-items-center">
                          <!-- Filtro por Ano (na ponta esquerda) -->
                          <select id="filtro-ano-dr" class="form-select form-select-sm me-2 filter-year-select" onchange="filtrarDRPorAno()">
                            <option value="">Selecionar ano...</option>
                          </select>

                          <!-- Campo de Pesquisa -->
                          <input type="text" id="search-dr" class="form-control form-control-sm me-2 search-table-input" placeholder="Pesquisar..." oninput="pesquisarDR(this.value)">

                          <button class="btn btn-primary btn-sm me-2 btn-fixed-height" data-bs-toggle="modal" data-bs-target="#modal-dr">
                            <i class="ti ti-plus me-1"></i>
                            Adicionar DR
                          </button>
                          <button class="btn btn-info btn-sm me-2 btn-fixed-height" onclick="abrirModalEditarDR()">
                            <i class="ti ti-edit me-1"></i>
                            Editar DR
                          </button>

                          <!-- Boto Eliminar (na ponta direita) -->
                          <button class="btn btn-danger btn-sm btn-fixed-height" onclick="eliminarDRAtual()">
                            <i class="ti ti-trash me-1"></i>
                            Eliminar
                          </button>
                        </div>
                      </div>
                      <div class="card-body p-0">
                        <div id="grid-dr" class="ag-theme-quartz ag-grid-container overflow-hidden gestao-dados"></div>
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

    <!-- Modal Adicionar Balanço -->
    <div class="modal modal-blur fade" id="modal-balanco" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-centered modal-dialog-scrollable modal-dialog-70vw" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Adicionar Balanço</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form id="form-balanco" method="POST">
            <div class="modal-body">
              <!-- Metadados -->
              <div class="row mb-3">
                <div class="col-md-4">
                  <label class="form-label required">Exercício Atual</label>
                  <input type="text" class="form-control" name="exercicio_atual" placeholder="Ex: 2024" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Exercício Anterior</label>
                  <input type="text" class="form-control" name="exercicio_anterior" placeholder="Ex: 2023" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Ficheiro PDF</label>
                  <input type="file" class="form-control" name="ficheiro_pdf" accept=".pdf">
                </div>
              </div>

              <hr class="my-3">

              <!-- ATIVO NÍO CORRENTE -->
              <h5 class="mb-3">Ativo Não Corrente</h5>
              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label class="form-label">Ativos Fixos Tangíveis</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_nao_corrente_aft_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_nao_corrente_aft_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Ativos Intangíveis</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_nao_corrente_ai_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_nao_corrente_ai_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
              </div>

              <!-- ATIVO CORRENTE -->
              <h5 class="mb-3">Ativo Corrente</h5>
              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label class="form-label">Clientes</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_clientes_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_clientes_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Estado e Outros Entes Públicos</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_estado_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_estado_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Diferimentos</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_diferimentos_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_diferimentos_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Caixa e Depósitos Bancários</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_caixa_depositos_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_caixa_depositos_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
              </div>

              <!-- CAPITAL PRÓPRIO E PASSIVO -->
              <div class="row">
                <div class="col-md-6">
                  <h5 class="mb-3">Capital Próprio</h5>
                  <div class="row g-3 mb-3">
                    <div class="col-md-12">
                      <label class="form-label">Capital Realizado</label>
                      <div class="row g-2">
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="capital_proprio_capital_realizado_atual" placeholder="Atual">
                        </div>
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="capital_proprio_capital_realizado_anterior" placeholder="Anterior">
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <label class="form-label">Resultado Líquido do período</label>
                      <div class="row g-2">
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="capital_proprio_resultado_liquido_período_atual" placeholder="Atual">
                        </div>
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="capital_proprio_resultado_liquido_período_anterior" placeholder="Anterior">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <h5 class="mb-3">Passivo</h5>
                  <div class="row g-3 mb-3">
                    <div class="col-md-12">
                      <label class="form-label">Financiamentos Obtidos (Não Corrente)</label>
                      <div class="row g-2">
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="passivo_nao_corrente_financiamentos_obtidos_atual" placeholder="Atual">
                        </div>
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="passivo_nao_corrente_financiamentos_obtidos_anterior" placeholder="Anterior">
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <label class="form-label">Fornecedores (Corrente)</label>
                      <div class="row g-2">
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="passivo_corrente_fornecedores_atual" placeholder="Atual">
                        </div>
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="passivo_corrente_fornecedores_anterior" placeholder="Anterior">
                        </div>
                      </div>
                    </div>
                  </div>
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

    <!-- Modal Editar Balanço -->
    <div class="modal modal-blur fade" id="modal-editar-balanco" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-centered modal-dialog-scrollable modal-dialog-70vw" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Editar Balanço</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form id="form-editar-balanco" method="POST">
            <input type="hidden" name="id" id="edit-balanco-id">
            <input type="hidden" name="exercicio_atual" id="edit-exercicio-atual">
            <input type="hidden" name="exercicio_anterior" id="edit-exercicio-anterior">
            <div class="modal-body">
              <!-- Seletor de período para Edição -->
              <div class="row mb-3">
                <div class="col-md-12">
                  <label class="form-label required">Período para editar</label>
                  <select class="form-select" id="select-periodo-balanco-editar" onchange="carregarBalancoPorPeriodo()" required>
                    <option value="">Selecione um período...</option>
                  </select>
                </div>
              </div>

              <hr class="my-3">

              <!-- ATIVO NÍO CORRENTE -->
              <h5 class="mb-3">Ativo Não Corrente</h5>
              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label class="form-label">Ativos Fixos Tangíveis</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_nao_corrente_aft_atual" id="edit-aft-atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_nao_corrente_aft_anterior" id="edit-aft-anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Ativos Intangíveis</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_nao_corrente_ai_atual" id="edit-ai-atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_nao_corrente_ai_anterior" id="edit-ai-anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
              </div>

              <!-- ATIVO CORRENTE -->
              <h5 class="mb-3">Ativo Corrente</h5>
              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label class="form-label">Clientes</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_clientes_atual" id="edit-clientes-atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_clientes_anterior" id="edit-clientes-anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Estado e Outros Entes Públicos</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_estado_atual" id="edit-estado-atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_estado_anterior" id="edit-estado-anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Diferimentos</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_diferimentos_atual" id="edit-diferimentos-atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_diferimentos_anterior" id="edit-diferimentos-anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Caixa e Depósitos Bancários</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_caixa_depositos_atual" id="edit-caixa-atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="ativo_corrente_caixa_depositos_anterior" id="edit-caixa-anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
              </div>

              <!-- CAPITAL PRÓPRIO E PASSIVO -->
              <div class="row">
                <div class="col-md-6">
                  <h5 class="mb-3">Capital Próprio</h5>
                  <div class="row g-3 mb-3">
                    <div class="col-md-12">
                      <label class="form-label">Capital Realizado</label>
                      <div class="row g-2">
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="capital_proprio_capital_realizado_atual" id="edit-capital-atual" placeholder="Atual">
                        </div>
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="capital_proprio_capital_realizado_anterior" id="edit-capital-anterior" placeholder="Anterior">
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <label class="form-label">Resultado Líquido do período</label>
                      <div class="row g-2">
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="capital_proprio_resultado_liquido_período_atual" id="edit-resultado-atual" placeholder="Atual">
                        </div>
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="capital_proprio_resultado_liquido_período_anterior" id="edit-resultado-anterior" placeholder="Anterior">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <h5 class="mb-3">Passivo</h5>
                  <div class="row g-3 mb-3">
                    <div class="col-md-12">
                      <label class="form-label">Financiamentos Obtidos (Não Corrente)</label>
                      <div class="row g-2">
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="passivo_nao_corrente_financiamentos_obtidos_atual" id="edit-financ-nc-atual" placeholder="Atual">
                        </div>
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="passivo_nao_corrente_financiamentos_obtidos_anterior" id="edit-financ-nc-anterior" placeholder="Anterior">
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <label class="form-label">Fornecedores (Corrente)</label>
                      <div class="row g-2">
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="passivo_corrente_fornecedores_atual" id="edit-fornecedores-atual" placeholder="Atual">
                        </div>
                        <div class="col-6">
                          <input type="number" step="0.01" class="form-control form-control-sm" name="passivo_corrente_fornecedores_anterior" id="edit-fornecedores-anterior" placeholder="Anterior">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-check me-1"></i>
                Guardar Alterações
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Adicionar DR -->
    <!-- MODAL ADICIONAR DR -->
    <div class="modal modal-blur fade" id="modal-dr" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-scrollable modal-dialog-80vw" role="document">
        <div class="modal-content modal-content-90vh">
          <div class="modal-header">
            <h5 class="modal-title">Adicionar Demonstrao de Resultados</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form id="form-dr" method="POST">
            <div class="modal-body modal-body-scroll">

              <!-- Metadados -->
              <div class="row mb-3">
                <div class="col-md-4">
                  <label class="form-label required">Exercício Atual</label>
                  <input type="text" class="form-control" name="exercicio_atual" placeholder="Ex: 2024" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">Exercício Anterior</label>
                  <input type="text" class="form-control" name="exercicio_anterior" placeholder="Ex: 2023" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Ficheiro PDF</label>
                  <input type="file" class="form-control" name="ficheiro_pdf" accept=".pdf">
                </div>
              </div>

              <hr class="my-3">

              <!-- DEMONSTRAÇÍO DE RESULTADOS - ORDEM EXATA DO PDF PRIMAVERA -->

              <!-- 1. RENDIMENTOS E GASTOS -->
              <h5 class="mb-3 text-primary">Rendimentos e Gastos</h5>
              <div class="row g-3 mb-3">
                <!-- Linha 1 -->
                <div class="col-md-6">
                  <label class="form-label">Vendas e serviços prestados</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="vendas_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="vendas_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Linha 2 -->
                <div class="col-md-6">
                  <label class="form-label">Subsídios à exploração</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="subsidios_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="subsidios_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Linha 5 - Outros rendimentos e ganhos -->
                <div class="col-md-6">
                  <label class="form-label">Outros rendimentos e ganhos</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="outros_rendimentos_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="outros_rendimentos_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Linha 6 - CMVMC -->
                <div class="col-md-6">
                  <label class="form-label">Custo das mercadorias vendidas e das matérias consumidas</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="cmvmc_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="cmvmc_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Linha 7 - FSE -->
                <div class="col-md-6">
                  <label class="form-label">Fornecimentos e serviços externos</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="fse_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="fse_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Linha 8 - Gastos com pessoal -->
                <div class="col-md-6">
                  <label class="form-label">Gastos com o pessoal</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="gastos_pessoal_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="gastos_pessoal_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Linha 12 - Outros gastos e perdas -->
                <div class="col-md-6">
                  <label class="form-label">Outros gastos e perdas</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="outros_gastos_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="outros_gastos_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
              </div>

              <!-- 2. RESULTADOS INTERMÉDIOS -->
              <h5 class="mb-3 text-success">Resultado antes de depreciações, gastos de financiamento e impostos</h5>
              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label class="form-label fw-bold">Resultado antes de depreciações, gastos de financiamento e impostos</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm bg-light" name="ebitda_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm bg-light" name="ebitda_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
              </div>

              <!-- 3. DEPRECIAÇÕES E AMORTIZAÇÕES -->
              <h5 class="mb-3 text-primary">Gastos/reversões de depreciação e de amortização</h5>
              <div class="row g-3 mb-3">
                <!-- Linha 14 - Gastos/reversões de depreciação e de amortização -->
                <div class="col-md-6">
                  <label class="form-label">Gastos/reversões de depreciação e de amortização</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="depreciacao_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="depreciacao_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Linha 15 - Imparidade -->
                <div class="col-md-6">
                  <label class="form-label">Imparidade de investimentos depreciáveis/amortizáveis (perdas/reversões)</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="imparidade_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="imparidade_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Linha 10 - Provisões -->
                <div class="col-md-6">
                  <label class="form-label">Provisões (aumentos/reduções)</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="provisoes_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="provisoes_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Linha 11 - Justo Valor -->
                <div class="col-md-6">
                  <label class="form-label">Aumentos/reduções de justo valor</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="justo_valor_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="justo_valor_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
              </div>

              <!-- 4. RESULTADOS FINANCEIROS -->
              <h5 class="mb-3 text-primary">Juros e rendimentos similares obtidos / Juros e gastos similares suportados</h5>
              <div class="row g-3 mb-3">
                <!-- Linha 17 - Juros e rendimentos similares obtidos -->
                <div class="col-md-6">
                  <label class="form-label">Juros e rendimentos similares obtidos</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="juros_rendimentos_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="juros_rendimentos_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Linha 18 - Juros e gastos similares suportados -->
                <div class="col-md-6">
                  <label class="form-label">Juros e gastos similares suportados</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="juros_gastos_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="juros_gastos_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
              </div>

              <!-- 5. IMPOSTOS E RESULTADO FINAL -->
              <h5 class="mb-3 text-primary">Imposto sobre o rendimento do período</h5>
              <div class="row g-3 mb-3">
                <!-- Linha 20 - Imposto sobre o rendimento -->
                <div class="col-md-6">
                  <label class="form-label">Imposto sobre o rendimento do período</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="imposto_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="imposto_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Linha 21 - RESULTADO LÍQUIDO DO período -->
                <div class="col-md-6">
                  <label class="form-label fw-bold text-success">Resultado líquido do período</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm bg-light fw-bold" name="resultado_liquido_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm bg-light fw-bold" name="resultado_liquido_anterior" placeholder="Anterior">
                    </div>
                  </div>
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

    <!-- MODAL EDITAR DR -->
    <div class="modal modal-blur fade" id="modal-editar-dr" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-scrollable modal-dialog-80vw" role="document">
        <div class="modal-content modal-content-90vh">
          <div class="modal-header">
            <h5 class="modal-title">Editar Demonstrao de Resultados</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form id="form-editar-dr" method="POST">
            <div class="modal-body modal-body-scroll">

              <!-- dropdown para selecionar período -->
              <div class="row mb-3">
                <div class="col-md-12">
                  <label class="form-label required">Selecionar Período</label>
                  <select class="form-select" id="select-dr-periodo" onchange="carregarDRPorPeriodo()" required>
                    <option value="">-- Selecione um período --</option>
                  </select>
                  <small class="text-muted">Selecione o período da DR que deseja editar.</small>
                </div>
              </div>

              <hr class="my-3">

              <!-- CAMPOS FINANCEIROS COMPLETOS (IGUAL AO MODAL ADICIONAR) -->

              <!-- 1. RENDIMENTOS E GASTOS -->
              <h5 class="mb-3 text-primary">Rendimentos e Gastos</h5>
              <div class="row g-3 mb-3">
                <!-- Vendas -->
                <div class="col-md-6">
                  <label class="form-label">Vendas e serviços prestados</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="vendas_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="vendas_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Subsídios -->
                <div class="col-md-6">
                  <label class="form-label">Subsídios à exploração</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="subsidios_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="subsidios_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Outros rendimentos -->
                <div class="col-md-6">
                  <label class="form-label">Outros rendimentos e ganhos</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="outros_rendimentos_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="outros_rendimentos_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- CMVMC -->
                <div class="col-md-6">
                  <label class="form-label">Custo das mercadorias vendidas e das matérias consumidas</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="cmvmc_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="cmvmc_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- FSE -->
                <div class="col-md-6">
                  <label class="form-label">Fornecimentos e serviços externos</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="fse_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="fse_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Gastos com pessoal -->
                <div class="col-md-6">
                  <label class="form-label">Gastos com o pessoal</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="gastos_pessoal_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="gastos_pessoal_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Outros gastos -->
                <div class="col-md-6">
                  <label class="form-label">Outros gastos e perdas</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="outros_gastos_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="outros_gastos_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
              </div>

              <!-- 2. RESULTADOS INTERMÉDIOS -->
              <h5 class="mb-3 text-success">Resultado antes de depreciações, gastos de financiamento e impostos</h5>
              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label class="form-label fw-bold">Resultado antes de depreciações, gastos de financiamento e impostos</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm bg-light" name="ebitda_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm bg-light" name="ebitda_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
              </div>

              <!-- 3. DEPRECIAÇÕES E AMORTIZAÇÕES -->
              <h5 class="mb-3 text-primary">Gastos/reversões de depreciação e de amortização</h5>
              <div class="row g-3 mb-3">
                <!-- Depreciação -->
                <div class="col-md-6">
                  <label class="form-label">Gastos/reversões de depreciação e de amortização</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="depreciacao_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="depreciacao_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Imparidade -->
                <div class="col-md-6">
                  <label class="form-label">Imparidade de investimentos depreciáveis/amortizáveis (perdas/reversões)</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="imparidade_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="imparidade_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Provisões -->
                <div class="col-md-6">
                  <label class="form-label">Provisões (aumentos/reduções)</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="provisoes_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="provisoes_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Justo Valor -->
                <div class="col-md-6">
                  <label class="form-label">Aumentos/reduções de justo valor</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="justo_valor_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="justo_valor_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
              </div>

              <!-- 4. RESULTADOS FINANCEIROS -->
              <h5 class="mb-3 text-primary">Juros e rendimentos similares obtidos / Juros e gastos similares suportados</h5>
              <div class="row g-3 mb-3">
                <!-- Juros rendimentos -->
                <div class="col-md-6">
                  <label class="form-label">Juros e rendimentos similares obtidos</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="juros_rendimentos_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="juros_rendimentos_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Juros gastos -->
                <div class="col-md-6">
                  <label class="form-label">Juros e gastos similares suportados</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="juros_gastos_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="juros_gastos_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
              </div>

              <!-- 5. IMPOSTOS E RESULTADO FINAL -->
              <h5 class="mb-3 text-primary">Imposto sobre o rendimento do período</h5>
              <div class="row g-3 mb-3">
                <!-- Imposto -->
                <div class="col-md-6">
                  <label class="form-label">Imposto sobre o rendimento do período</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="imposto_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm" name="imposto_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>

                <!-- Resultado líquido -->
                <div class="col-md-6">
                  <label class="form-label fw-bold text-success">Resultado líquido do período</label>
                  <div class="row g-2">
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm bg-light fw-bold" name="resultado_liquido_atual" placeholder="Atual">
                    </div>
                    <div class="col-6">
                      <input type="number" step="0.01" class="form-control form-control-sm bg-light fw-bold" name="resultado_liquido_anterior" placeholder="Anterior">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-check me-1"></i>
                Guardar Alterações
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/vendor/tabler-core/tabler.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/sweetalert2/sweetalert2.all.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/vendor/ag-grid/ag-grid-community-34.2.0.min.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/js/shared/debug.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/js/shared/empresa-selector.js?v=<?= ASSETS_VERSION ?>"></script>

    <!-- gestão de Dados Financeiros - Modular -->
    <script src="assets/js/financeiro/gestao-dados-common.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/js/financeiro/gestao-dados-balancete.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/js/financeiro/gestao-dados-balanco.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/js/financeiro/gestao-dados-dr.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="assets/js/financeiro/gestao-dados-forms.js?v=<?= ASSETS_VERSION ?>"></script>
  </body>
</html>
