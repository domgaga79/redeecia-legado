<?php
require('conexao.php');

$usuario = (string)($_SESSION['usuario_redeecia'] ?? '');
$status  = (string)($_SESSION['status_redeecia'] ?? '');
$ip      = (string)($_SERVER['REMOTE_ADDR'] ?? '');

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

if (_table_exists($con, 'tb_logs')) {
    $stmt = mysqli_prepare($con, "INSERT INTO tb_logs(`usuario`, `status`, `ip`, `acao`) VALUES(?, ?, ?, 'logout')");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $usuario, $status, $ip);
        @mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

header('location:login.php');
die();
?>