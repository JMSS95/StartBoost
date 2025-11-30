<?php
session_start();

// Verificar se está logado como empresa ou consultor
if(!isset($_SESSION['empresa']) && !isset($_SESSION['consultor'])){
    header('Location: /StartBoostV2/public/index.php');
    exit;
}

// Definir variáveis da sessão
$nome_utilizador = $_SESSION['nome'] ?? 'Utilizador';
$tipo_utilizador = ucfirst($_SESSION['tipo'] ?? 'empresa');
$tipo_utilizador_lower = strtolower($_SESSION['tipo'] ?? 'empresa');

// versão dos assets para cache-busting
define('ASSETS_VERSION', '1.0');
?>
<!DOCTYPE html>
<html lang="pt">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Matchmaking - StartBoost</title>
    <base href="/StartBoostV2/public/">

    <!-- Tabler CSS -->
    <link href="assets/vendor/tabler-core/tabler.min.css?v=<?= ASSETS_VERSION ?>" rel="stylesheet"/>
    <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css?v=<?= ASSETS_VERSION ?>">

    <!-- Matchmaking CSS -->
    <link rel="stylesheet" href="assets/css/matchmaking/matchmaking.css?v=<?= ASSETS_VERSION ?>">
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
                <span class="avatar avatar-sm <?php echo ($tipo_utilizador === 'Consultor') ? 'avatar-header-matchmaking-consultor' : 'avatar-header-matchmaking'; ?>">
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
      <?php
        $current_page = 'matchmaking';
        if ($tipo_utilizador_lower === 'consultor') {
            include __DIR__ . '/../components/sidebar-consultor.php';
        } else {
            include __DIR__ . '/../components/sidebar-dashboard.php';
        }
        ?>

      <!-- Page wrapper -->
      <div class="page-wrapper">
        <!-- Page body -->
        <div class="page-body">
          <div class="container-xl">

            <!-- Page Header -->
            <div class="page-header d-print-none mb-4">
              <div class="row g-2 align-items-center">
                <div class="col">
                  <h2 class="page-title">
                    <i class="ti ti-users-group me-2"></i>
                    Matchmaking de Consultores
                  </h2>
                  <div class="text-muted mt-1">Conecte-se com especialistas que podem impulsionar o seu negócio</div>
                </div>
                <div class="col-auto">
                  <div class="btn-list">
                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-filters">
                      <i class="ti ti-briefcase"></i>
                      Filtros Avançados
                    </a>
                    <a href="#" class="btn btn-outline-primary">
                      <i class="ti ti-circle"></i>
                      Minhas Conexões
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <!-- Filter Summary -->
            <div class="row mb-4">
              <div class="col-12">
                <div class="card">
                  <div class="card-body py-3">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="text-muted">Filtros ativos:</span>
                      </div>
                      <div class="col">
                        <div class="d-flex flex-wrap gap-2">
                          <span class="badge bg-blue-lt">Contabilidade</span>
                          <span class="badge bg-green-lt">Fiscalidade</span>
                          <span class="badge bg-yellow-lt">Lisboa & Porto</span>
                          <span class="badge bg-purple-lt">4+ anos experincia</span>
                          <a href="#" class="text-muted ms-2">
                            <i class="ti ti-circle"></i>
                            Limpar filtros
                          </a>
                        </div>
                      </div>
                      <div class="col-auto">
                        <span class="text-muted"><strong>28</strong> consultores encontrados</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Consultants Grid -->
            <div class="row row-cards">

              <!-- Consultant Card 1 -->
              <div class="col-lg-6 col-xl-4">
                <div class="card consultant-card position-relative">
                  <div class="match-score">
                    <span class="badge bg-green badge-pill" data-bs-toggle="tooltip" data-bs-placement="left" title="Score de compatibilidade">
                      95% Match
                    </span>
                  </div>
                  <div class="card-body text-center">
                    <div class="mb-3">
                      <img src="https://ui-avatars.com/api/?name=Ana+Silva&background=0D8ABC&color=fff&size=128" alt="Ana Silva" class="consultant-avatar">
                    </div>
                    <h3 class="card-title mb-1">Ana Silva</h3>
                    <p class="text-muted mb-2">Contabilista Certificada | ROC</p>
                    <div class="mb-3">
                      <span class="connection-status text-warning">
                        <i class="ti ti-circle-filled"></i>
                        Top Performer
                      </span>
                    </div>

                    <div class="text-start mb-3">
                      <div class="text-muted mb-2"><small>Especialidades:</small></div>
                      <div class="d-flex flex-wrap gap-1">
                        <span class="badge skill-badge bg-blue-lt">Contabilidade</span>
                        <span class="badge skill-badge bg-green-lt">Fiscalidade</span>
                        <span class="badge skill-badge bg-purple-lt">Consultoria</span>
                        <span class="badge skill-badge bg-orange-lt">Auditoria</span>
                      </div>
                    </div>

                    <div class="row g-2 mb-3 text-start">
                      <div class="col-6">
                        <div class="text-muted"><small>Experincia</small></div>
                        <div><strong>12 anos</strong></div>
                      </div>
                      <div class="col-6">
                        <div class="text-muted"><small>localização</small></div>
                        <div><strong>Lisboa</strong></div>
                      </div>
                      <div class="col-6">
                        <div class="text-muted"><small>Clientes</small></div>
                        <div><strong>45+</strong></div>
                      </div>
                      <div class="col-6">
                        <div class="text-muted"><small>Avaliao</small></div>
                        <div>
                          <strong>4.9</strong>
                          <i class="ti ti-circle-filled text-yellow"></i>
                        </div>
                      </div>
                    </div>

                    <div class="btn-list w-100">
                      <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#modal-profile">
                        <i class="ti ti-circle"></i>
                        Conectar
                      </button>
                      <button class="btn btn-outline-primary w-100">Ver Perfil</button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Consultant Card 2 -->
              <div class="col-lg-6 col-xl-4">
                <div class="card consultant-card position-relative">
                  <div class="match-score">
                    <span class="badge bg-azure badge-pill" data-bs-toggle="tooltip" data-bs-placement="left" title="Score de compatibilidade">
                      92% Match
                    </span>
                  </div>
                  <div class="card-body text-center">
                    <div class="mb-3">
                      <img src="https://ui-avatars.com/api/?name=Pedro+Costa&background=206BC4&color=fff&size=128" alt="Pedro Costa" class="consultant-avatar">
                    </div>
                    <h3 class="card-title mb-1">Pedro Costa</h3>
                    <p class="text-muted mb-2">Consultor Fiscal | TOC</p>
                    <div class="mb-3">
                      <span class="connection-status text-blue">
                        <i class="ti ti-circle"></i>
                        Verificado
                      </span>
                    </div>

                    <div class="text-start mb-3">
                      <div class="text-muted mb-2"><small>Especialidades:</small></div>
                      <div class="d-flex flex-wrap gap-1">
                        <span class="badge skill-badge bg-red-lt">IVA & IRC</span>
                        <span class="badge skill-badge bg-green-lt">Planeamento Fiscal</span>
                        <span class="badge skill-badge bg-teal-lt">Incentivos Fiscais</span>
                      </div>
                    </div>

                    <div class="row g-2 mb-3 text-start">
                      <div class="col-6">
                        <div class="text-muted"><small>Experincia</small></div>
                        <div><strong>8 anos</strong></div>
                      </div>
                      <div class="col-6">
                        <div class="text-muted"><small>localização</small></div>
                        <div><strong>Porto</strong></div>
                      </div>
                      <div class="col-6">
                        <div class="text-muted"><small>Clientes</small></div>
                        <div><strong>32+</strong></div>
                      </div>
                      <div class="col-6">
                        <div class="text-muted"><small>Avaliao</small></div>
                        <div>
                          <strong>4.8</strong>
                          <i class="ti ti-circle-filled text-yellow"></i>
                        </div>
                      </div>
                    </div>

                    <div class="btn-list w-100">
                      <button class="btn btn-primary w-100">
                        <i class="ti ti-circle"></i>
                        Conectar
                      </button>
                      <button class="btn btn-outline-primary w-100">Ver Perfil</button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Consultant Card 3 -->
              <div class="col-lg-6 col-xl-4">
                <div class="card consultant-card position-relative">
                  <div class="match-score">
                    <span class="badge bg-indigo badge-pill" data-bs-toggle="tooltip" data-bs-placement="left" title="Score de compatibilidade">
                      88% Match
                    </span>
                  </div>
                  <div class="card-body text-center">
                    <div class="mb-3">
                      <img src="https://ui-avatars.com/api/?name=Maria+Santos&background=4263EB&color=fff&size=128" alt="Maria Santos" class="consultant-avatar">
                    </div>
                    <h3 class="card-title mb-1">Maria Santos</h3>
                    <p class="text-muted mb-2">Gestãora Financeira | CFO</p>
                    <div class="mb-3">
                      <span class="connection-status text-success">
                        <i class="ti ti-circle"></i>
                        Disponvel
                      </span>
                    </div>

                    <div class="text-start mb-3">
                      <div class="text-muted mb-2"><small>Especialidades:</small></div>
                      <div class="d-flex flex-wrap gap-1">
                        <span class="badge skill-badge bg-indigo-lt">Gestão Financeira</span>
                        <span class="badge skill-badge bg-cyan-lt">Cash Flow</span>
                        <span class="badge skill-badge bg-pink-lt">Estratégia</span>
                      </div>
                    </div>

                    <div class="row g-2 mb-3 text-start">
                      <div class="col-6">
                        <div class="text-muted"><small>Experincia</small></div>
                        <div><strong>15 anos</strong></div>
                      </div>
                      <div class="col-6">
                        <div class="text-muted"><small>localização</small></div>
                        <div><strong>Braga</strong></div>
                      </div>
                      <div class="col-6">
                        <div class="text-muted"><small>Clientes</small></div>
                        <div><strong>28+</strong></div>
                      </div>
                      <div class="col-6">
                        <div class="text-muted"><small>Avaliao</small></div>
                        <div>
                          <strong>5.0</strong>
                          <i class="ti ti-circle-filled text-yellow"></i>
                        </div>
                      </div>
                    </div>

                    <div class="btn-list w-100">
                      <button class="btn btn-primary w-100">
                        <i class="ti ti-circle"></i>
                        Conectar
                      </button>
                      <button class="btn btn-outline-primary w-100">Ver Perfil</button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Mais 3 cards podem ser adicionados aqui seguindo o mesmo padro -->

            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
              <ul class="pagination">
                <li class="page-item disabled">
                  <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                    <i class="ti ti-circle"></i>
                    anterior
                  </a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                  <a class="page-link" href="#">
                    prximo
                    <i class="ti ti-circle"></i>
                  </a>
                </li>
              </ul>
            </div>

          </div>
        </div>

        <!-- Footer removed as requested -->
      </div>
    </div>

    <!-- Modals -->
    <!-- Modal: Advanced Filters -->
    <div class="modal modal-blur fade" id="modal-filters" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Filtros Avançados</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row mb-3">
              <div class="col-md-6">
                <label class="form-label">Área de Especialização</label>
                <select class="form-select" multiple>
                  <option selected>Contabilidade</option>
                  <option selected>Fiscalidade</option>
                  <option>Auditoria</option>
                  <option>Recursos Humanos</option>
                  <option>Gestão Financeira</option>
                  <option>Consultoria Empresarial</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">localização</label>
                <select class="form-select" multiple>
                  <option selected>Lisboa</option>
                  <option selected>Porto</option>
                  <option>Braga</option>
                  <option>Coimbra</option>
                  <option>Faro</option>
                  <option>Aveiro</option>
                </select>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <label class="form-label">Anos de Experincia (mnimo)</label>
                <select class="form-select">
                  <option value="">Qualquer</option>
                  <option value="3">3+ anos</option>
                  <option value="5" selected>5+ anos</option>
                  <option value="10">10+ anos</option>
                  <option value="15">15+ anos</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Avaliao Mnima</label>
                <select class="form-select">
                  <option value="">Qualquer</option>
                  <option value="4">4.0+ estrelas</option>
                  <option value="4.5" selected>4.5+ estrelas</option>
                  <option value="4.8">4.8+ estrelas</option>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-primary ms-auto" data-bs-dismiss="modal">
              <i class="ti ti-circle"></i>
              Aplicar Filtros
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal: Connection Profile -->
    <div class="modal modal-blur fade" id="modal-profile" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Enviar Pedido de Conexo</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row mb-3">
              <div class="col-12 text-center">
                <img src="https://ui-avatars.com/api/?name=Ana+Silva&background=0D8ABC&color=fff&size=128" alt="Ana Silva" class="consultant-avatar mb-3">
                <h3>Ana Silva</h3>
                <p class="text-muted">Contabilista Certificada | ROC</p>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Mensagem Personalizada</label>
              <textarea class="form-control" rows="5" placeholder="Olá Ana, gostaria de conectar consigo para discutir...">Olá Ana,

Sou Gestãor da [Sua Empresa] e estou à procura de um consultor contabilstico experiente para nos ajudar a otimizar os nossos processos financeiros.

Fiquei impressionado com o seu perfil e experincia na área. Gostaria de agendar uma reunio para discutirmos uma possvel colaborao.

Fico a aguardar o seu contacto.</textarea>
            </div>
            <div class="alert alert-info mb-0">
              <div class="d-flex">
                <div>
                  <i class="ti ti-alert-circle"></i>
                </div>
                <div>
                  <h4 class="alert-title">Dica</h4>
                  <div class="text-muted">Mensagens personalizadas têm 3x mais taxa de resposta. Explique brevemente o seu negócio e o que procura.</div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-primary ms-auto">
              <i class="ti ti-x"></i>
              Enviar Pedido
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Core Tabler JS -->
    <script src="assets/vendor/tabler-core/tabler.min.js?v=<?= ASSETS_VERSION ?>"></script>

    <script>
      var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
      var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
      })
    </script>
  </body>
</html>
