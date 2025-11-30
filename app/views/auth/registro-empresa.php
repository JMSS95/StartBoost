<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registo de Empresa - StartBoost</title>
  <base href="/StartBoostV2/public/">
  <link href="assets/vendor/tabler-core/tabler.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/vendor/tabler-icons/tabler-icons.min.css">
  <link rel="stylesheet" href="assets/vendor/sweetalert2/sweetalert2.min.css">
  <link rel="stylesheet" href="assets/css/auth/registro-empresa.css?v=1.0">
</head>
<body class="bg-light">
  <div class="container container-registro">
    <div class="text-center mb-3">
      <h1 class="h2 text-primary"><i class="fas fa-building"></i> StartBoost</h1>
      <p class="text-muted mb-0">Registo de Empresa</p>
    </div>

    <div class="card compact-form">
      <div class="card-body p-4">
        <form id="registerForm" enctype="multipart/form-data">
          <!-- Linha 1: Email e Passwords -->
          <div class="row">
            <div class="col-md-4 mb-2">
              <label class="form-label required">Email</label>
              <input type="email" class="form-control form-control" name="email" id="email" required>
            </div>
            <div class="col-md-4 mb-2">
              <label class="form-label required">Palavra-passe</label>
              <input type="password" class="form-control form-control" name="password" id="password" required minlength="6">
            </div>
            <div class="col-md-4 mb-2">
              <label class="form-label required">Confirmar Password</label>
              <input type="password" class="form-control form-control" name="password_confirm" id="password_confirm" required>
            </div>
          </div>

          <hr>
          <h5><i class="fas fa-building"></i> Dados da Empresa</h5>

          <!-- Linha 2: Nome e CAE -->
          <div class="row">
            <div class="col-md-8 mb-2">
              <label class="form-label required">Nome da Empresa</label>
              <input type="text" class="form-control form-control" name="nome_empresa" id="nome_empresa" required>
            </div>
            <div class="col-md-4 mb-2">
              <label class="form-label required">CAE</label>
              <input type="text" class="form-control form-control" name="cae_empresa" id="cae_empresa" placeholder="45200" required>
            </div>
          </div>

          <!-- Linha 3: Morada -->
          <div class="mb-2">
            <label class="form-label required">Morada</label>
            <input type="text" class="form-control form-control" name="morada_empresa" id="morada_empresa" required>
          </div>

          <!-- Linha 4: NIF, NIPC, Capital -->
          <div class="row">
            <div class="col-md-4 mb-2">
              <label class="form-label required">NIF</label>
              <input type="text" class="form-control form-control" name="nif_empresa" id="nif_empresa" maxlength="9" required>
            </div>
            <div class="col-md-4 mb-2">
              <label class="form-label required">NIPC</label>
              <input type="text" class="form-control form-control" name="nipc_empresa" id="nipc_empresa" maxlength="9" required>
            </div>
            <div class="col-md-4 mb-2">
              <label class="form-label required">Capital Social</label>
              <input type="number" class="form-control form-control" name="capital_empresa" id="capital_empresa" step="0.01" required>
            </div>
          </div>

          <!-- Linha 5: Contacto -->
          <div class="row">
            <div class="col-md-12 mb-2">
              <label class="form-label required">Contacto</label>
              <input type="text" class="form-control form-control" name="contacto_empresa" id="contacto_empresa" required>
            </div>
          </div>

          <hr>
          <h5><i class="fas fa-file-alt"></i> Documentos</h5>

          <!-- Linha 6: Certidões obrigatrias -->
          <div class="row">
            <div class="col-md-6 mb-2">
              <label class="form-label required">Certido Permanente</label>
              <input type="file" class="form-control form-control" name="certidao_permanente" id="certidao_permanente" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>
            <div class="col-md-6 mb-2">
              <label class="form-label required">Declarao de Atividade</label>
              <input type="file" class="form-control form-control" name="declaracao_atividade" id="declaracao_atividade" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>
          </div>

          <!-- Linha 7: Certidões adicionais -->
          <div class="row">
            <div class="col-md-4 mb-2">
              <label class="form-label required">Certido No Dvida (AT)</label>
              <input type="file" class="form-control form-control" name="certidao_nao_divida_at" id="certidao_nao_divida_at" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>
            <div class="col-md-4 mb-2">
              <label class="form-label required">Certido No Dvida (SS)</label>
              <input type="file" class="form-control form-control" name="certidao_nao_divida_ss" id="certidao_nao_divida_ss" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>
            <div class="col-md-4 mb-2">
              <label class="form-label required">Fatura/Recibo</label>
              <input type="file" class="form-control form-control" name="fatura_recibo" id="fatura_recibo" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>
          </div>

          <div class="d-flex justify-content-between mt-3">
            <a href="/StartBoostV2/app/views/auth/login.php" class="btn btn-link btn">
              <i class="ti ti-arrow-left"></i> Voltar
            </a>
            <button type="submit" class="btn btn-primary btn">
              <i class="ti ti-check"></i> Registar
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="assets/vendor/sweetalert2/sweetalert2.all.min.js"></script>
  <script src="assets/js/auth/registro-empresa.js?v=1.0"></script>
</body>
</html>
