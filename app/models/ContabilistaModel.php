<?php

require_once __DIR__ . '/../config/connection.php';

require __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

Class Contabilista{

  function emailContabilista($email, $token){

    $mail = new PHPMailer(true); // criar instancia da class PHPMailer
                                // Parametro true ativa o modo exceées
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
                      Obrigado por se registar como <strong>Contabilista</strong> na nossa plataforma.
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

    }catch(Exception $erro){
      return false;
    }
  }

  function gerarToken($size = 32){ //  recebe um parametro(opcional padrao 32)

    return bin2hex(random_bytes($size)); // random_bytes($size) gera aleatrios criptograficamente seguros.

    // bin2hex() converte esses bytes em string hexadecimal duplicando os caracteres
  }

  function registoConta($post){

    global $conn;

    $msg = "";
    $flag = false;

    try{

      // Validar passwords
      if(empty($post['password']) || $post['password'] !== $post['password_confirm']){
        return json_encode(["flag"=>false, "msg"=>"As passwords não coincidem."]);
      }

      // Validar Email
      $stmt = $conn -> prepare("SELECT id FROM users WHERE email = ?");
      $stmt -> bind_param("s", $post['email']);
      $stmt -> execute();
      $stmt -> store_result();

      if($stmt -> num_rows > 0){
        $stmt -> close();
        return json_encode(["flag"=>false, "msg"=>"Email já registado."]);
      }
      $stmt -> close();

      // Validar NIF
      $stmt = $conn -> prepare("SELECT id FROM contabilistas WHERE nif_contabilista = ?");
      $stmt -> bind_param("s", $post['nif_contabilista']);
      $stmt -> execute();
      $stmt -> store_result();

      if($stmt -> num_rows > 0){
        $stmt -> close();
        return json_encode(["flag"=>false, "msg"=>"NIF já registado."]);
      }
      $stmt -> close();

      // Validar Nº OCC
      $stmt = $conn -> prepare("SELECT id FROM contabilistas WHERE num_occ = ?");
      $stmt -> bind_param("s", $post['num_occ']);
      $stmt -> execute();
      $stmt -> store_result();

      if($stmt -> num_rows > 0){
        $stmt -> close();
        return json_encode(["flag"=>false, "msg"=>"Nº OCC já registado."]);
      }
      $stmt -> close();

      // Hash da password
      $pw = password_hash($post['password'], PASSWORD_DEFAULT);

      // Iniciar transação
      $conn -> begin_transaction();

      // Inserir em users (confirmado = 0, precisa confirmar email)
      $stmt = $conn -> prepare("INSERT INTO users (email, password, tipo, confirmado) VALUES (?, ?, 'contabilista', 0)");
      $stmt -> bind_param("ss", $post['email'], $pw);
      $stmt -> execute();
      $user_id = $stmt -> insert_id;
      $stmt -> close();

      // Inserir contabilista
      $stmt = $conn -> prepare("INSERT INTO contabilistas (user_id, nome_contabilista, nif_contabilista, num_occ, contacto_contabilista) VALUES (?, ?, ?, ?, ?)");
      $stmt -> bind_param("issss", $user_id, $post['nome_contabilista'], $post['nif_contabilista'], $post['num_occ'], $post['contacto_contabilista']);
      $stmt -> execute();
      $stmt -> close();

      // Gerar token de confirmação
      $token = $this -> gerarToken();

      // Guardar token
      $stmt = $conn -> prepare("UPDATE users SET token_confirmacao = ? WHERE id = ?");
      $stmt -> bind_param("si", $token, $user_id);
      $stmt -> execute();
      $stmt -> close();

      $conn -> commit();

      // Enviar email de confirmação
      $this -> emailContabilista($post['email'], $token);

      $flag = true;
      $msg = "Registo efetuado com sucesso! Verifique o seu email para confirmar.";

    }catch(Exception $erro){
      if($conn){
        $conn -> rollback();
      }
      $msg = "Erro ao registar: " . $erro -> getMessage();
      $flag = false;
    }

    return json_encode(array("flag"=>$flag, "msg"=>$msg));
  }

  function login($username, $pw) {
    global $conn;

    session_start();

    // Buscar usuério + contabilista (empresa é opcional)
    $query = $conn->prepare("
        SELECT
            u.id AS user_id, u.email, u.password, u.tipo, u.confirmado,
            c.id AS contabilista_id, c.nome_contabilista, c.nif_contabilista, c.num_occ, c.contacto_contabilista
        FROM users u
        INNER JOIN contabilistas c ON c.user_id = u.id
        WHERE u.email = ?
        LIMIT 1
    ");

    $query->bind_param("s", $username);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows === 0) {
        return json_encode(["flag" => false, "msg" => "Erro! Utilizador no encontrado."]);
    }

    $row = $result->fetch_assoc();

    if ($row['confirmado'] != 1) {
        return json_encode(["flag" => false, "msg" => "Erro! Confirme o seu email antes de entrar."]);
    }

    if (!password_verify($pw, $row['password'])) {
        return json_encode(["flag" => false, "msg" => "Erro! Palavra-passe invélida."]);
    }

    // Limpar TODAS as variáveis de sessão antigas (admin, empresa, consultor, etc)
    session_unset();

    // Criar sessão (sem empresa - será selecionada depois)
    $_SESSION['contabilista'] = true;
    $_SESSION['contabilista_id'] = $row['contabilista_id'];
    $_SESSION['user_id'] = $row['user_id'];
    $_SESSION['email'] = $row['email'];
    $_SESSION['tipo'] = $row['tipo'];
    $_SESSION['nome_contabilista'] = $row['nome_contabilista'];
    $_SESSION['nif_contabilista'] = $row['nif_contabilista'];
    $_SESSION['num_occ'] = $row['num_occ'];
    $_SESSION['contacto_contabilista'] = $row['contacto_contabilista'];
    $_SESSION['foto'] = "assets/img/perfil_contabilista.png";

    return json_encode(["flag" => true, "msg" => "Bem-vindo ".$row['nome_contabilista']]);
  }

  function logout(){

    session_start();
    session_destroy();

    return("Obrigado!");

  }

  function confirmarEmail($token){

    global $conn;

    if(empty($token)){
      return json_encode(["flag"=>false, "msg"=>"Token invélido."]);
    }

    // 1. Encontrar a empresa pelo token
    $stmt = $conn->prepare("SELECT id AS empresa_id, contabilista_empresa FROM empresas WHERE token_contabilista = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 0){
      return json_encode(["flag"=>false, "msg"=>"Token invélido ou jé usado."]);
    }

    $empresa = $result->fetch_assoc();
    $empresa_id = $empresa['empresa_id'];
    $email_contabilista = $empresa['contabilista_empresa'];

    // 2. Encontrar o contabilista pelo email
    $stmt = $conn->prepare("SELECT u.id AS user_id, c.id AS contabilista_id FROM users u
                            JOIN contabilistas c ON c.user_id = u.id
                            WHERE u.email = ?");
    $stmt->bind_param("s", $email_contabilista);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 0){
      return json_encode(["flag"=>false, "msg"=>"Erro: contabilista no encontrado na base de dados."]);
    }

    $contabilista = $result->fetch_assoc();
    $contabilista_id = $contabilista['contabilista_id'];
    $user_id = $contabilista['user_id'];

    // 3. Confirmar o contabilista
    $stmt = $conn->prepare("UPDATE users SET confirmado = 1 WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();

    // 4. Associar contabilista é empresa (se ainda no estiver associado)
    $stmt = $conn->prepare("INSERT IGNORE INTO contabilistas_empresas (contabilista_id, empresa_id, data_associacao) VALUES (?, ?, NOW())");
    $stmt->bind_param("ii", $contabilista_id, $empresa_id);
    $stmt->execute();
    $stmt->close();

    // 5. Limpar token para no permitir reuso
    $stmt = $conn->prepare("UPDATE empresas SET token_contabilista = NULL WHERE id = ?");
    $stmt->bind_param("i", $empresa_id);
    $stmt->execute();
    $stmt->close();

    return json_encode(["flag"=>true, "msg"=>"Contabilista confirmado e associado é empresa com sucesso!"]);
  }

  function registoPorToken($token, $post){

    global $conn;

    if(empty($token)){
      return json_encode(["flag"=>false, "msg"=>"Token invélido."]);
    }

    // Procurar empresa associada ao token
    $stmt = $conn->prepare("SELECT id FROM empresas WHERE token_contabilista = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows == 0){
      return json_encode(["flag"=>false, "msg"=>"Token invélido ou expirado."]);
    }

    $stmt->bind_result($empresa_id);
    $stmt->fetch();
    $stmt->close();

    // Validar passwords
    if($post['password'] !== $post['cpassword']){
      return json_encode(["flag"=>false, "msg"=>"Passwords no coincidem."]);
    }

    $pw_hash = password_hash($post['password'], PASSWORD_DEFAULT);

    $conn->begin_transaction();

    try{
      // criar user
      $stmt = $conn->prepare("INSERT INTO users (email, password, tipo) VALUES (?, ?, 'contabilista')");
      $stmt->bind_param("ss", $post['email'], $pw_hash);
      $stmt->execute();
      $user_id = $stmt->insert_id;
      $stmt->close();

      // criar contabilista
      $stmt = $conn->prepare("INSERT INTO contabilistas (user_id, nome_contabilista, nif_contabilista, num_occ, contacto_contabilista) VALUES (?,?,?,?,?)");
      $stmt->bind_param("issss", $user_id, $post['nome'], $post['nif'], $post['num_occ'], $post['contacto']);
      $stmt->execute();
      $contabilista_id = $stmt->insert_id;
      $stmt->close();

      // atualizar contabilista_id na tabela empresas
      $stmt = $conn->prepare("UPDATE empresas SET contabilista_id = ? WHERE id = ?");
      $stmt->bind_param("ii", $contabilista_id, $empresa_id);
      $stmt->execute();
      $stmt->close();

      // associar empresa <-> contabilista apenas se no existir
      $stmt = $conn->prepare("SELECT id FROM contabilistas_empresas WHERE contabilista_id = ? AND empresa_id = ?");
      $stmt->bind_param("ii", $contabilista_id, $empresa_id);
      $stmt->execute();
      $stmt->store_result();
      $exists = $stmt->num_rows > 0;
      $stmt->close();

      if(!$exists){
        $stmt = $conn->prepare("INSERT INTO contabilistas_empresas (contabilista_id, empresa_id) VALUES (?,?)");
        $stmt->bind_param("ii", $contabilista_id, $empresa_id);
        $stmt->execute();
        $stmt->close();
      }

      // remover token para que no possa ser reutilizado
      $stmt = $conn->prepare("UPDATE empresas SET token_contabilista = NULL WHERE id = ?");
      $stmt->bind_param("i", $empresa_id);
      $stmt->execute();
      $stmt->close();

      $conn->commit();

      return json_encode(["flag"=>true, "msg"=>"Contabilista registado com sucesso e associado é empresa."]);

    }catch(Exception $e){
      $conn->rollback();
      return json_encode(["flag"=>false, "msg"=>"Erro ao registar: ".$e->getMessage()]);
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
      return json_encode(array("flag"=>false, "msg"=>"Erro ao alterar password."));
    }
  }
}

?>
