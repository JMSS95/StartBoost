<?php

ob_start();

// Configurar error reporting para logar mas não mostrar
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);

// Garantir que estamos a enviar JSON
header('Content-Type: application/json; charset=utf-8');

// Error handler que captura erros e retorna JSON
set_error_handler(function($errno, $errstr, $errfile, $errline){
    error_log("AuthController Error: [$errno] $errstr in $errfile:$errline");
    ob_clean();
    echo json_encode([
        "success" => false,
        "flag" => false,
        "msg" => "Ocorreu um erro no sistema. Por favor, tente novamente."
    ]);
    exit;
});

try {
    require_once __DIR__ . '/../config/connection.php';
} catch (Exception $e) {
    ob_clean();
    echo json_encode(["success" => false, "message" => "Erro de conexão: " . $e->getMessage()]);
    exit;
}

// Função helper para registrar logs
function registrarLog($conn, $user_id, $empresa_id, $acao, $descricao, $tipo) {
    try {
        $stmt = $conn->prepare("INSERT INTO system_logs (user_id, empresa_id, acao, descricao, tipo, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
        $stmt->bind_param("iisssss", $user_id, $empresa_id, $acao, $descricao, $tipo, $ip, $user_agent);
        $stmt->execute();
        $stmt->close();
    } catch (Exception $e) {
        error_log("Erro ao registrar log: " . $e->getMessage());
    }
}

$op = $_POST['op'] ?? $_GET['op'] ?? null;
$action = $_POST['action'] ?? $_GET['action'] ?? null;

if(!$op && !$action){
    ob_clean();
    echo json_encode(["success" => false, "message" => "Parâmetro 'op' ou 'action' não fornecido"]);
    exit;
}

// REGISTOS
if($action){
    switch($action){
        case 'register-empresa':
            require_once __DIR__ . '/../models/EmpresaModel.php';
            $_POST['tipo'] = 'empresa'; // Garantir que o tipo está definido
            $empresa = new Empresa($conn, $_POST);
            $res = $empresa -> registaEmpresa($_POST, $_FILES);
            $registerData = json_decode($res, true);

            if($registerData && isset($registerData['flag']) && $registerData['flag']){
                // Obter user_id recém criado
                $email = $_POST['email'] ?? 'unknown';
                $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                $user_id = ($result->num_rows > 0) ? $result->fetch_assoc()['id'] : null;
                $stmt->close();

                registrarLog($conn, $user_id, null, 'Registo', "Novo registo de empresa: $email", 'registro');
            } else {
                $email = $_POST['email'] ?? 'unknown';
                registrarLog($conn, null, null, 'Registo Falhado', "Tentativa de registo de empresa falhada: $email", 'error');
            }

            ob_clean();
            echo $res;
            exit;

        case 'register-contabilista':
            require_once __DIR__ . '/../models/ContabilistaModel.php';
            $_POST['tpUser'] = 'contabilista'; // Garantir que o tipo está definido
            $contabilista = new Contabilista();
            $res = $contabilista -> registoConta($_POST);
            $registerData = json_decode($res, true);

            if($registerData && isset($registerData['flag']) && $registerData['flag']){
                $email = $_POST['email'] ?? 'unknown';
                $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                $user_id = ($result->num_rows > 0) ? $result->fetch_assoc()['id'] : null;
                $stmt->close();

                registrarLog($conn, $user_id, null, 'Registo', "Novo registo de contabilista: $email", 'registro');
            } else {
                $email = $_POST['email'] ?? 'unknown';
                registrarLog($conn, null, null, 'Registo Falhado', "Tentativa de registo de contabilista falhada: $email", 'error');
            }

            ob_clean();
            echo $res;
            exit;

        case 'register-consultor':
            require_once __DIR__ . '/../models/ConsultorModel.php';
            $_POST['tpUser'] = 'consultor'; // Garantir que o tipo está definido
            $consultor = new Consultor();
            $res = $consultor -> registoConsultor($_POST);
            $registerData = json_decode($res, true);

            if($registerData && isset($registerData['flag']) && $registerData['flag']){
                $email = $_POST['email'] ?? 'unknown';
                $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                $user_id = ($result->num_rows > 0) ? $result->fetch_assoc()['id'] : null;
                $stmt->close();

                registrarLog($conn, $user_id, null, 'Registo', "Novo registo de consultor: $email", 'registro');
            } else {
                $email = $_POST['email'] ?? 'unknown';
                registrarLog($conn, null, null, 'Registo Falhado', "Tentativa de registo de consultor falhada: $email", 'error');
            }

            ob_clean();
            echo $res;
            exit;

        case 'register-admin':
            require_once __DIR__ . '/../models/AdminModel.php';
            $_POST['tpUser'] = 'admin'; // Garantir que o tipo está definido
            $admin = new Admin();
            $res = $admin -> registoAdmin($_POST);
            $registerData = json_decode($res, true);

            if($registerData && isset($registerData['flag']) && $registerData['flag']){
                $email = $_POST['email'] ?? 'unknown';
                $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                $user_id = ($result->num_rows > 0) ? $result->fetch_assoc()['id'] : null;
                $stmt->close();

                registrarLog($conn, $user_id, null, 'Registo', "Novo registo de admin: $email", 'registro');
            } else {
                $email = $_POST['email'] ?? 'unknown';
                registrarLog($conn, null, null, 'Registo Falhado', "Tentativa de registo de admin falhada: $email", 'error');
            }

            ob_clean();
            echo $res;
            exit;

        case 'confirm-email':
            $token = $_GET['token'] ?? '';

            if(empty($token)){
                registrarLog($conn, null, null, 'Confirmação Email Falhada', "Token vazio na confirmação de email", 'error');
                ob_clean();
                echo json_encode(["success" => false, "message" => "Token inválido"]);
                exit;
            }

            require_once __DIR__ . '/../models/AdminModel.php';
            $model = new Admin();
            $res = $model->confirmEmail($token);
            $confirmData = json_decode($res, true);

            if($confirmData && $confirmData['success']){
                // Tentar obter user_id do token
                $stmt = $conn->prepare("SELECT user_id FROM email_confirmations WHERE token = ? LIMIT 1");
                $stmt->bind_param("s", $token);
                $stmt->execute();
                $result = $stmt->get_result();
                $user_id = ($result->num_rows > 0) ? $result->fetch_assoc()['user_id'] : null;
                $stmt->close();

                registrarLog($conn, $user_id, null, 'Confirmação Email', "Email confirmado com sucesso", 'info');
            } else {
                registrarLog($conn, null, null, 'Confirmação Email Falhada', "Token inválido ou expirado: $token", 'error');
            }

            ob_clean();
            echo $res;
            exit;

        default:
            ob_clean();
            echo json_encode(["success" => false, "message" => "Ação inválida"]);
            exit;
    }
}

// LOGOUT
if($op == 3){
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Registrar log de logout
    if(isset($_SESSION['user_id'])){
        $user_id = $_SESSION['user_id'];
        $empresa_id = $_SESSION['empresa_id'] ?? null;
        $tipo_user = $_SESSION['tipo'] ?? 'unknown';
        registrarLog($conn, $user_id, $empresa_id, 'Logout', "Logout do utilizador tipo: $tipo_user", 'logout');
    }

    session_unset();
    session_destroy();

    // Redireciona para a página de login
    header('Location: /StartBoostV2/app/views/auth/login.php');
    exit;
}

// RECUPERAR PASSWORD
if($op == 4){
    $email = $_POST['email'] ?? '';

    if(empty($email)){
        ob_clean();
        echo json_encode(["success" => false, "message" => "Email é obrigatório"]);
        exit;
    }

    require_once __DIR__ . '/../models/AdminModel.php';
    $admin = new Admin();
    $res = $admin->requestPasswordReset($email);
    $resetData = json_decode($res, true);

    if($resetData && isset($resetData['flag']) && $resetData['flag']){
        // Obter user_id pelo email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_id = ($result->num_rows > 0) ? $result->fetch_assoc()['id'] : null;
        $stmt->close();

        registrarLog($conn, $user_id, null, 'Recuperação Password', "Solicitação de recuperação de password para: $email", 'info');
    } else {
        registrarLog($conn, null, null, 'Recuperação Password Falhada', "Tentativa de recuperação de password para email inexistente: $email", 'error');
    }

    ob_clean();
    echo $res;
    exit;
}

// REDEFINIR PASSWORD COM TOKEN
if($op == 5){
    $token = $_POST['token'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';

    if(empty($token) || empty($newPassword)){
        ob_clean();
        echo json_encode(["success" => false, "message" => "Token e nova password são obrigatórios"]);
        exit;
    }

    require_once __DIR__ . '/../models/AdminModel.php';
    $admin = new Admin();
    $res = $admin->resetPasswordWithToken($token, $newPassword);
    $resetData = json_decode($res, true);

    if($resetData && isset($resetData['flag']) && $resetData['flag']){
        // Obter user_id do token
        $stmt = $conn->prepare("SELECT user_id FROM password_resets WHERE token = ? LIMIT 1");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_id = ($result->num_rows > 0) ? $result->fetch_assoc()['user_id'] : null;
        $stmt->close();

        registrarLog($conn, $user_id, null, 'Password Redefinida', "Password redefinida com sucesso através de token", 'info');
    } else {
        registrarLog($conn, null, null, 'Reset Password Falhado', "Tentativa de reset de password com token inválido/expirado", 'error');
    }

    ob_clean();
    echo $res;
    exit;
}

// ALTERAR PASSWORD
if($op == 6){
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if(!isset($_SESSION['user_id'])){
        registrarLog($conn, null, null, 'Alteração Password Negada', "Tentativa de alteração de password sem autenticação", 'error');
        ob_clean();
        echo json_encode(["success" => false, "message" => "Utilizador não autenticado"]);
        exit;
    }

    $userId = $_SESSION['user_id'];
    $userTipo = $_SESSION['tipo'] ?? '';
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';

    if(empty($currentPassword) || empty($newPassword)){
        registrarLog($conn, $userId, null, 'Alteração Password Falhada', "Campos vazios na alteração de password", 'error');
        ob_clean();
        echo json_encode(["success" => false, "message" => "Campos obrigatórios em falta"]);
        exit;
    }

    // Carregar modelo correspondente
    switch($userTipo){
        case 'empresa':
            require_once __DIR__ . '/../models/EmpresaModel.php';
            $model = new Empresa($conn, []);
            break;
        case 'admin':
            require_once __DIR__ . '/../models/AdminModel.php';
            $model = new Admin();
            break;
        case 'consultor':
            require_once __DIR__ . '/../models/ConsultorModel.php';
            $model = new Consultor();
            break;
        case 'contabilista':
            require_once __DIR__ . '/../models/ContabilistaModel.php';
            $model = new Contabilista();
            break;
        default:
            registrarLog($conn, $userId, null, 'Alteração Password Falhada', "Tipo de utilizador inválido: $userTipo", 'error');
            ob_clean();
            echo json_encode(["success" => false, "message" => "Tipo de utilizador inválido"]);
            exit;
    }

    $res = $model->changePassword($userId, $currentPassword, $newPassword);
    $changeData = json_decode($res, true);

    if($changeData && isset($changeData['flag']) && $changeData['flag']){
        registrarLog($conn, $userId, null, 'Password Alterada', "Password alterada com sucesso", 'info');
    } else {
        registrarLog($conn, $userId, null, 'Alteração Password Falhada', "Falha ao alterar password (password atual incorreta ou outro erro)", 'error');
    }

    ob_clean();
    echo $res;
    exit;
}

//LOGIN
if($op != 2){
    ob_clean();
    echo json_encode(["success" => false, "message" => "Operação inválida"]);
    exit;
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if(empty($username) || empty($password)){
    ob_clean();
    echo json_encode(["success" => false, "message" => "Email e password são obrigatórios"]);
    exit;
}

// Verifica se o utilizador existe e procura o tipo
$stmt = $conn->prepare("SELECT id, tipo, confirmado FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    // Registrar tentativa de login falhada
    registrarLog($conn, null, null, 'Login Falhado', "Tentativa de login com email: $username (usuário não encontrado)", 'error');
    ob_clean();
    echo json_encode(["success" => false, "message" => "Email ou password inválidos"]);
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();

// Verificar se está confirmado
if($user['confirmado'] != 1){
    // Registrar tentativa de login com email não confirmado
    registrarLog($conn, $user['id'], null, 'Login Bloqueado', "Tentativa de login com email não confirmado: $username", 'error');
    ob_clean();
    echo json_encode(["success" => false, "message" => "Por favor, confirme o seu email antes de fazer login"]);
    exit;
}

// Direcionar para o controller correto baseado no tipo
switch($user['tipo']){
    case 'empresa':
        require_once __DIR__ . '/../models/EmpresaModel.php';
        $emp = new Empresa($conn, $_POST);
        $res = $emp->login($username, $password);
        $loginData = json_decode($res, true);

        if($loginData && isset($loginData['flag']) && $loginData['flag']){
            $empresa_id = $_SESSION['empresa_id'] ?? null;
            registrarLog($conn, $user['id'], $empresa_id, 'Login', "Login bem-sucedido - Empresa: $username", 'login');
        } else {
            registrarLog($conn, $user['id'], null, 'Login Falhado', "Tentativa de login falhada - Empresa: $username (password incorreta)", 'error');
        }

        ob_clean();
        echo $res;
        exit;

    case 'admin':
        require_once __DIR__ . '/../models/AdminModel.php';
        $ad = new Admin();
        $res = $ad->login($username, $password);
        $loginData = json_decode($res, true);

        if($loginData && isset($loginData['flag']) && $loginData['flag']){
            registrarLog($conn, $user['id'], null, 'Login', "Login bem-sucedido - Admin: $username", 'login');
        } else {
            registrarLog($conn, $user['id'], null, 'Login Falhado', "Tentativa de login falhada - Admin: $username (password incorreta)", 'error');
        }

        ob_clean();
        echo $res;
        exit;

    case 'consultor':
        require_once __DIR__ . '/../models/ConsultorModel.php';
        $cons = new Consultor();
        $res = $cons->login($username, $password);
        $loginData = json_decode($res, true);

        if($loginData && isset($loginData['flag']) && $loginData['flag']){
            registrarLog($conn, $user['id'], null, 'Login', "Login bem-sucedido - Consultor: $username", 'login');
        } else {
            registrarLog($conn, $user['id'], null, 'Login Falhado', "Tentativa de login falhada - Consultor: $username (password incorreta)", 'error');
        }

        ob_clean();
        echo $res;
        exit;

    case 'contabilista':
        require_once __DIR__ . '/../models/ContabilistaModel.php';
        $conta = new Contabilista();
        $res = $conta->login($username, $password);
        $loginData = json_decode($res, true);

        if($loginData && isset($loginData['flag']) && $loginData['flag']){
            registrarLog($conn, $user['id'], null, 'Login', "Login bem-sucedido - Contabilista: $username", 'login');
        } else {
            registrarLog($conn, $user['id'], null, 'Login Falhado', "Tentativa de login falhada - Contabilista: $username (password incorreta)", 'error');
        }

        ob_clean();
        echo $res;
        exit;

    default:
        registrarLog($conn, $user['id'], null, 'Erro', "Tipo de utilizador inválido: " . $user['tipo'], 'error');
        ob_clean();
        echo json_encode(["success" => false, "message" => "Tipo de utilizador inválido: " . $user['tipo']]);
        exit;
}

ob_end_flush();
?>
