<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require('conexao.php');

// Conexão
$db = $conn ?? $conexao ?? $con ?? null;
if (!$db instanceof mysqli) {
    echo "<script>alert('Erro: conexão com banco não inicializada.');</script>";
    echo "<script>document.location.href='imoveis.php';</script>";
    exit;
}

// Auth
if (!isset($_SESSION['usuario_redeecia']) || $_SESSION['usuario_redeecia']==='' || !isset($_SESSION['site_redeecia']) || $_SESSION['site_redeecia']!=='redeecia') {
    header('location:login.php');
    exit;
}

require_once __DIR__ . '/orcamento_valores.php';

// ================= HELPERS =================

// POST seguro
function post_str(string $key): string {
    return isset($_POST[$key]) ? trim((string)$_POST[$key]) : '';
}


// bind dinâmico
function bind_params(mysqli_stmt $stmt, string $types, array $params): void {
    $bind = [$types];
    foreach ($params as $k => $v) {
        $bind[] = $params[$k];
    }
    $refs = [];
    foreach ($bind as $k => &$v) {
        $refs[$k] = &$v;
    }
    call_user_func_array([$stmt, 'bind_param'], $refs);
}

// alert seguro
function js_alert_and_redirect(string $msg, string $to): void {
    echo "<script>alert(" . json_encode($msg, JSON_UNESCAPED_UNICODE) . ");</script>";
    echo "<script>document.location.href = " . json_encode($to) . ";</script>";
}

// ================= DADOS =================

$id_predio = (int)post_str('id_predio');
if ($id_predio <= 0) {
    header('location:imoveis.php');
    exit;
}

$cliente = post_str('cliente');
$nome_predio = post_str('nome_predio');
$endereco = post_str('endereco');
$malha = post_str('malha');
$cor = post_str('cor');
$gancho = post_str('gancho');
$obs = post_str('obs');

$select_pagto_desc = orcamentoNumero(post_str('select_pagto_desc'));
$select_pagto_cartao = post_str('select_pagto_cartao');

// locais
$input_local = [];
for ($i=1; $i<=20; $i++) {
    $input_local[$i] = post_str('input_local'.$i);
}

$valor_metro = orcamentoNumero(post_str('valor_metro'));
$item_comp = $item_alt = $item_area_calc = $valor_metro_item = [];
$area_total_calc = 0.0;
$valor_total = 0.0;

for ($i = 1; $i <= 20; $i++) {
    $item_comp[$i] = orcamentoNumero(post_str('item'.$i.'_comp'));
    $item_alt[$i] = orcamentoNumero(post_str('item'.$i.'_alt'));
    $valor_metro_item[$i] = 0.0;

    $area = $item_comp[$i] * $item_alt[$i];
    $item_area_calc[$i] = number_format($area, 2, '.', '');
    if ($input_local[$i] !== '') {
        $area_total_calc += $area;
        $valor_total += $area * $valor_metro;
    }
}

$area_total_calc = number_format($area_total_calc, 2, '.', '');
$valor_total = number_format($valor_total, 2, '.', '');

// ================= SQL =================

$cols = [
  'nome_predio','cliente','endereco','malha','cor',
  'input_local1','input_local2','input_local3','input_local4','input_local5','input_local6','input_local7','input_local8','input_local9','input_local10',
  'input_local11','input_local12','input_local13','input_local14','input_local15','input_local16','input_local17','input_local18','input_local19','input_local20',
  'item1_comp','item1_alt','item1_area_parc','item2_comp','item2_alt','item2_area_parc','item3_comp','item3_alt','item3_area_parc',
  'item4_comp','item4_alt','item4_area_parc','item5_comp','item5_alt','item5_area_parc','item6_comp','item6_alt','item6_area_parc',
  'item7_comp','item7_alt','item7_area_parc','item8_comp','item8_alt','item8_area_parc','item9_comp','item9_alt','item9_area_parc',
  'item10_comp','item10_alt','item10_area_parc','item11_comp','item11_alt','item11_area_parc','item12_comp','item12_alt','item12_area_parc',
  'item13_comp','item13_alt','item13_area_parc','item14_comp','item14_alt','item14_area_parc','item15_comp','item15_alt','item15_area_parc',
  'item16_comp','item16_alt','item16_area_parc','item17_comp','item17_alt','item17_area_parc','item18_comp','item18_alt','item18_area_parc',
  'item19_comp','item19_alt','item19_area_parc','item20_comp','item20_alt','item20_area_parc',
  'valor_metro1','valor_metro2','valor_metro3','valor_metro4','valor_metro5','valor_metro6','valor_metro7','valor_metro8','valor_metro9','valor_metro10',
  'valor_metro11','valor_metro12','valor_metro13','valor_metro14','valor_metro15','valor_metro16','valor_metro17','valor_metro18','valor_metro19','valor_metro20',
  'area_total','valor_metro','valor_total',
  'select_pagto_desc','select_pagto_cartao',
  'gancho','obs'
];

$setParts = [];
foreach ($cols as $c) { $setParts[] = "`$c`=?"; }

$sql = "UPDATE predio SET " . implode(', ', $setParts) . " WHERE id=?";

$stmt = mysqli_prepare($db, $sql);
if (!$stmt) {
    js_alert_and_redirect('Erro ao preparar edição.', './imoveis.php');
    exit;
}

// ================= VALUES =================

$values = [];

$values[] = $nome_predio;
$values[] = $cliente;
$values[] = $endereco;
$values[] = $malha;
$values[] = $cor;

for ($i=1; $i<=20; $i++) $values[] = $input_local[$i];

for ($i=1; $i<=20; $i++) {
    $values[] = $item_comp[$i];
    $values[] = $item_alt[$i];
    $values[] = $item_area_calc[$i];
}

for ($i=1; $i<=20; $i++) $values[] = $valor_metro_item[$i];

$values[] = $area_total_calc;
$values[] = $valor_metro;
$values[] = $valor_total;

$values[] = $select_pagto_desc;
$values[] = $select_pagto_cartao;

$values[] = $gancho;
$values[] = $obs;

$values[] = $id_predio;

// bind
bind_params($stmt, str_repeat('s', count($values)-1) . 'i', $values);

// execute
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// retorno
if ($ok) {
    js_alert_and_redirect('Edição realizada com sucesso!', './imoveis.php');
    exit;
} else {
    js_alert_and_redirect('Erro ao editar.', './imoveis.php');
    exit;
}
?>