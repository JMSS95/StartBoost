<?php

/**
 * Sidebar Vertical Dark para Consultor
 * Menu: Dashboard, Matchmaking, Meus Clientes, Agenda & Tarefas, Relatrios
 *
 * Variável esperada: $current_page (opcional) - nome da página atual para highlight
 */

?>
<aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
  <div class="container-fluid">
    <h1 class="navbar-brand navbar-brand-autodark">
      <div class="d-flex align-items-center text-white text-decoration-none">
        <i class="ti ti-rocket me-2"></i>
        StartBoost
      </div>
    </h1>
    <div class="collapse navbar-collapse" id="sidebar-menu">
      <ul class="navbar-nav pt-lg-3">
        <!-- Dashboard -->
        <li class="nav-item <?php echo (!isset($current_page) || $current_page === 'dashboard') ? 'active' : ''; ?>">
          <a class="nav-link" href="/StartBoostV2/app/views/dashboard/dashboard-consultor.php">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <i class="ti ti-dashboard"></i>
            </span>
            <span class="nav-link-title">Dashboard</span>
          </a>
        </li>

        <!-- Divider -->
        <li class="nav-item">
          <hr class="navbar-divider my-3">
        </li>

        <!-- Matchmaking -->
        <li class="nav-item <?php echo (isset($current_page) && $current_page === 'matchmaking') ? 'active' : ''; ?>">
          <a class="nav-link" href="/StartBoostV2/app/views/matchmaking/matchmaking.php">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <i class="ti ti-arrows-shuffle"></i>
            </span>
            <span class="nav-link-title">Matchmaking</span>
          </a>
        </li>

        <!-- Meus Clientes -->
        <li class="nav-item <?php echo (isset($current_page) && $current_page === 'clientes') ? 'active' : ''; ?>">
          <a class="nav-link" href="/StartBoostV2/app/views/consultor/meus-clientes.php">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <i class="ti ti-users"></i>
            </span>
            <span class="nav-link-title">Meus Clientes</span>
          </a>
        </li>

        <!-- Agenda & Tarefas -->
        <li class="nav-item <?php echo (isset($current_page) && $current_page === 'agenda') ? 'active' : ''; ?>">
          <a class="nav-link" href="/StartBoostV2/app/views/consultor/agenda-tarefas.php">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <i class="ti ti-calendar"></i>
            </span>
            <span class="nav-link-title">Agenda & Tarefas</span>
          </a>
        </li>

        <!-- Relatrios -->
        <li class="nav-item <?php echo (isset($current_page) && $current_page === 'relatorios') ? 'active' : ''; ?>">
          <a class="nav-link" href="/StartBoostV2/app/views/consultor/relatorios.php">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <i class="ti ti-file-analytics"></i>
            </span>
            <span class="nav-link-title">Relatrios</span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</aside>
