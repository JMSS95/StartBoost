
var loginInProgress = false;

$(document).ready(function() {
    $('#loginForm').submit(function(e) {
        e.preventDefault();

        if (loginInProgress) {
            return false;
        }

        loginInProgress = true;

        var email = $('#email').val();
        var password = $('#password').val();
        // Criar FormData
        var dados = new FormData();
        dados.append('op', 2);
        dados.append('username', email);
        dados.append('password', password);
        $.ajax({
            url: '/StartBoostV2/app/controllers/AuthController.php',
            method: "POST",
            data: dados,
            dataType: "json",
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function() {
            },
            success: function(res) {
                loginInProgress = false;
                if (res.flag) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Sucesso!',
                        text: res.msg,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = "/StartBoostV2/public/index.php";
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro!',
                        text: res.msg
                    });
                }
            },
            error: function(xhr, status, error) {
                loginInProgress = false;

                Swal.fire({
                    icon: 'error',
                    title: 'Erro de Conexão!',
                    html: '<strong>Status:</strong> ' + xhr.status + '<br>' +
                          '<strong>Erro:</strong> ' + error + '<br>' +
                          '<pre style="text-align:left; font-size:11px; max-height:200px; overflow:auto;">' +
                          xhr.responseText +
                          '</pre>'
                });
            },
            complete: function() {
            }
        });

        return false;
    });
});
