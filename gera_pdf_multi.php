<?php
session_start();
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');

require('conexao.php');

if (
    !isset($_SESSION['usuario_redeecia']) ||
    $_SESSION['usuario_redeecia'] === '' ||
    !isset($_SESSION['site_redeecia']) ||
    $_SESSION['site_redeecia'] !== 'redeecia'
) {
    header('location:login.php');
    exit;
}

include('../www/gera_pdf/mpdf60/mpdf.php');

require_once __DIR__ . '/orcamento_valores.php';

function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function stmt_fetch_one_assoc(mysqli_stmt $stmt): ?array
{
    $meta = mysqli_stmt_result_metadata($stmt);
    if (!$meta) {
        return null;
    }

    $fields = mysqli_fetch_fields($meta);
    $row = [];
    $bind = [];

    foreach ($fields as $field) {
        $row[$field->name] = null;
        $bind[] = &$row[$field->name];
    }

    call_user_func_array([$stmt, 'bind_result'], $bind);

    if (mysqli_stmt_fetch($stmt)) {
        $out = [];
        foreach ($row as $k => $v) {
            $out[$k] = $v;
        }
        return $out;
    }

    return null;
}

function get_item_valor_metro(array $registro, int $i): float
{
    $campoAtual = "valor_metro{$i}";
    if (isset($registro[$campoAtual]) && trim((string)$registro[$campoAtual]) !== '') {
        return orcamentoNumero($registro[$campoAtual]);
    }

    $candidatos = [
        "item{$i}_valor_metro",
        "item{$i}_vlr_metro",
        "item{$i}_valor_m2",
        "item{$i}_vlr_m2",
        "item{$i}_metro",
    ];

    foreach ($candidatos as $campo) {
        if (array_key_exists($campo, $registro)) {
            $valor = orcamentoNumero($registro[$campo]);
            if ($valor > 0) {
                return $valor;
            }
        }
    }

    return 0.0;
}

$id_predio_get = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_predio_get <= 0) {
    header('location:imoveis.php');
    exit;
}

$stmt_predio = mysqli_prepare($con, 'SELECT * FROM `predio` WHERE id = ? LIMIT 1');
if (!$stmt_predio) {
    die('Erro ao preparar consulta do orçamento.');
}

mysqli_stmt_bind_param($stmt_predio, 'i', $id_predio_get);
mysqli_stmt_execute($stmt_predio);
$sql_predio = stmt_fetch_one_assoc($stmt_predio);
mysqli_stmt_close($stmt_predio);

if (!$sql_predio) {
    header('location:imoveis.php');
    exit;
}

$cliente = $sql_predio['cliente'] ?? '';
$nome_predio = $sql_predio['nome_predio'] ?? '';
$endereco = $sql_predio['endereco'] ?? '';
$malha = $sql_predio['malha'] ?? '';
$cor = $sql_predio['cor'] ?? '';
$gancho = $sql_predio['gancho'] ?? '';
$obs = $sql_predio['obs'] ?? '';
$select_pagto_desc = (int)($sql_predio['select_pagto_desc'] ?? 0);
$select_pagto_cartao = (int)($sql_predio['select_pagto_cartao'] ?? 0);

$soma_area_dinamica = 0.0;
$soma_valor_dinamica = 0.0;
$linhasItens = '';
$temItens = false;

for ($i = 1; $i <= 20; $i++) {
    $local = trim((string)($sql_predio["input_local{$i}"] ?? ''));
    if ($local === '') {
        continue;
    }

    $comp = orcamentoNumero($sql_predio["item{$i}_comp"] ?? 0);
    $alt = orcamentoNumero($sql_predio["item{$i}_alt"] ?? 0);

    // Correção principal: a área exibida e cobrada deve sair sempre de COMP x ALT.
    $area_p = $comp * $alt;

    $v_metro = get_item_valor_metro($sql_predio, $i);
    $valor_area = $area_p * $v_metro;

    $soma_area_dinamica += $area_p;
    $soma_valor_dinamica += $valor_area;
    $temItens = true;

    $linhasItens .= "<tr>
        <td style='padding:2mm; border-bottom:0.2mm solid #dbe3eb;'>" . e($local) . "</td>
        <td style='text-align:right; padding:2mm; border-bottom:0.2mm solid #dbe3eb; white-space:nowrap;'>" . number_format($comp, 2, ',', '.') . "</td>
        <td style='text-align:right; padding:2mm; border-bottom:0.2mm solid #dbe3eb; white-space:nowrap;'>" . number_format($alt, 2, ',', '.') . "</td>
        <td style='text-align:right; padding:2mm; border-bottom:0.2mm solid #dbe3eb; white-space:nowrap;'>" . number_format($area_p, 2, ',', '.') . "</td>
        <td style='text-align:right; padding:2mm; border-bottom:0.2mm solid #dbe3eb; white-space:nowrap;'>" . number_format($v_metro, 2, ',', '.') . "</td>
        <td style='text-align:right; padding:2mm; border-bottom:0.2mm solid #dbe3eb; white-space:nowrap;'>" . number_format($valor_area, 2, ',', '.') . "</td>
    </tr>";
}

if (!$temItens) {
    $linhasItens = "<tr><td colspan='6' style='padding:3mm;'>Nenhum item informado.</td></tr>";
}

$valor_total = $soma_valor_dinamica;
$valor_total_desc = $valor_total;

if ($select_pagto_desc > 0) {
    $valor_total_desc = $valor_total - ($valor_total * $select_pagto_desc / 100);
}

if ($select_pagto_cartao > 0) {
    $qte_parcelas = $select_pagto_cartao;
    $parcela_valor_total = $valor_total / $qte_parcelas;
} else {
    $qte_parcelas = 3;
    $parcela_valor_padrao = $valor_total / $qte_parcelas;
}

$html = "
<fieldset>
<table width='100%'>
    <tr>
        <td>
            <img src='./images/rede_tel.png' height='100px'>
        </td>
        <td style='width:15px;'></td>
        <td class='esquerda'>
            <h2>ORÇAMENTO - <strong>R$ " . number_format($valor_total, 2, ',', '.') . "</strong></h2>
            <br>
            <p>
                Cliente: <b>" . e($cliente) . "</b><br>
                Prédio: <b>" . e($nome_predio) . "</b><br>
                Endereço: <b>" . e($endereco) . "</b>
            </p>
        </td>
    </tr>
</table>
<br>
<table width='100%' style='border-collapse:collapse; font-size:10pt;'>
<thead><tr style='background-color:#eef3f8; color:#182b43;'>
    <th width='36%' style='background-color:#eef3f8; color:#182b43; text-align:left; padding:2mm;'>LOCAL</th>
    <th width='12%' style='background-color:#eef3f8; color:#182b43; text-align:right; padding:2mm;'>COMP.</th>
    <th width='11%' style='background-color:#eef3f8; color:#182b43; text-align:right; padding:2mm;'>ALT.</th>
    <th width='12%' style='background-color:#eef3f8; color:#182b43; text-align:right; padding:2mm;'>M²</th>
    <th width='13%' style='background-color:#eef3f8; color:#182b43; text-align:right; padding:2mm;'>R$/M²</th>
    <th width='16%' style='background-color:#eef3f8; color:#182b43; text-align:right; padding:2mm;'>TOTAL</th>
</tr></thead>
<tbody>
{$linhasItens}
<tr style='background-color:#eef3f8; color:#182b43;'>
    <td colspan='5' style='text-align:right; padding:2mm;'><b>Total</b></td>
    <td style='text-align:right; padding:2mm; white-space:nowrap;'><b>R$&nbsp;" . number_format($valor_total, 2, ',', '.') . "</b></td>
</tr>
<tr style='background-color:#eef3f8; color:#182b43;'>
    <td colspan='5' style='text-align:right; padding:2mm;'>Área total</td>
    <td style='text-align:right; padding:2mm; white-space:nowrap;'><b>" . number_format($soma_area_dinamica, 2, ',', '.') . "&nbsp;m²</b></td>
</tr>
</tbody>
</table>
<br>
Malha: <b>" . e($malha) . "</b><br>
Cor: <b>" . e($cor) . "</b><br>
Gancho: <b>" . e($gancho) . "</b><br>
Obs: <b>" . nl2br(e($obs)) . "</b><br><br>
Forma de Pagamento:<br>";

if ($select_pagto_desc > 0) {
    $html .= "Desconto: <b>" . $select_pagto_desc . "%</b> de <s>R$ " . number_format($valor_total, 2, ',', '.') . "</s> por R$ " . number_format($valor_total_desc, 2, ',', '.') . "<br>";
}

if ($select_pagto_cartao > 0) {
    $html .= "Parcela(s): <b>" . $qte_parcelas . "x</b> de <b>R$ " . number_format($parcela_valor_total, 2, ',', '.') . "</b><br>";
} else {
    $html .= "<b>À Vista</b><br>ou " . $qte_parcelas . "x de <b>R$ " . number_format($parcela_valor_padrao, 2, ',', '.') . "</b><br>";
}

$html .= "<p class='direita'>Salvador, " . date('d/m/Y') . "</p></fieldset>";

$mpdf = new mPDF();
$rodape = '<div style="text-align: center; font-size: 9pt; color: #444;">'
    . 'RMM COMÉRCIO E SERVIÇOS R. A. U. D LTDA<br>CNPJ 42.672.946/0001-44'
    . '</div>';
$mpdf->SetHTMLFooter($rodape);
$mpdf->SetHTMLFooter($rodape, 'E');
$mpdf->SetDisplayMode('fullpage');

$cssPath = 'gera_pdf/css/estilo.css';
if (is_file($cssPath)) {
    $css = file_get_contents($cssPath);
    if ($css !== false) {
        $mpdf->WriteHTML($css, 1);
    }
}

$mpdf->WriteHTML($html);

$nome_predio_pdf = preg_replace('/[^A-Za-z0-9_\-]/', '_', str_replace(' ', '_', (string)$nome_predio));
if ($nome_predio_pdf === '' || $nome_predio_pdf === null) {
    $nome_predio_pdf = 'orcamento';
}

$mpdf->Output($nome_predio_pdf . '_' . date('d-m-Y') . '.pdf', 'D');

if (is_file('error_log')) {
    @unlink('error_log');
}
exit;
?>
