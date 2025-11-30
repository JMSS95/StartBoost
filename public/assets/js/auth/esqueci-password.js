document.getElementById('recoverForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    formData.append('op', '4'); // op=4 para requestPasswordReset

    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Enviando...';

    try {
        const response = await fetch('/StartBoostV2/app/controllers/AuthController.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.flag) {
            Swal.fire({
                icon: 'success',
                title: 'Email Enviado!',
                text: result.msg || 'Se o email existir, receberá um link de recuperação.',
                confirmButtonColor: '#0054a6'
            }).then(() => {
                // Redirecionar para login após 2 segundos
                setTimeout(() => {
                    window.location.href = '/StartBoostV2/app/views/auth/login.php';
                }, 2000);
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: result.msg || 'Erro ao processar pedido de recuperação',
                confirmButtonColor: '#0054a6'
            });
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Erro',
            text: 'Erro de comunicação com o servidor',
            confirmButtonColor: '#0054a6'
        });
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
});
