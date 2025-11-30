<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Password - StartBoost</title>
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
                <p class="text-muted">Recuperar palavra-passe</p>
            </div>

            <form class="card card-md" id="recoverForm">
                <div class="card-body">
                    <div id="alertContainer"></div>

                    <h2 class="h3 text-center mb-3">Esqueceu-se da password?</h2>
                    <p class="text-muted text-center mb-4">Introduza o seu email e enviaremos instruções para redefinir a sua password</p>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" placeholder="seu@email.com" required>
                    </div>

                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane me-2"></i>Enviar Link de Recuperacão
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
    <script src="assets/js/auth/esqueci-password.js?v=1.0"></script>
</body>
</html>
