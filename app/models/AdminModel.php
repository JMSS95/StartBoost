<?php

require_once __DIR__ . '/../config/connection.php';

require __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

Class Admin {

  function emailAdmin($email, $token){

    $mail = new PHPMailer(true); // criar instancia da class PHPMailer

    try{

      $mail -> isSMTP(); // indica ao php que vou usar SMTP em vez de mail()
      $mail -> Host = 'smtp.gmail.com'; // define o servidor que vai enviar
      $mail->SMTPAuth = true;
      $mail->Username = 'jonnhyfalls@gmail.com';
      $mail->Password = 'ialeowlujouwjxqo'; // sem espaos
      $mail->SMTPSecure = 'tls'; // tipo encriptao
      $mail->Port = 587; // porta de envio
      $mail->setFrom('jonnhyfalls@gmail.com', 'StartBoost - Confirmação de Registo');
      $mail->addAddress($email);
      $mail->isHTML(true);
      $mail->Subject = 'Confirmação de Registo - StartBoost';

      // Template HTML com estilo azul e branco
      $mail->Body = '
      <!DOCTYPE html>
      <html>
      <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
      </head>
      <body style="margin: 0; padding: 0; background-color: #f5f7fb; font-family: Arial, sans-serif;">
        <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f5f7fb; padding: 20px 0;">
          <tr>
            <td align="center">
              <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">

                <!-- Header -->
                <tr>
                  <td style="background: linear-gradient(135deg, #206bc4 0%, #1849a9 100%); padding: 40px 30px; text-align: center;">
                    <h1 style="color: #ffffff; margin: 0; font-size: 28px; font-weight: 600;">StartBoost</h1>
                    <p style="color: #e0e8f5; margin: 10px 0 0 0; font-size: 14px;">Confirmação de Registo</p>
                  </td>
                </tr>

                <!-- Content -->
                <tr>
                  <td style="padding: 40px 30px;">
                    <h2 style="color: #1f2937; margin: 0 0 20px 0; font-size: 20px; font-weight: 600;">Bem-vindo ao StartBoost!</h2>
                    <p style="color: #4b5563; margin: 0 0 20px 0; line-height: 1.6; font-size: 15px;">
                      Obrigado por se registar como <strong>Administrador</strong> na nossa plataforma.
                    </p>
                    <p style="color: #4b5563; margin: 0 0 30px 0; line-height: 1.6; font-size: 15px;">
                      Para ativar a sua conta, clique no botão abaixo:
                    </p>

                    <!-- Button -->
                    <table width="100%" cellpadding="0" cellspacing="0">
                      <tr>
                        <td align="center" style="padding: 0 0 30px 0;">
                          <a href="http://localhost/StartBoostV2/app/views/auth/confirmar-email.php?token=' . $token . '" style="display: inline-block; background: linear-gradient(135deg, #206bc4 0%, #1849a9 100%); color: #ffffff; text-decoration: none; padding: 14px 40px; border-radius: 6px; font-weight: 600; font-size: 15px;">
                            Confirmar Email
                          </a>
                        </td>
                      </tr>
                    </table>

                    <!-- Info -->
                    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f9fafb; border-left: 4px solid #206bc4; padding: 15px; border-radius: 4px;">
                      <tr>
                        <td>
                          <p style="color: #6b7280; margin: 0; font-size: 13px; line-height: 1.5;">
                            <strong style="color: #374151;">Nota:</strong> Se não solicitou este registo, pode ignorar este email.
                          </p>
                        </td>
                      </tr>
                    </table>

                    <p style="color: #6b7280; margin: 25px 0 0 0; font-size: 14px; line-height: 1.6;">
                      Após confirmar o seu email, poderá aceder à plataforma com as suas credenciais.
                    </p>
                  </td>
                </tr>

                <!-- Footer -->
                <tr>
                  <td style="background-color: #f9fafb; padding: 20px 30px; text-align: center; border-top: 1px solid #e5e7eb;">
                    <p style="color: #9ca3af; margin: 0; font-size: 13px;">
                      © ' . date('Y') . ' StartBoost. Todos os direitos reservados.
                    </p>
                  </td>
                </tr>

              </table>
            </td>
          </tr>
        </table>
      </body>
      </html>
      ';

      $mail->send();

      return true;


    } catch(Exception $erro){

      error_log("Erro ao enviar email: " . $mail->ErrorInfo);
      return false;
    }
  }

  function gerarToken($tamanho = 32){ // cria metodo gerar token
                                     //  recebe um parametro(opcional padrao 32)

    return bin2hex(random_bytes($tamanho)); // random_bytes($tamanho) gera aleatrios criptograficamente seguros.

    // bin2hex() converte esses bytes em string hexadecimal duplicando os caracteres
  }

  function registoAdmin($post){

    global $conn;

    $msg = "";
    $flag = false;

    // hash da pw
    $pw = password_hash($post['password'],PASSWORD_DEFAULT);

    //Iniciar transao
    $conn -> begin_transaction();

    try{

      // Validar Email
      $query = $conn -> prepare("SELECT id from users WHERE email = ?");
      $query -> bind_param("s", $post['email']);
      $query -> execute();
      $query -> store_result(); // armazena o resultado do query na memoria

      if($query -> num_rows > 0){

        return json_encode(array("flag"=>false, "msg"=>"Erro: Email jé registado."));
      }

      $query -> close();

      // Validar contacto
      $query = $conn -> prepare("SELECT id from admins WHERE contacto_admin = ?");
      $query -> bind_param("s", $post['contacto_admin']);
      $query -> execute();
      $query -> store_result();

      if($query -> num_rows > 0){

        return json_encode(array("flag"=>false, "msg"=>"Erro: Contacto jé registado."));
      }

      $query -> close();

      // Insiro dados importantes na tabela users
      $insert = $conn -> prepare("INSERT INTO users (email, password, tipo) VALUES(?, ?, ?);");
      $insert -> bind_param("sss", $post['email'], $pw, $post['tpUser']);
      $insert -> execute();

      $user_id = $insert -> insert_id; // guarda o id do auto_increment para usar na tabela admins

      $insert -> close();

      // Inserir Admin
      $insert2 = $conn -> prepare("INSERT INTO admins (user_id, nome_admin, contacto_admin) VALUES (?, ?, ?);");
      $insert2 -> bind_param("iss", $user_id, $post['nome_admin'], $post['contacto_admin']);

      $insert2 -> execute();
      $insert2 -> close();

      $conn -> commit();

      $tokenAdmin = $this -> gerarToken();

      // Guardar o token do admin
      $insertToken = $conn -> prepare("UPDATE users SET token_confirmacao = ? WHERE id = ?");
      $insertToken -> bind_param("si", $tokenAdmin, $user_id);
      $insertToken -> execute();
      $insertToken -> close();

      // Enviar o email
      $this -> emailAdmin($post['email'], $tokenAdmin);

      $flag = true;
      $msg = "Registo efetuado com sucesso ! Verifique o seu email para aceder ao portal administrador.";

    } catch(Exception $erro){

      $conn -> rollback();
      $msg = "Erro ao  registar: " .$erro ->getMessage();
      error_log($msg); // vai para error_log do PHP
      $flag = false;

    }

    return json_encode(array("flag"=>$flag, "msg"=>$msg));
  }

  function login($username, $pw){

    global $conn;

    $msg = "";
    $flag = true;

    session_start();

    $select = $conn -> prepare("SELECT u.id AS user_id, u.email, u.password, u.tipo, u.confirmado, a.nome_admin, a.contacto_admin FROM users u JOIN admins a ON a.user_id = u.id WHERE u.email = ?");

    $select -> bind_param('s', $username);
    $select -> execute();

    $result = $select -> get_result();

    if($result -> num_rows > 0){

      $row = $result -> fetch_assoc();

      if($row['confirmado'] != 1){
        return json_encode(array("flag"=>false, "msg"=>"Erro! Confirme o seu email antes de aceder ao portal administrador."));
      }

      if(password_verify($pw, $row['password'])){

        // Limpar TODAS as variáveis de sessão antigas (contabilista, empresa, consultor, etc)
        session_unset();

        $_SESSION['admin'] = true;
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['email_admin'] = $row['email'];
        $_SESSION['tipo'] = $row['tipo'];
        $_SESSION['nome_admin'] = $row['nome_admin'];
        $_SESSION['contacto_admin'] = $row['contacto_admin'];

        return json_encode(array("flag"=>true, "msg"=>"Bem-vindo ".$row['nome_admin']));


      }else{
        return json_encode(array("flag"=>false, "msg"=>"Erro! Palavra-passe invélida"));
      }


    }else{
      return json_encode(array("flag"=>false, "msg"=>"Erro! Administrador no encontrado!"));
    }
  }

  function logout(){

    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }

    session_unset();
    session_destroy();

    // Redireciona para a página de login
    header('Location: /StartBoostV2/public/auth/login.php');
    exit;

  }

  /**
   * Solicitar recuperação de password
   * Gera token, salva na DB e envia email
   */
  /**
   * Confirmar email com token
   */
  function confirmEmail($token){

    global $conn;

    try{

      // Verificar se o token existe
      $query = $conn -> prepare("SELECT id, confirmado FROM users WHERE token_confirmacao = ?");
      $query -> bind_param("s", $token);
      $query -> execute();
      $result = $query -> get_result();

      if($result -> num_rows === 0){
        return json_encode(array("success"=>false, "flag"=>false, "msg"=>"Token inválido ou expirado."));
      }

      $user = $result -> fetch_assoc();
      $query -> close();

      // Verificar se já está confirmado
      if($user['confirmado'] == 1){
        return json_encode(array("success"=>true, "flag"=>true, "msg"=>"Email já confirmado anteriormente."));
      }

      // Confirmar email e limpar token
      $update = $conn -> prepare("UPDATE users SET confirmado = 1, token_confirmacao = NULL WHERE id = ?");
      $update -> bind_param("i", $user['id']);
      $update -> execute();
      $update -> close();

      return json_encode(array("success"=>true, "flag"=>true, "msg"=>"Email confirmado com sucesso!"));

    } catch(Exception $erro){
      error_log("Erro ao confirmar email: " . $erro -> getMessage());
      return json_encode(array("success"=>false, "flag"=>false, "msg"=>"Erro ao confirmar email."));
    }
  }

  /**
   * Solicitar recuperação de password
   */
  function requestPasswordReset($email){

    global $conn;

    try{

      // Verificar se o email existe
      $query = $conn -> prepare("SELECT id, tipo FROM users WHERE email = ?");
      $query -> bind_param("s", $email);
      $query -> execute();
      $result = $query -> get_result();

      if($result -> num_rows === 0){
        // Por segurança, não revelar se o email existe ou não
        return json_encode(array("flag"=>true, "msg"=>"Se o email existir, receberá um link de recuperação."));
      }

      $user = $result -> fetch_assoc();
      $query -> close();

      // Gerar token único
      $token = $this -> gerarToken(32);
      $expiry = date('Y-m-d H:i:s', strtotime('+1 hour')); // Token válido por 1 hora

      // Salvar token na base de dados
      $update = $conn -> prepare("UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE id = ?");
      $update -> bind_param("ssi", $token, $expiry, $user['id']);
      $update -> execute();
      $update -> close();

      // Enviar email com link de recuperação
      $this -> enviarEmailRecuperacao($email, $token);

      return json_encode(array("flag"=>true, "msg"=>"Se o email existir, receberá um link de recuperação."));

    } catch(Exception $erro){
      error_log("Erro ao solicitar recuperação: " . $erro -> getMessage());
      return json_encode(array("flag"=>false, "msg"=>"Erro ao processar pedido de recuperação."));
    }
  }

  function enviarEmailRecuperacao($email, $token){

    $mail = new PHPMailer(true);

    try{

      $mail -> isSMTP();
      $mail -> Host = 'smtp.gmail.com';
      $mail -> SMTPAuth = true;
      $mail -> Username = 'jonnhyfalls@gmail.com';
      $mail -> Password = 'ialeowlujouwjxqo';
      $mail -> SMTPSecure = 'tls';
      $mail -> Port = 587;
      $mail -> setFrom('jonnhyfalls@gmail.com', 'StartBoost - Recuperação de Password');
      $mail -> addAddress($email);
      $mail -> isHTML(true);
      $mail -> Subject = 'Recuperação de Password - StartBoost';

      // Template HTML com estilo azul e branco
      $mail -> Body = '
      <!DOCTYPE html>
      <html>
      <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
      </head>
      <body style="margin: 0; padding: 0; background-color: #f5f7fb; font-family: Arial, sans-serif;">
        <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f5f7fb; padding: 20px 0;">
          <tr>
            <td align="center">
              <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">

                <!-- Header -->
                <tr>
                  <td style="background: linear-gradient(135deg, #206bc4 0%, #1849a9 100%); padding: 40px 30px; text-align: center;">
                    <h1 style="color: #ffffff; margin: 0; font-size: 28px; font-weight: 600;">StartBoost</h1>
                    <p style="color: #e0e8f5; margin: 10px 0 0 0; font-size: 14px;">Recuperação de Password</p>
                  </td>
                </tr>

                <!-- Content -->
                <tr>
                  <td style="padding: 40px 30px;">
                    <h2 style="color: #1f2937; margin: 0 0 20px 0; font-size: 20px; font-weight: 600;">Olá!</h2>
                    <p style="color: #4b5563; margin: 0 0 20px 0; line-height: 1.6; font-size: 15px;">
                      Recebemos um pedido para redefinir a sua password.
                    </p>
                    <p style="color: #4b5563; margin: 0 0 30px 0; line-height: 1.6; font-size: 15px;">
                      Clique no botão abaixo para criar uma nova password:
                    </p>

                    <!-- Button -->
                    <table width="100%" cellpadding="0" cellspacing="0">
                      <tr>
                        <td align="center" style="padding: 0 0 30px 0;">
                          <a href="http://localhost/StartBoostV2/app/views/auth/reset-password.php?token=' . $token . '" style="display: inline-block; background: linear-gradient(135deg, #206bc4 0%, #1849a9 100%); color: #ffffff; text-decoration: none; padding: 14px 40px; border-radius: 6px; font-weight: 600; font-size: 15px;">
                            Redefinir Password
                          </a>
                        </td>
                      </tr>
                    </table>

                    <!-- Info -->
                    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f9fafb; border-left: 4px solid #206bc4; padding: 15px; border-radius: 4px;">
                      <tr>
                        <td>
                          <p style="color: #6b7280; margin: 0; font-size: 13px; line-height: 1.5;">
                            <strong style="color: #374151;">Nota:</strong> Este link é válido por 1 hora.
                          </p>
                        </td>
                      </tr>
                    </table>

                    <p style="color: #6b7280; margin: 25px 0 0 0; font-size: 14px; line-height: 1.6;">
                      Se não solicitou esta recuperação, pode ignorar este email com segurança.
                    </p>
                  </td>
                </tr>

                <!-- Footer -->
                <tr>
                  <td style="background-color: #f9fafb; padding: 20px 30px; text-align: center; border-top: 1px solid #e5e7eb;">
                    <p style="color: #9ca3af; margin: 0; font-size: 13px;">
                      © ' . date('Y') . ' StartBoost. Todos os direitos reservados.
                    </p>
                  </td>
                </tr>

              </table>
            </td>
          </tr>
        </table>
      </body>
      </html>
      ';

      $mail -> send();

      return true;

    } catch(Exception $erro){
      error_log("Erro ao enviar email de recuperação: " . $mail -> ErrorInfo);
      return false;
    }
  }

  function resetPasswordWithToken($token, $newPassword){

    global $conn;

    try{

      // Verificar se o token existe e é válido
      $query = $conn -> prepare("SELECT id, reset_token_expiry FROM users WHERE reset_token = ?");
      $query -> bind_param("s", $token);
      $query -> execute();
      $result = $query -> get_result();

      if($result -> num_rows === 0){
        return json_encode(array("flag"=>false, "msg"=>"Token inválido."));
      }

      $user = $result -> fetch_assoc();
      $query -> close();

      // Verificar se o token expirou
      $now = date('Y-m-d H:i:s');
      if($now > $user['reset_token_expiry']){
        return json_encode(array("flag"=>false, "msg"=>"Token expirado. Solicite uma nova recuperação."));
      }

      // Hash da nova password
      $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

      // Atualizar password e limpar token
      $update = $conn -> prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE id = ?");
      $update -> bind_param("si", $hashedPassword, $user['id']);
      $update -> execute();
      $update -> close();

      return json_encode(array("flag"=>true, "msg"=>"Password redefinida com sucesso!"));

    } catch(Exception $erro){
      error_log("Erro ao redefinir password: " . $erro -> getMessage());
      return json_encode(array("flag"=>false, "msg"=>"Erro ao redefinir password."));
    }
  }

  function changePassword($userId, $currentPassword, $newPassword){

    global $conn;

    try{

      // Verificar password atual
      $query = $conn -> prepare("SELECT password FROM users WHERE id = ?");
      $query -> bind_param("i", $userId);
      $query -> execute();
      $result = $query -> get_result();

      if($result -> num_rows === 0){
        return json_encode(array("flag"=>false, "msg"=>"Utilizador não encontrado."));
      }

      $user = $result -> fetch_assoc();
      $query -> close();

      // Verificar se a password atual está correta
      if(!password_verify($currentPassword, $user['password'])){
        return json_encode(array("flag"=>false, "msg"=>"Password atual incorreta."));
      }

      // Hash da nova password
      $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

      // Atualizar password
      $update = $conn -> prepare("UPDATE users SET password = ? WHERE id = ?");
      $update -> bind_param("si", $hashedPassword, $userId);
      $update -> execute();
      $update -> close();

      return json_encode(array("flag"=>true, "msg"=>"Password alterada com sucesso!"));

    } catch(Exception $erro){
      error_log("Erro ao alterar password: " . $erro -> getMessage());
      return json_encode(array("flag"=>false, "msg"=>"Erro ao alterar password."));
    }
  }
}

?>
