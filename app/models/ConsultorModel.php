<?php

require_once __DIR__ . '/../config/connection.php';

require __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

Class Consultor {

    function emailConsultor($email, $token){

        $mail = new PHPMailer(true); // criar instancia da class PHPMailer e Parametro true ativa o modo exceées

        try{

            $mail -> isSMTP(); // indica ao php que vou usar SMTP em vez de mail()
            $mail -> Host = 'smtp.gmail.com'; // define o servidor que vai enviar
            $mail -> SMTPAuth = true;
            $mail -> Username = 'jonnhyfalls@gmail.com';
            $mail -> Password = 'ialeowlujouwjxqo';
            $mail -> SMTPSecure = 'tls'; // tipo encriptao
            $mail -> Port = 587;
            $mail -> setFrom('jonnhyfalls@gmail.com', 'StartBoost - Confirmação de Registo');
            $mail -> addAddress($email);
            $mail -> isHTML(true);
            $mail -> Subject = 'Confirmação de Registo - StartBoost';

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
                          <p style="color: #e0e8f5; margin: 10px 0 0 0; font-size: 14px;">Confirmação de Registo</p>
                        </td>
                      </tr>

                      <!-- Content -->
                      <tr>
                        <td style="padding: 40px 30px;">
                          <h2 style="color: #1f2937; margin: 0 0 20px 0; font-size: 20px; font-weight: 600;">Bem-vindo ao StartBoost!</h2>
                          <p style="color: #4b5563; margin: 0 0 20px 0; line-height: 1.6; font-size: 15px;">
                            Obrigado por se registar como <strong>Consultor</strong> na nossa plataforma.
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

            $mail -> send();

            return true;

        }catch(Exception $erro){
            return false;
        }
    }

    function gerarToken($tamanho = 32){

        return bin2hex(random_bytes($tamanho));
    }

    function registoConsultor($post){

        global $conn;

        $msg = "";
        $flag = false;

        // hash da pw
        $pw = password_hash($post['password'],PASSWORD_DEFAULT);

        // Iniciar Transao
        $conn -> begin_transaction();

        try{

            // Validar Email
            $sql = $conn -> prepare("SELECT id from users WHERE email = ?");
            $sql -> bind_param("s", $post['email']);
            $sql -> execute();
            $sql -> store_result(); // le guarda o resultrado da query

            if($sql -> num_rows > 0){

                return json_encode(array("flag" => false, "msg" => "Erro: Email indicado jé existe"));
            }

            $sql -> close();

            // Validar NIF
            $query = $conn -> prepare("SELECT id from consultores WHERE nif_consultor = ?");
            $query -> bind_param("s", $post['nif']);
            $query -> execute();
            $query -> store_result();

            if($query -> num_rows > 0){

                return json_encode(array("flag" => false, "msg" => "Erro: NIF indicado jé existe"));
            }

            $query -> close();

            // Validar contacto
            $validar = $conn -> prepare("SELECT id from consultores WHERE contacto_consultor = ?");
            $validar -> bind_param("s", $post['contacto_consultor']);
            $validar -> execute();
            $validar -> store_result();

            if($validar -> num_rows > 0){

                return json_encode(array("flag" => false, "msg" => "Erro: Contacto jé se encontra registado"));
            }

            $validar -> close();

            // Insiro os dados mais sensiveis na tabela users
            $insert = $conn -> prepare("INSERT INTO users(email, password, tipo) VALUES (?, ?, ? );");
            $insert -> bind_param("sss", $post['email'], $pw, $post['tpUser']);
            $insert -> execute();

            $user_id = $insert -> insert_id; // guarda o ultimo id de users
            $insert -> close();


            // Inserir o consultor
            $insert2 = $conn -> prepare("INSERT INTO consultores(user_id, nome_consultor, contacto_consultor, dt_nascimento, nif_consultor, tp_consultor, morada_consultor) VALUES(?, ?, ?, ?, ?, ?, ?);");
            $insert2 -> bind_param("issssss", $user_id, $post['nome_consultor'],$post['contacto_consultor'] , $post['dt_nascimento'], $post['nif_consultor'], $post['tpconsultor'], $post['morada_consultor']);
            $insert2 -> execute();
            $insert2 -> close();

            $conn -> commit();

            $token = $this -> gerarToken();

            // Guardar o token do consultor
            $insertToken = $conn -> prepare("UPDATE users SET token_confirmacao = ? WHERE id = ?");
            $insertToken -> bind_param("si", $token, $user_id);
            $insertToken -> execute();
            $insertToken -> close();

            // Enviar email de confirmao
            $this -> emailConsultor($post['email'], $token);

            $flag = true;
            $msg = "Registo efetuado com sucesso, " . $post['nome_consultor'] . "! Verifique o email para confirmar o registo.";

        }catch(Exception $erro){

            $conn -> rollback();
            $msg = "Erro ao registar: " .$erro -> getMessage();
            error_log($msg); // dispara o error_log do php
            $flag = false;
        }
        return json_encode(array("flag" => $flag, "msg" => $msg));
    }

    function login($username, $pw){

        global $conn;

        $msg = "";
        $flag = true;

        session_start();

        $query = $conn -> prepare("SELECT u.id AS user_id, u.email, u.password, u.confirmado, c.nome_consultor, c.contacto_consultor, c.dt_nascimento, c.nif_consultor, c.tp_consultor, c.morada_consultor FROM users u JOIN consultores c ON c.user_id = u.id WHERE u.email = ?");
        $query -> bind_param("s", $username);
        $query -> execute();

        $result = $query -> get_result();

        if($result -> num_rows > 0){

            $row = $result -> fetch_assoc();

            if($row['confirmado'] !== 1){

                return json_encode(array("flag" => false, "msg" => "Erro! Confirme o seu email antes de aceder ao portal consultor."));
            }

            if(password_verify($pw, $row['password'])){

                // Limpar TODAS as variáveis de sessão antigas (admin, contabilista, empresa, etc)
                session_unset();

                // Definir variáveis da sessão
                $_SESSION['consultor'] = true;
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['email_consultor'] = $row['email'];
                $_SESSION['tipo'] = 'consultor'; // Tipo de utilizador (para sidebars e menus)
                $_SESSION['tp_consultor'] = $row['tp_consultor']; // Tipo específico do consultor (Legal, Marketing, etc)
                $_SESSION['nome'] = $row['nome_consultor']; // Para compatibilidade com outras páginas
                $_SESSION['nome_consultor'] = $row['nome_consultor'];
                $_SESSION['contacto_consultor'] = $row['contacto_consultor'];
                $_SESSION['dt_consultor'] = $row['dt_nascimento'];
                $_SESSION['nif_consultor'] = $row['nif_consultor'];
                $_SESSION['morada_consultor'] = $row['morada_consultor'];

                return json_encode(array("flag" => true, "msg" => "Login efetuado com sucesso, ". $row['nome_consultor'] . "!"));
            }else{

                return json_encode(array("flag"=>false, "msg"=>"Erro! Palavra-passe invélida"));
            }
        }else{

            return json_encode(array("flag"=>false, "msg"=>"Erro! Consultor no encontrado!"));
        }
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

        // Procura o consultor com esse token
        $stmt = $conn->prepare("SELECT u.id, u.confirmado, c.nome_consultor FROM users u JOIN consultores c ON c.user_id = u.id WHERE u.token_confirmacao = ?");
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

        // Remove o token
        $stmt = $conn->prepare("UPDATE users SET confirmado = 1, token_confirmacao = NULL WHERE id = ?");
        $stmt->bind_param("i", $user['id']);
        $stmt->execute();
        $stmt->close();

        return json_encode(["flag"=>true, "msg"=>"Email do consultor " . $user['nome_consultor'] . " confirmado com sucesso! Agora pode fazer login."]);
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
