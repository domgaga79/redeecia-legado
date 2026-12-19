<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');

require('conexao.php');
require('functions.inc.php');

if (!isset($_SESSION['usuario_redeecia']) || $_SESSION['usuario_redeecia']==='' || ($_SESSION['site_redeecia'] ?? '') !== 'redeecia') {
    header('location:login.php');
    die();
}

$id_predio = isset($_POST["id_predio"]) ? (int)$_POST["id_predio"] : 0;
if ($id_predio <= 0) {
    echo "<script>alert('ID inválido.')</script>";
    echo "<script>document.location.href = './imoveis.php'</script>";
    exit;
}

$nome_predio = '';
$stmtNome = mysqli_prepare($con, "SELECT nome_predio FROM predio WHERE id=? LIMIT 1");
if ($stmtNome) {
    mysqli_stmt_bind_param($stmtNome, "i", $id_predio);
    mysqli_stmt_execute($stmtNome);
    $res = mysqli_stmt_get_result($stmtNome);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    $nome_predio = $row ? (string)$row['nome_predio'] : '';
    mysqli_stmt_close($stmtNome);
}

$clienteNovo = "NOVO CLIENTE";

$sql = "INSERT INTO predio (
    `cliente`,
    `nome_predio`,
    `endereco`,
    `malha`,
    `cor`,
    `input_local1`,
    `input_local2`,
    `input_local3`,
    `input_local4`,
    `input_local5`,
    `input_local6`,
    `input_local7`,
    `input_local8`,
    `input_local9`,
    `input_local10`,
    `input_local11`,
    `input_local12`,
    `input_local13`,
    `input_local14`,
    `input_local15`,
    `input_local16`,
    `input_local17`,
    `input_local18`,
    `input_local19`,
    `input_local20`,
    `item1_comp`,
    `item1_alt`,
    `item1_area_parc`,
    `item2_comp`,
    `item2_alt`,
    `item2_area_parc`,
    `item3_comp`,
    `item3_alt`,
    `item3_area_parc`,
    `item4_comp`,
    `item4_alt`,
    `item4_area_parc`,
    `item5_comp`,
    `item5_alt`,
    `item5_area_parc`,
    `item6_comp`,
    `item6_alt`,
    `item6_area_parc`,
    `item7_comp`,
    `item7_alt`,
    `item7_area_parc`,
    `item8_comp`,
    `item8_alt`,
    `item8_area_parc`,
    `item9_comp`,
    `item9_alt`,
    `item9_area_parc`,
    `item10_comp`,
    `item10_alt`,
    `item10_area_parc`,
    `item11_comp`,
    `item11_alt`,
    `item11_area_parc`,
    `item12_comp`,
    `item12_alt`,
    `item12_area_parc`,
    `item13_comp`,
    `item13_alt`,
    `item13_area_parc`,
    `item14_comp`,
    `item14_alt`,
    `item14_area_parc`,
    `item15_comp`,
    `item15_alt`,
    `item15_area_parc`,
    `item16_comp`,
    `item16_alt`,
    `item16_area_parc`,
    `item17_comp`,
    `item17_alt`,
    `item17_area_parc`,
    `item18_comp`,
    `item18_alt`,
    `item18_area_parc`,
    `item19_comp`,
    `item19_alt`,
    `item19_area_parc`,
    `item20_comp`,
    `item20_alt`,
    `item20_area_parc`,
    `valor_metro1`,
    `valor_metro2`,
    `valor_metro3`,
    `valor_metro4`,
    `valor_metro5`,
    `valor_metro6`,
    `valor_metro7`,
    `valor_metro8`,
    `valor_metro9`,
    `valor_metro10`,
    `valor_metro11`,
    `valor_metro12`,
    `valor_metro13`,
    `valor_metro14`,
    `valor_metro15`,
    `valor_metro16`,
    `valor_metro17`,
    `valor_metro18`,
    `valor_metro19`,
    `valor_metro20`,
    `area_total`,
    `valor_metro`,
    `valor_total`,
    `select_pagto_desc`,
    `select_pagto_cartao`,
    `gancho`,
    `obs`
) (
    SELECT
    ?,
    `nome_predio`,
    `endereco`,
    `malha`,
    `cor`,
    `input_local1`,
    `input_local2`,
    `input_local3`,
    `input_local4`,
    `input_local5`,
    `input_local6`,
    `input_local7`,
    `input_local8`,
    `input_local9`,
    `input_local10`,
    `input_local11`,
    `input_local12`,
    `input_local13`,
    `input_local14`,
    `input_local15`,
    `input_local16`,
    `input_local17`,
    `input_local18`,
    `input_local19`,
    `input_local20`,
    `item1_comp`,
    `item1_alt`,
    `item1_area_parc`,
    `item2_comp`,
    `item2_alt`,
    `item2_area_parc`,
    `item3_comp`,
    `item3_alt`,
    `item3_area_parc`,
    `item4_comp`,
    `item4_alt`,
    `item4_area_parc`,
    `item5_comp`,
    `item5_alt`,
    `item5_area_parc`,
    `item6_comp`,
    `item6_alt`,
    `item6_area_parc`,
    `item7_comp`,
    `item7_alt`,
    `item7_area_parc`,
    `item8_comp`,
    `item8_alt`,
    `item8_area_parc`,
    `item9_comp`,
    `item9_alt`,
    `item9_area_parc`,
    `item10_comp`,
    `item10_alt`,
    `item10_area_parc`,
    `item11_comp`,
    `item11_alt`,
    `item11_area_parc`,
    `item12_comp`,
    `item12_alt`,
    `item12_area_parc`,
    `item13_comp`,
    `item13_alt`,
    `item13_area_parc`,
    `item14_comp`,
    `item14_alt`,
    `item14_area_parc`,
    `item15_comp`,
    `item15_alt`,
    `item15_area_parc`,
    `item16_comp`,
    `item16_alt`,
    `item16_area_parc`,
    `item17_comp`,
    `item17_alt`,
    `item17_area_parc`,
    `item18_comp`,
    `item18_alt`,
    `item18_area_parc`,
    `item19_comp`,
    `item19_alt`,
    `item19_area_parc`,
    `item20_comp`,
    `item20_alt`,
    `item20_area_parc`,
    `valor_metro1`,
    `valor_metro2`,
    `valor_metro3`,
    `valor_metro4`,
    `valor_metro5`,
    `valor_metro6`,
    `valor_metro7`,
    `valor_metro8`,
    `valor_metro9`,
    `valor_metro10`,
    `valor_metro11`,
    `valor_metro12`,
    `valor_metro13`,
    `valor_metro14`,
    `valor_metro15`,
    `valor_metro16`,
    `valor_metro17`,
    `valor_metro18`,
    `valor_metro19`,
    `valor_metro20`,
    `area_total`,
    `valor_metro`,
    `valor_total`,
    `select_pagto_desc`,
    `select_pagto_cartao`,
    `gancho`,
    `obs`
    FROM predio WHERE id=?
)";

$stmtDup = mysqli_prepare($con, $sql);
$ok = false;
if ($stmtDup) {
    mysqli_stmt_bind_param($stmtDup, "si", $clienteNovo, $id_predio);
    $ok = mysqli_stmt_execute($stmtDup);
    mysqli_stmt_close($stmtDup);
}

if ($ok) {
    echo "<script>alert('Duplica Prédio: `".$nome_predio."` realizado com Sucesso!')</script>";
} else {
    echo "<script>alert('Erro ao duplicar.')</script>";
}
echo "<script>document.location.href = './imoveis.php'</script>";
?>