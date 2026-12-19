<?php
date_default_timezone_set("America/Bahia");
header("Content-Type: text/html; charset=utf-8");

require("conexao.php");

if (!isset($_SESSION['usuario_redeecia']) || $_SESSION['usuario_redeecia']==='' || ($_SESSION['site_redeecia'] ?? '') !== 'redeecia') {
    header("location:login.php");
    die();
}

function _col_exists(mysqli $con, string $table, string $col): bool {
    $stmt = mysqli_prepare($con, "SHOW COLUMNS FROM `$table` LIKE ?");
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, "s", $col);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $ok = mysqli_stmt_num_rows($stmt) > 0;
    mysqli_stmt_close($stmt);
    return $ok;
}
function _table_exists(mysqli $con, string $table): bool {
    $stmt = mysqli_prepare($con, "SHOW TABLES LIKE ?");
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, "s", $table);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $ok = mysqli_stmt_num_rows($stmt) > 0;
    mysqli_stmt_close($stmt);
    return $ok;
}

$add_user   = isset($_POST["add_user"]) ? trim((string)$_POST["add_user"]) : '';
$add_email  = isset($_POST["add_email"]) ? trim((string)$_POST["add_email"]) : '';
$add_senha  = isset($_POST["add_senha"]) ? (string)$_POST["add_senha"] : '';
$add_status = isset($_POST["add_status"]) ? (int)$_POST["add_status"] : 0;

if ($add_user === '' || $add_email === '' || $add_senha === '' || $add_status <= 0) {
    echo "<script>alert('Preencha usuário, e-mail, senha e status.')</script>";
    echo "<script>document.location.href = './trocar_senha.php'</script>";
    exit;
}

if (!filter_var($add_email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('E-mail inválido.')</script>";
    echo "<script>document.location.href = './trocar_senha.php'</script>";
    exit;
}

$stmt = mysqli_prepare($con, "SELECT 1 FROM admin_users WHERE LOWER(usuario)=LOWER(?) LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $add_user);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
$exists = mysqli_stmt_num_rows($stmt) > 0;
mysqli_stmt_close($stmt);

if ($exists) {
    echo "<script>alert('Usuário: `'.$add_user.'` JÁ EXISTENTE! Escreva um USUÁRIO diferente.')</script>";
    echo "<script>document.location.href = './trocar_senha.php'</script>";
    exit;
}

$hasSenha     = _col_exists($con, 'admin_users', 'senha');
$hasSenhaHash = _col_exists($con, 'admin_users', 'senha_hash');

if ($hasSenhaHash) {
    $hash = password_hash($add_senha, PASSWORD_DEFAULT);
    if ($hasSenha) {
        $stmt2 = mysqli_prepare($con, "INSERT INTO admin_users (usuario, email, senha, senha_hash, status) VALUES (?, ?, '', ?, ?)");
        mysqli_stmt_bind_param($stmt2, "sssi", $add_user, $add_email, $hash, $add_status);
    } else {
        $stmt2 = mysqli_prepare($con, "INSERT INTO admin_users (usuario, email, senha_hash, status) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt2, "sssi", $add_user, $add_email, $hash, $add_status);
    }
} else {
    $stmt2 = mysqli_prepare($con, "INSERT INTO admin_users (usuario, email, senha, status) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt2, "sssi", $add_user, $add_email, $add_senha, $add_status);
}

$ok = false;
if (isset($stmt2) && $stmt2) {
    $ok = mysqli_stmt_execute($stmt2);
    mysqli_stmt_close($stmt2);
}

if ($ok) {
    echo "<script>alert('Cadastro do usuário: `'.$add_user.'` realizado com Sucesso!')</script>";
} else {
    echo "<script>alert('Erro ao cadastrar usuário.')</script>";
}
echo "<script>document.location.href = './trocar_senha.php'</script>";
?>