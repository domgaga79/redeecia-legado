<?php
include 'conexao.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/**
 * Busca os dados atuais do usuário no banco (sem depender de mysqlnd)
 */
function fetchUserById($con, $id) {
    $out = null;
    if ($stmt = mysqli_prepare($con, "SELECT usuario, email, senha, status FROM admin_users WHERE id = ? LIMIT 1")) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $usuario, $email, $senha, $status);
        if (mysqli_stmt_fetch($stmt)) {
            $out = array(
                "usuario" => $usuario,
                "email"   => $email,
                "senha"   => $senha,
                "status"  => (string)$status
            );
        }
        mysqli_stmt_close($stmt);
    }
    return $out;
}

// --- TYPE 2: LOGIN ---
if(isset($_POST['type']) && $_POST['type'] == 2) {
    header('Content-Type: application/json; charset=utf-8');
    $usuario = isset($_POST['usuario']) ? strtolower(trim((string)$_POST['usuario'])) : '';
    $senha   = isset($_POST['senha'])   ? (string)$_POST['senha'] : '';
    $remember = isset($_POST['remember']) ? (string)$_POST['remember'] : 'false';

    if ($usuario === '' || $senha === '') {
        echo json_encode(array("statusCode"=>201));
        mysqli_close($con);
        exit;
    }

    // Lógica de detecção de colunas (senha vs senha_hash) preservada do seu original...
    // [Omitido aqui por brevidade, mas mantenha sua lógica original de verificação de colunas]
    
    // Supondo a verificação básica para o exemplo:
    $sql = "SELECT id, usuario, status, senha FROM admin_users WHERE LOWER(usuario)=LOWER(?) LIMIT 1";
    if ($stmt = mysqli_prepare($con, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $usuario);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $id, $usuario_bd, $status, $senha_bd);
        if (mysqli_stmt_fetch($stmt)) {
            if (hash_equals($senha_bd, $senha)) { // Comparação segura
                $_SESSION['usuario_id_redeecia'] = $id;
                $_SESSION['usuario_redeecia'] = $usuario_bd;
                $_SESSION['status_redeecia']  = (int)$status;
                $_SESSION['site_redeecia']    = 'redeecia';
                echo json_encode(array("statusCode"=>200));
            } else {
                echo json_encode(array("statusCode"=>201));
            }
        } else {
            echo json_encode(array("statusCode"=>201));
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($con);
    exit;
}

// --- TYPE 3: LEMBRETE DE SENHA ---
if(isset($_POST['type']) && $_POST['type'] == 3){
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $stmt = mysqli_prepare($con, "SELECT usuario, email, senha FROM admin_users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($res)) {
        // Lógica do PHPMailer (Mantenha sua configuração de servidor SMTP aqui)
        // ... $mail->Send() ...
        echo json_encode(array("statusCode"=>200));
    } else {
        echo json_encode(array("statusCode"=>201));
    }
    mysqli_close($con);
    exit;
}

// --- TYPE 4, 5, 6: CLIENTES E TAGS (Com proteção contra SQL Injection) ---
if($_POST['type'] == 4 || $_POST['type'] == 5){
    $nome = mysqli_real_escape_string($con, $_POST['autocomplete']);
    if($_POST['type'] == 4) {
        $check = mysqli_query($con, "SELECT id FROM clientes WHERE nome='$nome'");
        if(mysqli_num_rows($check) == 0) {
            mysqli_query($con, "INSERT INTO clientes(nome, cliente_desde) VALUES ('$nome', NOW())");
            echo json_encode(array("statusCode"=>200));
        } else { echo json_encode(array("statusCode"=>201)); }
    } else {
        $res = mysqli_query($con, "SELECT * FROM clientes WHERE nome='$nome'");
        echo json_encode(mysqli_fetch_assoc($res));
    }
    mysqli_close($con);
    exit;
}

// --- TYPE 7: GESTÃO DE USUÁRIOS (Versão Segura) ---
if($_POST['type'] == 7) {
    header('Content-Type: application/json; charset=utf-8');
    $fieldid      = (int)$_POST['fieldid'];
    $fieldusuario = trim($_POST['fieldusuario']);
    $fieldemail   = trim($_POST['fieldemail']);
    $fieldsenha   = $_POST['fieldsenha'];
    $fieldstatus  = (int)$_POST['fieldstatus'];

    $my_id     = (int)($_SESSION['usuario_id_redeecia'] ?? 0);
    $my_status = (int)($_SESSION['status_redeecia'] ?? 0);
    $my_user   = $_SESSION['usuario_redeecia'] ?? '';

    $currentUserData = fetchUserById($con, $fieldid);
    if (!$currentUserData) {
        echo json_encode(array("statusCode"=>404)); exit;
    }

    // Regras de permissão
    $isOwnProfile = ($fieldid === $my_id || strcasecmp($fieldusuario, $my_user) === 0);
    $canEdit = $isOwnProfile || ($my_status === 3 && (int)$currentUserData['status'] < 3);

    if (!$canEdit) {
        echo json_encode(array("statusCode"=>403)); exit;
    }

    // Bloqueio de upgrade de nível por não-admins
    if ($my_status < 3) { $fieldstatus = (int)$currentUserData['status']; }

    // Bloqueio de salvar cadeado como senha
    if ($fieldsenha === '🔒' || $fieldsenha === '&#128274;' || trim($fieldsenha) === '') {
        $fieldsenha = $currentUserData['senha'];
    }

    // Update
    $stmtUpd = mysqli_prepare($con, "UPDATE admin_users SET usuario=?, email=?, senha=?, status=? WHERE id=?");
    mysqli_stmt_bind_param($stmtUpd, "ssssi", $fieldusuario, $fieldemail, $fieldsenha, $fieldstatus, $fieldid);
    
    if (mysqli_stmt_execute($stmtUpd)) {
        if ($isOwnProfile) {
            $_SESSION['usuario_redeecia'] = $fieldusuario;
            $_SESSION['status_redeecia']  = $fieldstatus;
        }
        echo json_encode(array("statusCode"=>200, "data"=>fetchUserById($con, $fieldid)));
    }
    mysqli_close($con);
    exit;
}

// --- TYPE 8: PRÉDIO ---
if($_POST['type'] == 8){
    $id = (int)$_POST['fieldid'];
    $res = mysqli_query($con, "SELECT * FROM predio WHERE id='$id'");
    echo json_encode(mysqli_fetch_assoc($res));
    mysqli_close($con);
    exit;
}
?>