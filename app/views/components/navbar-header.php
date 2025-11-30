<?php
// navbar-header.php - Componente da navbar com menu de utilizador
// Deve ser incluído após definir $nome_utilizador e $tipo_utilizador
?>
<header class="navbar navbar-expand-md sticky-top d-print-none bg-body">
    <div class="container-xl">
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#sidebar-menu"
            aria-controls="sidebar-menu"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Filtro de Ano - Lado Esquerdo (se existir) -->
        <?php if(file_exists(__DIR__ . '/navbar-year-filter.php')): ?>
            <?php include __DIR__ . '/navbar-year-filter.php'; ?>
        <?php endif; ?>

        <div class="navbar-nav flex-row order-md-last ms-auto">
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex align-items-center lh-1 text-reset p-0 nav-link-dropdown" data-bs-toggle="dropdown" aria-label="Abrir menu de utilizador" aria-expanded="false">
                    <span class="avatar avatar-sm avatar-header-dashboard">
                        <?php echo strtoupper(substr($nome_utilizador ?? 'U', 0, 1)); ?>
                    </span>
                    <div class="d-none d-xl-block ps-2">
                        <div><?php echo htmlspecialchars($nome_utilizador ?? 'Utilizador'); ?></div>
                        <div class="mt-1 small text-secondary"><?php echo $tipo_utilizador; ?></div>
                    </div>
                    <i class="ti ti-chevron-down ms-2"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a href="#" class="dropdown-item">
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
