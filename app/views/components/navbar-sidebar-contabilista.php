
<header class="navbar navbar-expand-md sticky-top d-print-none bg-body">
    <base href="/StartBoost/public/">
    <div class="container-xl">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="navbar-nav flex-row order-md-last ms-auto">
            <!-- notificações -->
            <div class="nav-item dropdown d-none d-md-flex">
                <a href="#" class="nav-link px-0" data-bs-toggle="dropdown" tabindex="-1">
                    <i class="ti ti-bell"></i>
                    <span class="badge bg-red"></span>
                </a>
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Últimas notificações</h3>
                        </div>
                        <div class="list-group list-group-flush list-group-hoverable">
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="status-dot status-dot-animated bg-red d-block"></span>
                                    </div>
                                    <div class="col text-truncate">
                                        <a href="#" class="text-body d-block">Sem notificações</a>
                                        <div class="d-block text-secondary text-truncate mt-n1">Nenhuma notificação pendente</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Utilizador -->
                        <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown">
                    <span class="avatar avatar-sm">
                        <?php echo strtoupper(substr($nome_utilizador ?? 'U', 0, 1)); ?>
                    </span>
                    <div class="d-none d-xl-block ps-2">
                        <div><?php echo htmlspecialchars($nome_utilizador ?? 'Utilizador'); ?></div>
                        <div class="mt-1 small text-secondary">Contabilista</div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a href="/StartBoostV2/app/views/auth/alterar-password.php" class="dropdown-item">
                        <i class="ti ti-key me-2"></i>Alterar Password
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="<?php echo $base_path ?? '../../../public/'; ?>logout.php" class="dropdown-item">
                        <i class="ti ti-logout me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Sidebar Vertical -->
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

        <!-- Mobile User dropdown -->
        <div class="navbar-nav flex-row d-lg-none">
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown">
                    <span class="avatar avatar-sm" style="background-image: url('<?php echo htmlspecialchars($foto ?? 'assets/img/default-avatar.jpg'); ?>')"></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a href="/StartBoostV2/app/views/auth/alterar-password.php" class="dropdown-item">
                        <i class="ti ti-key me-2"></i>Alterar Password
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="<?php echo $base_path ?? '../../../public/'; ?>logout.php" class="dropdown-item">
                        <i class="ti ti-logout me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>

        <!-- Menu da Sidebar -->
        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page ?? '') == 'dashboard' ? 'active' : ''; ?>" href="<?php echo $base_path ?? '../../../public/'; ?>dashboard-contabilista.php">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-dashboard"></i>
                        </span>
                        <span class="nav-link-title">Dashboard</span>
                    </a>
                </li>

                <!-- Upload CSV -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page ?? '') == 'upload' ? 'active' : ''; ?>" href="<?php echo $base_path ?? '../../../public/'; ?>upload-dados.php">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-upload"></i>
                        </span>
                        <span class="nav-link-title">Upload CSV</span>
                    </a>
                </li>

                <!-- Dados Financeiros -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page ?? '') == 'financeiro' ? 'active' : ''; ?>" href="<?php echo $base_path ?? '../../../public/../app/views/dashboard/'; ?>gestao-dados-financeiro.php">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-table"></i>
                        </span>
                        <span class="nav-link-title">Dados Financeiros</span>
                    </a>
                </li>

                <!-- Dados RH -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page ?? '') == 'rh' ? 'active' : ''; ?>" href="<?php echo $base_path ?? '../../../public/'; ?>ferramentas/dados.php?tipo=rh">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-users"></i>
                        </span>
                        <span class="nav-link-title">Dados RH</span>
                    </a>
                </li>

                <!-- Dados Comerciais -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page ?? '') == 'comercial' ? 'active' : ''; ?>" href="<?php echo $base_path ?? '../../../public/'; ?>ferramentas/dados.php?tipo=comercial">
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
