<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar Email - StartBoost</title>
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
                <p class="text-muted">Confirmação de Email</p>
            </div>

            <div class="card card-md">
                <div class="card-body text-center py-5">
                    <div id="loadingState">
                        <div class="spinner-border text-primary mb-3" role="status">
                            <span class="visually-hidden">A processar...</span>
                        </div>
                        <h3 class="text-muted">A confirmar o seu email...</h3>
                        <p class="text-muted">Por favor aguarde</p>
                    </div>

                    <div id="successState" class="d-none">
                        <div class="mb-3">
                            <i class="ti ti-circle-check text-success" style="font-size: 64px;"></i>
                        </div>
                        <h3 class="text-success mb-3">Email Confirmado!</h3>
                        <p class="text-muted mb-4">A sua conta foi ativada com sucesso.</p>
                        <a href="/StartBoostV2/app/views/auth/login.php" class="btn btn-primary">
                            <i class="ti ti-login me-2"></i>Fazer Login
                        </a>
                    </div>

                    <div id="errorState" class="d-none">
                        <div class="mb-3">
                            <i class="ti ti-alert-circle text-danger" style="font-size: 64px;"></i>
                        </div>
                        <h3 class="text-danger mb-3">Erro na Confirmação</h3>
                        <p class="text-muted mb-4" id="errorMessage">Ocorreu um erro ao confirmar o email.</p>
                        <a href="/StartBoostV2/app/views/auth/login.php" class="btn btn-outline-primary">
                            <i class="ti ti-arrow-left me-2"></i>Voltar ao Login
                        </a>
                    </div>

                    <div id="alreadyConfirmedState" class="d-none">
                        <div class="mb-3">
                            <i class="ti ti-info-circle text-info" style="font-size: 64px;"></i>
                        </div>
                        <h3 class="text-info mb-3">Email Já Confirmado</h3>
                        <p class="text-muted mb-4">Esta conta já foi ativada anteriormente.</p>
                        <a href="/StartBoostV2/app/views/auth/login.php" class="btn btn-primary">
                            <i class="ti ti-login me-2"></i>Fazer Login
                        </a>
                    </div>
                </div>
            </div>

            <div class="text-center text-muted mt-3">
                <a href="/StartBoostV2/app/views/auth/login.php" class="text-decoration-none">
                    <i class="ti ti-arrow-left me-1"></i>Voltar ao Login
                </a>
            </div>
        </div>
    </div>

    <script src="assets/vendor/sweetalert2/sweetalert2.all.min.js"></script>
    <script>
        // Obter token da URL
        const urlParams = new URLSearchParams(window.location.search);
        const token = urlParams.get('token');

        const loadingState = document.getElementById('loadingState');
        const successState = document.getElementById('successState');
        const errorState = document.getElementById('errorState');
        const alreadyConfirmedState = document.getElementById('alreadyConfirmedState');
        const errorMessage = document.getElementById('errorMessage');

        if(!token){
            loadingState.classList.add('d-none');
            errorState.classList.remove('d-none');
            errorMessage.textContent = 'Token de confirmação não encontrado.';
        } else {
            // Fazer pedido de confirmação
            fetch('/StartBoostV2/app/controllers/AuthController.php?action=confirm-email&token=' + encodeURIComponent(token))
                .then(response => response.json())
                .then(data => {
                    loadingState.classList.add('d-none');

                    if(data.flag){
                        successState.classList.remove('d-none');
                    } else {
                        // Verificar se é email já confirmado
                        if(data.msg && data.msg.includes('já confirmado')){
                            alreadyConfirmedState.classList.remove('d-none');
                        } else {
                            errorState.classList.remove('d-none');
                            errorMessage.textContent = data.msg || 'Erro ao confirmar email.';
                        }
                    }
                })
                .catch(error => {
                    loadingState.classList.add('d-none');
                    errorState.classList.remove('d-none');
                    errorMessage.textContent = 'Erro de comunicação com o servidor.';
                });
        }
    </script>
</body>
</html>
