// Verifica parâmetros da URL para mostrar mensagens de confirmação
document.addEventListener('DOMContentLoaded', function() {
  const urlParams = new URLSearchParams(window.location.search);

  if (urlParams.has('success')) {
    const successType = urlParams.get('success');
    let title = 'Sucesso!';
    let message = '';

    switch(successType) {
      case 'email_confirmado':
        title = 'Email Confirmado!';
        message = 'O seu email foi confirmado com sucesso! Pode agora fazer login.';
        break;
      default:
        message = 'Operação realizada com sucesso!';
    }

    Swal.fire({
      icon: 'success',
      title: title,
      text: message,
      confirmButtonText: 'OK',
      confirmButtonColor: '#0054a6'
    });

    // Remove o parâmetro da URL
    window.history.replaceState({}, document.title, window.location.pathname);
  }

  if (urlParams.has('error')) {
    const errorType = urlParams.get('error');
    let title = 'Erro!';
    let message = '';

    switch(errorType) {
      case 'token_invalido':
        title = 'Token Inválido';
        message = 'O link de confirmação é inválido ou já foi utilizado.';
        break;
      case 'erro_servidor':
        title = 'Erro do Servidor';
        message = 'Ocorreu um erro no servidor. Por favor, tente novamente.';
        break;
      default:
        message = 'Ocorreu um erro. Por favor, tente novamente.';
    }

    Swal.fire({
      icon: 'error',
      title: title,
      text: message,
      confirmButtonText: 'OK',
      confirmButtonColor: '#0054a6'
    });

    // Remove o parâmetro da URL
    window.history.replaceState({}, document.title, window.location.pathname);
  }

  if (urlParams.has('info')) {
    const infoType = urlParams.get('info');
    let title = 'Informação';
    let message = '';

    switch(infoType) {
      case 'email_ja_confirmado':
        title = 'Email Já Confirmado';
        message = 'O seu email já estava confirmado. Pode fazer login normalmente.';
        break;
      default:
        message = 'Informação importante.';
    }

    Swal.fire({
      icon: 'info',
      title: title,
      text: message,
      confirmButtonText: 'OK',
      confirmButtonColor: '#0054a6'
    });

    // Remove o parâmetro da URL
    window.history.replaceState({}, document.title, window.location.pathname);
  }
});

// Submit do formulário de login
document.getElementById('loginForm').addEventListener('submit', async function(e) {
  e.preventDefault();

  const formData = new FormData(this);
  formData.append('op', '2'); // Operação de login

  try {
    const response = await fetch('/StartBoostV2/app/controllers/AuthController.php', {
      method: 'POST',
      body: formData
    });

    const result = await response.json();

    if (result.flag) {
      // Login bem-sucedido
      Swal.fire({
        icon: 'success',
        title: 'Sucesso!',
        text: result.msg,
        timer: 1500,
        showConfirmButton: false
      }).then(() => {
        // Redirecionar para o dashboard principal
        window.location.href = '/StartBoostV2/app/views/dashboard/dashboard-principal.php';
      });
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Erro',
        text: result.msg || 'Erro no login',
        confirmButtonText: 'OK',
        confirmButtonColor: '#dc3545'
      });
    }
  } catch (error) {
    Swal.fire({
      icon: 'error',
      title: 'Erro',
      text: 'Erro de ligação ao servidor',
      confirmButtonText: 'OK',
      confirmButtonColor: '#dc3545'
    });
  }
});
