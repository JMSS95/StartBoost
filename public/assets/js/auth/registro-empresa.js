 document.getElementById('registerForm').addEventListener('submit', async function(e) {
  e.preventDefault();

  const password = document.getElementById('password').value;
  const passwordConfirm = document.getElementById('password_confirm').value;

  if (password !== passwordConfirm) {
    Swal.fire({
      icon: 'error',
      title: 'Erro',
      text: 'As palavras-passe não coincidem!'
    });
    return;
  }

  // Validar ficheiros obrigatórios
  const requiredFiles = [
    { id: 'certidao_permanente', label: 'Certidão Permanente' },
    { id: 'declaracao_atividade', label: 'Declaração de Atividade' },
    { id: 'certidao_nao_divida_at', label: 'Certidão Não Dívida (AT)' },
    { id: 'certidao_nao_divida_ss', label: 'Certidão Não Dívida (SS)' },
    { id: 'fatura_recibo', label: 'Fatura/Recibo' }
  ];

  for (const file of requiredFiles) {
    const input = document.getElementById(file.id);
    if (!input.files || input.files.length === 0) {
      Swal.fire({
        icon: 'error',
        title: 'Documento em falta',
        text: `Por favor, selecione o ficheiro: ${file.label}`
      });
      return;
    }

    // Validar tipo de ficheiro
    const allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
    const selectedFile = input.files[0];
    if (!allowedTypes.includes(selectedFile.type)) {
      Swal.fire({
        icon: 'error',
        title: 'Tipo de ficheiro inválido',
        text: `${file.label}: Apenas PDF, JPG ou PNG são permitidos`
      });
      return;
    }

    // Validar tamanho (10MB)
    if (selectedFile.size > 10485760) {
      Swal.fire({
        icon: 'error',
        title: 'Ficheiro muito grande',
        text: `${file.label}: O ficheiro não pode exceder 10MB`
      });
      return;
    }
  }

  const formData = new FormData(this);

  try {
    Swal.fire({
      title: 'A registar...',
      html: 'Por favor aguarde enquanto processamos os documentos',
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading();
      }
    });

    const response = await fetch('/StartBoost/public/auth/register-empresa', {
      method: 'POST',
      body: formData
    });

    const result = await response.json();

    if (result.success) {
              Swal.fire('Sucesso!', res.msg, 'success').then(() => {
        window.location.href = '/StartBoostV2/app/views/auth/login.php';
      });
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Erro',
        text: result.message || 'Erro ao registar empresa'
      });
    }
  } catch (error) {
    Swal.fire({
      icon: 'error',
      title: 'Erro',
      text: 'Erro de ligação ao servidor'
    });
  }
});
