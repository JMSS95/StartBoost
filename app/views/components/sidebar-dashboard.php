<?php

/**
 * Sidebar Unificada para Admin e Empresa
 * Inclui: Home, Matchmaking (empresa), Dashboards, Ferramentas, Painel Admin (admin)
 *
 */

?>
<aside class="navbar navbar-vertical navbar-expand-lg navbar-dark" data-bs-theme="dark">
  <div class="container-fluid">
    <h1 class="navbar-brand navbar-brand-autodark">
      <div class="d-flex align-items-center text-white text-decoration-none">
        <i class="ti ti-rocket me-2"></i>
        StartBoost
      </div>
    </h1>
    <div class="collapse navbar-collapse" id="sidebar-menu">
      <ul class="navbar-nav pt-lg-3">
        <!-- Home / Dashboard Principal - Admin e Empresa -->
        <li class="nav-item <?php echo (!isset($current_page) || $current_page === 'home') ? 'active' : ''; ?>">
          <a class="nav-link" href="/StartBoostV2/app/views/dashboard/dashboard-principal.php">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <i class="ti ti-home"></i>
            </span>
            <span class="nav-link-title">Home</span>
          </a>
        </li>

        <!-- Matchmaking - Apenas Empresa -->
        <?php if (isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'empresa') : ?>
        <li class="nav-item <?php echo (isset($current_page) && $current_page === 'matchmaking') ? 'active' : ''; ?>">
          <a class="nav-link" href="/StartBoostV2/app/views/matchmaking/matchmaking.php">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <i class="ti ti-arrows-shuffle"></i>
            </span>
            <span class="nav-link-title">Matchmaking</span>
          </a>
        </li>
        <?php endif; ?>

        <!-- Divider -->
        <li class="nav-item">
          <hr class="navbar-divider my-3">
        </li>

        <!-- Dashboards - Admin e Empresa -->
        <li class="nav-item <?php echo (isset($current_page) && $current_page === 'financeiro') ? 'active' : ''; ?>">
          <a class="nav-link" href="/StartBoostV2/app/views/dashboard/dashboard-executivo.php">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <i class="ti ti-currency-dollar"></i>
            </span>
            <span class="nav-link-title">Gestão Financeira</span>
          </a>
        </li>

        <li class="nav-item <?php echo (isset($current_page) && $current_page === 'comercial') ? 'active' : ''; ?>">
          <a class="nav-link" href="/StartBoostV2/app/views/dashboard/dashboard-comercial.php">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <i class="ti ti-shopping-cart"></i>
            </span>
            <span class="nav-link-title">Gestão Comercial</span>
          </a>
        </li>

        <li class="nav-item <?php echo (isset($current_page) && $current_page === 'rh') ? 'active' : ''; ?>">
          <a class="nav-link" href="/StartBoostV2/app/views/dashboard/dashboard-rh.php">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <i class="ti ti-users"></i>
            </span>
            <span class="nav-link-title">Gestão de RH</span>
          </a>
        </li>

        <!-- Divider -->
        <li class="nav-item">
          <hr class="navbar-divider my-3">
        </li>

        <!-- Ferramentas - Admin e Empresa -->
        <li class="nav-item <?php echo (isset($current_page) && $current_page === 'calendario') ? 'active' : ''; ?>">
          <a class="nav-link" href="/StartBoostV2/app/views/ferramentas/calendario-fiscal.php">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <i class="ti ti-calendar"></i>
            </span>
            <span class="nav-link-title">Calendário Fiscal</span>
          </a>
        </li>

        <li class="nav-item <?php echo (isset($current_page) && $current_page === 'simulador') ? 'active' : ''; ?>">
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

        <!-- Painel de administração - Apenas Admin -->
        <?php if (isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'admin') : ?>
        <li class="nav-item <?php echo (isset($current_page) && $current_page === 'admin') ? 'active' : ''; ?>">
          <a class="nav-link" href="/StartBoostV2/app/views/admin/painel-admin.php">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <i class="ti ti-settings"></i>
            </span>
            <span class="nav-link-title">Painel de administração</span>
          </a>
        </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</aside>
