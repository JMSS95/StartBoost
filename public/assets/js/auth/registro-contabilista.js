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

  const formData = new FormData(this);

  try {
    Swal.fire({
      title: 'A registar...',
      html: 'Por favor aguarde',
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading();
      }
    });

    const response = await fetch('../../app/controllers/AuthController.php?action=register-contabilista', {
      method: 'POST',
      body: formData
    });

    const result = await response.json();

    if (result.success) {
      Swal.fire({
        icon: 'success',
        title: 'Sucesso!',
        text: result.message,
        confirmButtonText: 'OK'
      }).then(() => {
        window.location.href = '/StartBoostV2/app/views/auth/login.php';
      });
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Erro',
        text: result.message || 'Erro ao registar contabilista'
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
