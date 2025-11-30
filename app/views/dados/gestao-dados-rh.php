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

    <title>Gestão de Dados RH</title>

    <base href="/StartBoostV2/public/">

    <link rel="stylesheet" href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>">

    <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>">

    <!-- AG Grid Unified Styles (inclui CDN base + customizações) -->

    <link rel="stylesheet" href="assets/css/shared/ag-grid-unified.css?v=<?= ASSETS_VERSION ?>">

    <!-- Dashboard Shared CSS -->

    <link rel="stylesheet" href="assets/css/shared/dashboard-shared.css?v=<?= ASSETS_VERSION ?>">

    <link rel="stylesheet" href="assets/vendor/sweetalert2/sweetalert2.css?v=<?= ASSETS_VERSION ?>">

    <!-- Gestão de Dados CSS -->

    <link rel="stylesheet" href="assets/css/shared/gestao-dados.css?v=<?= ASSETS_VERSION ?>">

  </head>

  <body>

    <div class="page">

      <!-- Navbar Horizontal -->

      <header class="navbar navbar-expand-md sticky-top d-print-none bg-body">

        <div class="container-xl">

          <!-- Seletor de Empresa no lado esquerdo (apenas contabilista) -->

          <div class="navbar-nav flex-row d-none d-md-flex">

            <?php include __DIR__ . '/../components/empresa-selector.php'; ?>

          </div>

          <!-- Utilizador no lado direito -->

          <div class="navbar-nav flex-row order-md-last ms-auto">

            <div class="nav-item dropdown">

              <a href="#" class="nav-link d-flex align-items-center lh-1 text-reset p-0 nav-link-dropdown" data-bs-toggle="dropdown" aria-label="Abrir menu de utilizador" aria-expanded="false">

                <span class="avatar avatar-sm avatar-header-dashboard">

                  <?php echo strtoupper(substr($nome_utilizador ?? 'U', 0, 1)); ?>

                </span>

                <div class="d-none d-xl-block ps-2">

                  <div><?php echo htmlspecialchars($nome_utilizador ?? 'Utilizador'); ?></div>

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

                <span class="avatar avatar-sm" style="background-image: url('<?php echo $foto ?? 'assets/img/default-avatar.jpg'; ?>')"></span>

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

                <a class="nav-link active" href="/StartBoostV2/app/views/dados/gestao-dados-rh.php">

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

                <h2 class="page-title mb-1">Gestão de Dados RH</h2>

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

                <a class="nav-link active" data-bs-toggle="tab" href="#colaboradores-tab" role="tab">

                  <i class="ti ti-users me-1"></i>

                  Colaboradores

                </a>

              </li>

              <li class="nav-item" role="presentation">

                <a class="nav-link" data-bs-toggle="tab" href="#vencimentos-tab" role="tab">

                  <i class="ti ti-currency-dollar me-1"></i>

                  Mapa de Vencimentos

                </a>

              </li>

              <li class="nav-item" role="presentation">

                <a class="nav-link" data-bs-toggle="tab" href="#processamento-tab" role="tab">

                  <i class="ti ti-table me-1"></i>

                  Processamento

                </a>

              </li>

            </ul>

            <!-- Tab Content -->

            <div class="tab-content">

              <!-- Colaboradores Tab -->

              <div class="tab-pane fade show active" id="colaboradores-tab" role="tabpanel">

                <div class="row">

                  <div class="col-12">

                    <div class="card">

                      <div class="card-header">

                        <h3 class="card-title">Dados Existentes</h3>

                        <div class="card-actions d-flex align-items-center">

                          <!-- Campo de Pesquisa -->

                          <input type="text" id="search-colaboradores" class="form-control form-control-sm me-2 search-table-input" placeholder="Pesquisar..." oninput="pesquisarColaboradores(this.value)">

                          <!-- Botão Eliminar Selecionados (oculto inicialmente) -->

                          <button id="btn-delete-selected-colaboradores" class="btn btn-danger btn-sm btn-fixed-height me-2" style="display: none;" onclick="deleteSelectedColaboradores()">

                            <i class="ti ti-trash me-1"></i>

                            Eliminar (<span id="count-selected-colaboradores">0</span>)

                          </button>

                          <button class="btn btn-primary btn-sm btn-fixed-height" data-bs-toggle="modal" data-bs-target="#modal-colaborador">

                            <i class="ti ti-plus me-1"></i>

                            Adicionar Colaborador

                          </button>

                        </div>

                      </div>

                      <div class="card-body p-0">

                        <div id="grid-colaboradores" class="ag-theme-quartz ag-grid-container gestao-dados"></div>

                      </div>

                    </div>

                  </div>

                </div>

              </div>

              <!-- Vencimentos Tab -->

              <div class="tab-pane fade" id="vencimentos-tab" role="tabpanel">

                <div class="row">

                  <div class="col-12">

                    <div class="card">

                      <div class="card-header">

                        <h3 class="card-title">Dados Existentes</h3>

                        <div class="card-actions d-flex align-items-center">

                          <!-- Campo de Pesquisa -->

                          <input type="text" id="search-vencimentos" class="form-control form-control-sm me-2 search-table-input" placeholder="Pesquisar..." oninput="pesquisarVencimentos(this.value)">

                          <!-- Botão Eliminar Selecionados (oculto inicialmente) -->

                          <button id="btn-delete-selected-vencimentos" class="btn btn-danger btn-sm btn-fixed-height me-2" style="display: none;" onclick="deleteSelectedVencimentos()">

                            <i class="ti ti-trash me-1"></i>

                            Eliminar (<span id="count-selected-vencimentos">0</span>)

                          </button>

                          <button class="btn btn-primary btn-sm btn-fixed-height" data-bs-toggle="modal" data-bs-target="#modal-vencimento">

                            <i class="ti ti-plus me-1"></i>

                            Adicionar Vencimento

                          </button>

                        </div>

                      </div>

                      <div class="card-body p-0">

                        <div id="grid-vencimentos" class="ag-theme-quartz ag-grid-container gestao-dados"></div>

                      </div>

                    </div>

                  </div>

                </div>

              </div>

              <!-- Processamento Tab -->

              <div class="tab-pane fade" id="processamento-tab" role="tabpanel">

                <div class="row">

                  <div class="col-12">

                    <div class="card">

                      <div class="card-header">

                        <h3 class="card-title">Dados Existentes</h3>

                        <div class="card-actions d-flex align-items-center">

                          <!-- Campo de Pesquisa -->

                          <input type="text" id="search-processamentos" class="form-control form-control-sm me-2 search-table-input" placeholder="Pesquisar..." oninput="pesquisarProcessamentos(this.value)">

                          <!-- Botão Eliminar Selecionados (oculto inicialmente) -->

                          <button id="btn-delete-selected-processamentos" class="btn btn-danger btn-sm btn-fixed-height me-2" style="display: none;" onclick="deleteSelectedProcessamentos()">

                            <i class="ti ti-trash me-1"></i>

                            Eliminar (<span id="count-selected-processamentos">0</span>)

                          </button>

                          <button class="btn btn-primary btn-sm btn-fixed-height" data-bs-toggle="modal" data-bs-target="#modal-processamento">

                            <i class="ti ti-plus me-1"></i>

                            Adicionar Processamento

                          </button>

                        </div>

                      </div>

                      <div class="card-body p-0">

                        <div id="grid-processamentos" class="ag-theme-quartz ag-grid-container gestao-dados"></div>

                      </div>

                    </div>

                  </div>

                </div>

              </div>

            </div>

            <!-- Modal Colaborador -->

            <div class="modal modal-blur fade" id="modal-colaborador" tabindex="-1" role="dialog" aria-hidden="true">

              <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-centered modal-dialog-70vw" role="document">

                <div class="modal-content">

                  <div class="modal-header">

                    <h5 class="modal-title">Adicionar Colaborador</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                  </div>

                  <form id="form-colaborador" onsubmit="submitColaborador(event)">

                    <div class="modal-body">

                      <div class="row g-3">

                        <div class="col-md-3">

                          <label class="form-label required">Contrato</label>

                          <input type="text" class="form-control form-control-sm" name="contrato" required>

                        </div>

                        <div class="col-md-6">

                          <label class="form-label required">Colaborador</label>

                          <input type="text" class="form-control form-control-sm" name="colaborador" required>

                        </div>

                        <div class="col-md-3">

                          <label class="form-label required">Tipo Contrato</label>

                          <select class="form-select form-select-sm" name="tipo_contrato" required>

                            <option value="">Selecione...</option>

                            <option value="Efetivo">Efetivo</option>

                            <option value="Prazo">Prazo</option>

                            <option value="Estágio">Estágio</option>

                            <option value="Trabalho">Trabalho</option>

                            <option value="Serviáo">Serviáo</option>

                          </select>

                        </div>

                        <div class="col-md-4">

                          <label class="form-label required">Data Admissáo</label>

                          <input type="date" class="form-control form-control-sm" name="data_admissao" required>

                        </div>

                        <div class="col-md-4">

                          <label class="form-label">Data Final Prevista</label>

                          <input type="date" class="form-control form-control-sm" name="data_final_prevista">

                        </div>

                        <div class="col-md-4">

                          <label class="form-label required">Estado</label>

                          <select class="form-select form-select-sm" name="estado" required>

                            <option value="Ativo">Ativo</option>

                            <option value="Inativo">Inativo</option>

                          </select>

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

            <!-- Modal Vencimento -->

            <div class="modal modal-blur fade" id="modal-vencimento" tabindex="-1" role="dialog" aria-hidden="true">

              <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-centered modal-dialog-70vw" role="document">

                <div class="modal-content">

                  <div class="modal-header">

                    <h5 class="modal-title">Adicionar Vencimento</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                  </div>

                  <form id="form-vencimento" onsubmit="submitVencimento(event)">

                    <div class="modal-body">

                      <div class="row g-3">

                        <div class="col-md-4">

                          <label class="form-label required">Peráodo</label>

                          <input type="month" class="form-control form-control-sm" name="periodo" required>

                        </div>

                        <div class="col-md-4">

                          <label class="form-label required">Contrato</label>

                          <input type="text" class="form-control form-control-sm" name="contrato" list="contratos-vencimentos-list" required placeholder="Ex: C00001-05">

                          <datalist id="contratos-vencimentos-list">

                            <!-- Será preenchido via JavaScript -->

                          </datalist>

                        </div>

                        <div class="col-md-4">

                          <label class="form-label">Colaborador</label>

                          <input type="text" class="form-control form-control-sm" name="colaborador" readonly>

                        </div>

                        <div class="col-12"><hr class="my-2"><h6 class="text-muted">Remuneraááes</h6></div>

                        <div class="col-md-3">

                          <label class="form-label required">Retribuiááo Base</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="retribuicao_base" required>

                        </div>

                        <div class="col-md-3">

                          <label class="form-label">Subsádio Alimentaááo</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="subsidio_alimentacao" value="0">

                        </div>

                        <div class="col-md-3">

                          <label class="form-label">Subsádio Fárias</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="subsidio_ferias" value="0">

                        </div>

                        <div class="col-md-3">

                          <label class="form-label">Subsádio Natal</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="subsidio_natal" value="0">

                        </div>

                        <div class="col-md-4">

                          <label class="form-label">Trabalho Suplementar</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="trabalho_suplementar" value="0">

                        </div>

                        <div class="col-md-4">

                          <label class="form-label">Outras Remuneraááes</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="outras_remuneracoes" value="0">

                        </div>

                        <div class="col-md-4">

                          <label class="form-label">Total Remuneraááes</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="total_remuneracoes" readonly>

                        </div>

                        <div class="col-12"><hr class="my-2"><h6 class="text-muted">Deduááes</h6></div>

                        <div class="col-md-3">

                          <label class="form-label">Imposto</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="imposto" value="0">

                        </div>

                        <div class="col-md-3">

                          <label class="form-label">Contribuiááo</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="contribuicao" value="0">

                        </div>

                        <div class="col-md-3">

                          <label class="form-label">Quotizaááo</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="quotizacao" value="0">

                        </div>

                        <div class="col-md-3">

                          <label class="form-label">Seguro</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="seguro" value="0">

                        </div>

                        <div class="col-md-3">

                          <label class="form-label">IVA Colaborador</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="iva_colaborador" value="0">

                        </div>

                        <div class="col-md-3">

                          <label class="form-label">Outras Deduááes</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="outras_deducoes" value="0">

                        </div>

                        <div class="col-md-3">

                          <label class="form-label">Total Deduááes</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="total_deducoes" readonly>

                        </div>

                        <div class="col-md-12">

                          <label class="form-label required">Valor Láquido</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="valor_liquido" required readonly>

                        </div>

                        <div class="col-12"><hr class="my-2"><h6 class="text-muted">Encargos da Empresa</h6></div>

                        <div class="col-md-4">

                          <label class="form-label">Encargos Contribuiááes</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="encargos_contribuicoes" value="0">

                        </div>

                        <div class="col-md-4">

                          <label class="form-label">Encargos Seguros</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="encargos_seguros" value="0">

                        </div>

                        <div class="col-md-4">

                          <label class="form-label">Outros Encargos</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="outros_encargos" value="0">

                        </div>

                        <div class="col-md-6">

                          <label class="form-label required">Total Encargos</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="total_encargos" required readonly>

                        </div>

                        <div class="col-md-6">

                          <label class="form-label required">Custo Total</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="custo_total" required readonly>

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

            <!-- Modal Processamento -->

            <div class="modal modal-blur fade" id="modal-processamento" tabindex="-1" role="dialog" aria-hidden="true">

              <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-centered modal-dialog-70vw" role="document">

                <div class="modal-content">

                  <div class="modal-header">

                    <h5 class="modal-title">Adicionar Processamento</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                  </div>

                  <form id="form-processamento" onsubmit="submitProcessamento(event)">

                    <div class="modal-body">

                      <div class="row g-3">

                        <div class="col-md-3">

                          <label class="form-label required">Contrato</label>

                          <input type="text" class="form-control form-control-sm" name="contrato" list="contratos-list" required placeholder="Ex: C00001-05">

                          <datalist id="contratos-list">

                            <!-- Será preenchido via JavaScript -->

                          </datalist>

                        </div>

                        <div class="col-md-3">

                          <label class="form-label">Colaborador</label>

                          <input type="text" class="form-control form-control-sm" name="colaborador" readonly>

                        </div>

                        <div class="col-md-3">

                          <label class="form-label required">Período</label>

                          <input type="month" class="form-control form-control-sm" name="periodo" required>

                        </div>

                        <div class="col-md-3">

                          <label class="form-label">Momento Processamento</label>

                          <input type="text" class="form-control form-control-sm" name="momento_processamento" placeholder="Ex: Normal, Ajuste">

                        </div>

                        <div class="col-md-4">

                          <label class="form-label">Data Fecho Pagamento</label>

                          <input type="date" class="form-control form-control-sm" name="data_fecho_pagamento">

                        </div>

                        <div class="col-md-4">

                          <label class="form-label required">Tipo Movimento</label>

                          <select class="form-select form-select-sm" name="tipo_mov" required>

                            <option value="">Selecione...</option>

                            <option value="Remuneração">Remuneração</option>

                            <option value="Dedução">Dedução</option>

                          </select>

                        </div>

                        <div class="col-md-4">

                          <label class="form-label">Classificação Remuneração</label>

                          <input type="text" class="form-control form-control-sm" name="classificacao_remuneracao">

                        </div>

                        <div class="col-md-12">

                          <label class="form-label required">Movimento</label>

                          <input type="text" class="form-control form-control-sm" name="movimento" required>

                        </div>

                        <div class="col-12"><hr class="my-2"></div>

                        <div class="col-12"><h6 class="mb-0">Valores</h6></div>

                        <div class="col-md-3">

                          <label class="form-label">Quantidade</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="quantidade" value="0">

                        </div>

                        <div class="col-md-3">

                          <label class="form-label">Valor Remuneração</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="valor_remuneracao" value="0">

                        </div>

                        <div class="col-md-3">

                          <label class="form-label">Encargo Remuneração</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="encargo_remuneracao" value="0">

                        </div>

                        <div class="col-md-3">

                          <label class="form-label">Valor Sujeito Dedução</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="valor_sujeito_deducao" value="0">

                        </div>

                        <div class="col-md-6">

                          <label class="form-label">Valor Dedução</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="valor_deducao" value="0">

                        </div>

                        <div class="col-md-6">

                          <label class="form-label">Encargo Dedução</label>

                          <input type="number" step="0.01" class="form-control form-control-sm" name="encargo_deducao" value="0">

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

          </div>

        </div>

      </div>

    </div>

    <script src="assets/vendor/jquery/jquery-3.7.1.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <script src="assets/vendor/tabler-core/tabler.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <script src="assets/vendor/sweetalert2/sweetalert2.all.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <script src="assets/vendor/ag-grid/ag-grid-community-34.2.0.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <script src="assets/js/shared/debug.js?v=<?= ASSETS_VERSION ?>"></script>

    <script src="assets/js/shared/empresa-selector.js?v=<?= ASSETS_VERSION ?>"></script>

    <script src="assets/js/rh/gestao-dados.js?v=<?= ASSETS_VERSION ?>"></script>

  </body>

</html>
