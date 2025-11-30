document.getElementById('changePasswordForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const newPassword = formData.get('new_password');
    const confirmPassword = formData.get('new_password_confirm');

    if (newPassword !== confirmPassword) {
        Swal.fire({
            icon: 'error',
            title: 'Erro',
            text: 'As passwords não coincidem',
            confirmButtonColor: '#0054a6'
        });
        return;
    }

    formData.append('op', '6'); // op=6 para changePassword

    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Alterando...';

    try {
        const response = await fetch('/StartBoostV2/app/controllers/AuthController.php', {
            method: 'POST',
            body: formData
        });
        const responseText = await response.text();
        const result = JSON.parse(responseText);
        if (result.flag) {
            Swal.fire({
                icon: 'success',
                title: 'Sucesso!',
                text: result.msg || 'Password alterada com sucesso!',
                confirmButtonColor: '#0054a6'
            }).then(() => {
                window.history.back();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: result.msg || 'Erro ao alterar password',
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
