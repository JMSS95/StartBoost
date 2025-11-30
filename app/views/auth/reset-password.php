<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redefinir Password - StartBoost</title>
    <base href="/StartBoostV2/public/">
    <link href="assets/vendor/tabler-core/tabler.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css">
    <link rel="stylesheet" href="assets/vendor/sweetalert2/sweetalert2.min.css">
</head>
<body class="d-flex flex-column">
    <div class="page page-center">
        <div class="container container-tight py-4">
            <div class="text-center mb-4">
                <h1 class="h2 text-primary">StartBoost</h1>
                <p class="text-muted">Redefinir palavra-passe</p>
            </div>

            <form class="card card-md" id="resetPasswordForm">
                <div class="card-body">
                    <h2 class="h3 text-center mb-3">Nova Password</h2>
                    <p class="text-muted text-center mb-4">Defina uma nova password para a sua conta</p>

                    <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token'] ?? '') ?>">

                    <div class="mb-3">
                        <label class="form-label">Nova Password</label>
                        <input type="password" class="form-control" name="new_password" placeholder="Mínimo 6 caracteres" minlength="6" autocomplete="new-password" required>
                        <small class="form-hint">Mínimo 6 caracteres</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirmar Nova Password</label>
                        <input type="password" class="form-control" name="new_password_confirm" placeholder="Confirme a nova password" minlength="6" autocomplete="new-password" required>
                    </div>

                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ti ti-check me-2"></i>Redefinir Password
                        </button>
                    </div>
                </div>
            </form>

            <div class="text-center text-muted mt-3">
                <a href="/StartBoostV2/app/views/auth/login.php" class="text-decoration-none">
                    <i class="ti ti-arrow-left me-1"></i>Voltar ao Login
                </a>
            </div>
        </div>
    </div>

    <script src="assets/vendor/sweetalert2/sweetalert2.all.min.js"></script>
    <script src="assets/js/auth/reset-password.js?v=1.0"></script>
</body>
</html>
