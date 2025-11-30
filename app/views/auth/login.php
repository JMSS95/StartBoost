<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - StartBoost</title>
    <base href="/StartBoostV2/public/">
    <link rel="stylesheet" href="assets/vendor/tabler-core/tabler.min.css">
    <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css">
    <link rel="stylesheet" href="assets/vendor/sweetalert2/sweetalert2.min.css">
</head>
<body class="d-flex flex-column bg-light">
    <div class="page page-center">
        <div class="container container-tight py-4">
            <div class="text-center mb-4">
                <h1 class="h2 text-primary">StartBoost</h1>
                <p class="text-muted">Faça login na sua conta</p>
            </div>

            <form class="card card-md" id="loginForm">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" id="username" name="username" autocomplete="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group input-group-flat">
                            <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
                        </div>
                        <div class="mt-2">
                            <a href="/StartBoostV2/app/views/auth/esqueci-password.php" class="text-muted small">
                                <i class="ti ti-help"></i> Esqueci-me da password
                            </a>
                        </div>
                    </div>
                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary w-100">Entrar</button>
                    </div>
                </div>
            </form>
            <div class="text-center text-muted mt-3">
                Ainda não tem conta? Criar conta como:
                <div class="mt-2">
                    <a href="/StartBoostV2/app/views/auth/registro-empresa.php" class="btn btn-outline-primary btn-sm">
                        <i class="ti ti-building"></i> Empresa
                    </a>
                    <a href="/StartBoostV2/app/views/auth/registro-contabilista.php" class="btn btn-outline-primary btn-sm">
                        <i class="ti ti-calculator"></i> Contabilista
                    </a>
                    <a href="/StartBoostV2/app/views/auth/registro-consultor.php" class="btn btn-outline-primary btn-sm">
                        <i class="ti ti-user-tie"></i> Consultor
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/vendor/jquery/jquery-3.7.1.min.js"></script>
    <script src="assets/vendor/sweetalert2/sweetalert2.all.min.js"></script>
    <script src="assets/js/auth/login.js"></script>
</body>
</html>
