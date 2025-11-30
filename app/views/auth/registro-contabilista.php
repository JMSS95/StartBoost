<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registo de Contabilista - StartBoost</title>
    <base href="/StartBoostV2/public/">
    <link href="assets/vendor/tabler-core/tabler.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css">
    <link rel="stylesheet" href="assets/vendor/sweetalert2/sweetalert2.min.css">
</head>
<body class="d-flex flex-column bg-light">
    <div class="page page-center">
        <div class="container container-tight py-4">
            <div class="text-center mb-4">
                <h1 class="h2 text-primary"><i class="fas fa-calculator"></i> StartBoost</h1>
                <p class="text-muted">Registo de Contabilista</p>
            </div>

            <div class="card">
                <div class="card-body">
                    <form id="registerForm">
                        <div class="mb-3">
                            <label class="form-label required">Nome Completo</label>
                            <input type="text" class="form-control" name="nome_contabilista" id="nome_contabilista" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label required">Email</label>
                            <input type="email" class="form-control" name="email" id="email" required>
                            <small class="form-hint">Será usado para fazer login</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">NIF</label>
                                <input type="text" class="form-control" name="nif_contabilista" id="nif_contabilista" maxlength="9" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Nº OCC</label>
                                <input type="text" class="form-control" name="num_occ" id="num_occ" required>
                                <small class="form-hint">Ordem dos Contabilistas Certificados</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label required">Contacto</label>
                            <input type="text" class="form-control" name="contacto_contabilista" id="contacto_contabilista" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label required">Palavra-passe</label>
                            <input type="password" class="form-control" name="password" id="password" autocomplete="new-password" required minlength="6">
                        </div>

                        <div class="mb-3">
                            <label class="form-label required">Confirmar Palavra-passe</label>
                            <input type="password" class="form-control" name="password_confirm" id="password_confirm" autocomplete="new-password" required>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="/StartBoostV2/app/views/auth/login.php" class="btn btn-link">
                                <i class="ti ti-arrow-left"></i> Voltar ao Login
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-check"></i> Registar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/vendor/sweetalert2/sweetalert2.all.min.js"></script>
    <script src="assets/js/auth/registro-contabilista.js?v=1.0"></script>
</body>
</html>
