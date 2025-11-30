<?php

require_once __DIR__ . '/../config/connection.php';

require __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Empresa{

  private $conn; // propriedade privada, vai guardar a connection com a bsa de dados
  private $post; // vai guardar os dados enviados pelo formulério ($_POST) para que todos os metodos da classe possam usar

  public function __construct($conn, $post) { // recebe 2 parametros $conn e $post
    $this->conn = $conn;
    $this->post = $post;
  }

  private function emailContabilista($email, $link){
    $mail = new PHPMailer(true);

    try{

      $mail->isSMTP();
      $mail->Host = 'smtp.gmail.com';
      $mail->SMTPAuth = true;
      $mail->Username = 'jonnhyfalls@gmail.com';
      $mail->Password = 'ialeowlujouwjxqo'; // sem espaos
      $mail->SMTPSecure = 'tls';
      $mail->Port = 587;
      $mail->setFrom('jonnhyfalls@gmail.com', 'Registo Contabilista');
      $mail->addAddress($email);
      $mail->isHTML(true);
      $mail->Subject = 'Convite para registar-se como contabilista';
      $mail->Body = "Olé!<br>Clique no link abaixo para criar a sua conta e associar-se é empresa:<br>";
      $mail->Body .= "<a href='$link'>Registar Contabilista</a>";
      $mail->send();
      return true;

    }catch(Exception $e){
      return false;
    }
  }

  private function emailEmpresa($email, $token){

    $mail = new PHPMailer(true);

    try{

      $mail->isSMTP();
      $mail->Host = 'smtp.gmail.com';
      $mail->SMTPAuth = true;
      $mail->Username = 'jonnhyfalls@gmail.com';
      $mail->Password = 'ialeowlujouwjxqo'; // sem espaos
      $mail->SMTPSecure = 'tls';
      $mail->Port = 587;                      // TLS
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
                      Obrigado por se registar na nossa plataforma.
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

    }catch(Exception $errr){
      return false;
    }

  }

  function gerarToken($size = 32){

    return bin2hex(random_bytes($size));
  }

  function registaEmpresa($post, $files){

    $msg = "";
    $flag = false;

    $password = $post['password'];
    $cpassword = $post['cpassword'];

    if ($password !== $cpassword) {
      echo json_encode(["flag" => false, "msg" => "Passwords no coincidem"]);
      return;
    }

    //hash da pw meti no else pqs
    $pw = password_hash($password, PASSWORD_DEFAULT);

    // Inicia uma transao ( se algo correr mal posso voltar atrés );
    $this->conn -> begin_transaction();

    try{

      $this -> validatudo();

      //Insiro dados sensiveis na tabela users
      $insert =  $this->conn -> prepare("INSERT INTO users (email, password, tipo) VALUES(?, ?, ?);");
      $insert -> bind_param("sss", $this->post['email'], $pw, $this->post['tipo']);
      $insert -> execute();

      $user_id = $insert -> insert_id;  // guarda o id do auto_increment para usar na tabela empresas
      $insert -> close();

      // vou buscar os documentos
      $uploadDir = __DIR__ . "/../../uploads/"; // pasta destino
      $docs = $this -> uploadDocumentos($files, $uploadDir);

      // GERAR TOKEN
      $token = $this -> gerarToken();
      $tokenContabilista = $this -> gerarToken();

      $contabilista_id = 0; // porque o campo nao pode ficar null

      $nao_divida_at = $docs['certidao_nao_divida_at'] ?? '';
      $nao_divida_ss = $docs['certidao_nao_divida_ss'] ?? '';
      $fatura = $docs['fatura_recibo'] ?? '';

      $insert = $this->conn -> prepare("INSERT INTO empresas(user_id, nome_empresa, cae_empresa, morada_empresa, nif_empresa, capital_empresa, nipc_empresa, contacto_empresa, contabilista_empresa, contabilista_id, token_contabilista, certidao_permanente, declaracao_atividade, certidao_nao_divida_at, certidao_nao_divida_ss, fatura_recibo) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);");
      $insert -> bind_param("issssdsissssssss", $user_id, $this->post['nome_empresa'], $this->post['cae_empresa'], $this->post['morada_empresa'], $this->post['nif_empresa'], $this->post['capital_empresa'], $this->post['nipc_empresa'], $this->post['contacto_empresa'], $this->post['contabilista_empresa'], $contabilista_id, $tokenContabilista,$docs['certidao_permanente'],
      $docs['declaracao_atividade'], $nao_divida_at, $nao_divida_ss, $fatura);

      if(!$insert->execute()){
        $this->conn->rollback();
        throw new Exception("Erro ao inserir empresa: " . $insert->error);
      }
      $insert->close();

      $this->conn-> commit();

      // Guardar token do EMPRESA nos users
      $stmtToken = $this->conn->prepare("UPDATE users SET token_confirmacao = ? WHERE id = ?");
      $stmtToken->bind_param("si", $token, $user_id);
      $stmtToken->execute();
      $stmtToken->close();

      // link para o contabilista se registar
      $link = "http://localhost/Login/registoContabilista.php?token=" . $tokenContabilista;


      // ENVIAR EMAIL
      $this -> emailEmpresa($post['email'], $token);
      $this->emailContabilista($this->post['contabilista_empresa'], $link);

      return json_encode(["flag"=>true, "msg"=>"Empresa registada com sucesso! Verifique o seu email."]);


    }catch(Exception $erro){

      $this->conn -> rollback(); // chama o rollback e desfaz todas as alteraées feitas na transao iniciada com $conn -> begin_transaction()

      $msg = "Erro ao  registar: " .$erro ->getMessage();
      error_log($msg); // vai para error_log do PHP

      return json_encode(["flag"=>false, "msg"=>$msg]);
    }


  }

  private function uploadDocumentos($files, $uploadDir){

    if(!is_dir($uploadDir)){ // cria a pasta se no existir

      mkdir($uploadDir, 0777, true);
    }

    $docs = [];

    // Certido permanente
    $docs['certidao_permanente'] = $uploadDir . basename($files['certidao_permanente']['name']); // guarda o nome do ficheiro ( remove diretrios vindos do cliente )
    // $uploadDir . basename($files['certidao_permanente']['name']) concatena o diretrio de destino com o nome do ficheiro, criando o caminho completo onde o ficheiro vai ser guardado.


    // O ficheiro sai de /tmp/php1234.tmp (pasta temporaria de php) EEEE passa a existir em /uploads/certidao_permante.pdf
    move_uploaded_file($files['certidao_permanente']['tmp_name'], $docs['certidao_permanente']); // move o ficheiro do diretorio temporario ( onde el php o guarda )

    // Declarao de atividade
    $docs['declaracao_atividade'] = $uploadDir . basename($files['declaracao_atividade']['name']);
    move_uploaded_file($files['declaracao_atividade']['tmp_name'], $docs['declaracao_atividade']);

    // Certido no dvida AT
    if (!empty($files['certidao_nao_divida_at']['name'])) { // confirma s se o utilizador enviou alguma coisa
      $docs['certidao_nao_divida_at'] = $uploadDir . basename($files['certidao_nao_divida_at']['name']);
      move_uploaded_file($files['certidao_nao_divida_at']['tmp_name'], $docs['certidao_nao_divida_at']);
    }

    // Certido no dvida SS
    if (!empty($files['certidao_nao_divida_ss']['name'])) {
        $docs['certidao_nao_divida_ss'] = $uploadDir . basename($files['certidao_nao_divida_ss']['name']);
        move_uploaded_file($files['certidao_nao_divida_ss']['tmp_name'], $docs['certidao_nao_divida_ss']);
    }

    // Fatura recibo
    if (!empty($files['fatura_recibo']['name'])) {
        $docs['fatura_recibo'] = $uploadDir . basename($files['fatura_recibo']['name']);
        move_uploaded_file($files['fatura_recibo']['tmp_name'], $docs['fatura_recibo']);
    }

    return $docs;

  }

  private function validatudo() {

    // validar el mail
    $stmt = $this->conn->prepare(" SELECT id FROM users WHERE email = ? ");
    $stmt->bind_param("s", $this->post['email']);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) throw new Exception("Erro: Email jé registado, tente novamente. Obrigado !"); // dispara uma exceééo com a mensagem passada

    $stmt->close();

    // validate the nif
    $stmt = $this->conn->prepare("SELECT id FROM empresas WHERE nif_empresa = ?");
    $stmt->bind_param("s", $this->post['nif_empresa']);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) throw new Exception("Erro: NIF jé se encontra registado.\nObrigado !");

    $stmt->close();

    // validação nipc da empresa
    $stmt = $this->conn->prepare("SELECT id FROM empresas WHERE nipc_empresa = ?");
    $stmt->bind_param("s", $this->post['nipc_empresa']);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) throw new Exception("Erro: NIPC jé se encontra registado.\nObrigado !");

    $stmt->close();

    // validar o contacto da empresa
    $stmt = $this->conn->prepare("SELECT id FROM empresas WHERE contacto_empresa = ?");
    $stmt->bind_param("s", $this->post['contacto_empresa']);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) throw new Exception("Erro: Contacto jé se encontra registado.\nObrigado !");

    $stmt->close();
  }

  function login($username, $password){

    global $conn;

    $msg = "";
    $flag = false;

    session_start();

    // Buscar dados do user e da empresa
    $select = $conn -> prepare("SELECT u.id, u.email, u.password, u.tipo, u.confirmado,
                                        e.id as id_empresa, e.nome_empresa, e.contacto_empresa, e.nipc_empresa
                                FROM users u
                                LEFT JOIN empresas e ON u.id = e.user_id
                                WHERE u.email = ? AND u.tipo = 'empresa'");

    $select -> bind_param('s', $username);
    $select -> execute();

    $result = $select -> get_result();

    if($result -> num_rows > 0){

      $row = $result -> fetch_assoc();

      if($row['confirmado'] != 1){
        return json_encode(array("flag"=>false, "msg"=>"Erro! Confirme o seu email antes de aceder ao portal da empresa."));
      }

      if(password_verify($password, $row['password'])){

        // Limpar TODAS as variáveis de sessão antigas (admin, contabilista, consultor, etc)
        session_unset();

        $_SESSION['empresa'] = true;
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['id_empresa'] = $row['id_empresa']; // ID da tabela empresas
        $_SESSION['empresa_id'] = $row['id_empresa']; // Adicionar empresa_id para compatibilidade com dashboards
        $_SESSION['nome'] = $row['nome_empresa']; // Adicionar nome para compatibilidade
        $_SESSION['email_empresa'] = $row['email'];
        $_SESSION['tipo'] = $row['tipo'];
        $_SESSION['nome_empresa'] = $row['nome_empresa'];
        $_SESSION['contacto_empresa'] = $row['contacto_empresa'];
        $_SESSION['nipc_empresa'] = $row['nipc_empresa'];

        return json_encode(array("flag"=>true, "msg"=>"Bem-vindo ".$row['nome_empresa']));

      }else{

        return json_encode(array("flag" => false, "msg" => "Erro! Palavra-passe invélida"));
      }

    }else{

      return json_encode(array("flag" => false, "msg" => "Erro! Empresa néo encontrada!"));
    }
  }  function logout(){
    session_start();
    session_destroy();

    return ("Obrigado!");
  }

  function confirmarEmail($token){

    if(empty($token)){
      return json_encode(["flag"=>false, "msg"=>"Token invélido."]);
    }

    // Procura o utilizador com esse token
    $stmt = $this->conn->prepare("SELECT id, confirmado FROM users WHERE token_confirmacao = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 0){
      return json_encode(["flag"=>false, "msg"=>"Token invélido ou jé usado."]);
    }

    $user = $result->fetch_assoc();

    if($user['confirmado'] == 1){
      return json_encode(["flag"=>false, "msg"=>"Email jé confirmado."]);
    }

    // Atualiza para confirmado
    $stmt = $this->conn->prepare("UPDATE users SET confirmado = 1, token_confirmacao = NULL WHERE id = ?");
    $stmt->bind_param("i", $user['id']);
    $stmt->execute();
    $stmt->close();

    return json_encode(["flag"=>true, "msg"=>"Email confirmado com sucesso! Agora pode fazer login."]);
  }

  function changePassword($userId, $currentPassword, $newPassword){

    try{

      // Verificar password atual
      $query = $this -> conn -> prepare("SELECT password FROM users WHERE id = ?");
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
      $update = $this -> conn -> prepare("UPDATE users SET password = ? WHERE id = ?");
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
