<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');

require('conexao.php');

if(isset($_SESSION['usuario_redeecia']) && $_SESSION['usuario_redeecia']!='' && $_SESSION['site_redeecia']=='redeecia') {
    // Sessão validada
} else {
   header('location:login.php');
   die();
}

include("gera_pdf/mpdf60/mpdf.php");

function br2float($v) {
    if ($v === null) return 0.0;
    if (is_float($v) || is_int($v)) return (float)$v;
    $s = trim((string)$v);
    if ($s === '') return 0.0;
    if (strpos($s, ',') !== false) {
        $s = str_replace(['.', ' '], '', $s);
        $s = str_replace(',', '.', $s);
        return (float)$s;
    }
    return (float)$s;
}

function stmt_fetch_one_assoc($stmt) {
  $meta = mysqli_stmt_result_metadata($stmt);
  if (!$meta) return null;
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
    foreach ($row as $k => $v) { $out[$k] = $v; }
    return $out;
  }
  return null;
}

$id_predio_get = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id_predio_get <= 0) { header("location:imoveis.php"); exit; }

$stmt_predio = mysqli_prepare($con, "SELECT * FROM `predio` WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt_predio, "i", $id_predio_get);
mysqli_stmt_execute($stmt_predio);
$sql_predio = stmt_fetch_one_assoc($stmt_predio);
mysqli_stmt_close($stmt_predio);
if (!$sql_predio) { header("location:imoveis.php"); exit; }

// Mapeamento de variáveis
$cliente = $sql_predio["cliente"];
$nome_predio = $sql_predio["nome_predio"];
$endereco = $sql_predio["endereco"];
$malha = $sql_predio["malha"];
$cor = $sql_predio["cor"];
$valor_metro = br2float($sql_predio["valor_metro"]); // Valor fixo para este modelo
$gancho = $sql_predio["gancho"];
$obs = $sql_predio["obs"];
$valor_total = br2float($sql_predio["valor_total"]);
$select_pagto_desc = (int)$sql_predio["select_pagto_desc"];
$select_pagto_cartao = (int)$sql_predio["select_pagto_cartao"];

$parcela_valor_padrao = $valor_total / 3;
$soma_area_dinamica = 0; // Acumulador para garantir precisão no rodapé

if ($select_pagto_desc > 0) { 
    $valor_total_desc = $valor_total - $valor_total * $select_pagto_desc / 100;
}

if ($select_pagto_cartao > 0) { 
    $qte_parcelas = $select_pagto_cartao;
    $parcela_valor_total = $valor_total / $select_pagto_cartao;
}

 $html = "
 <fieldset>
 <table width='100%'><tr><td>
    <img src='./images/rede_tel.png' height='100px'>
 </td>
 <td style='width:15px;'></td>
 <td class='esquerda'>
 <h2>ORÇAMENTO - <strong>R$ " . number_format($valor_total, 2, ',', '.') . "</strong></h2>
 <br>
 <p>
     Cliente: <b>" . $cliente . "</b><br>
     Prédio: <b>" . $nome_predio . "</b><br>
     Endereço: <b>" . $endereco . "</b>
  </td>
  </tr>
  </table>
  <br><br>
  <table width='90%' border='1' style='margin-left:auto; margin-right:auto'>
     <tr style='background-color:#CCC'>
         <th width='40%'>LOCAL</th>
         <th width='10%'>COMP.</th>
         <th width='10%'>ALT.</th>
         <th width='10%'>M²</th>
         <th width='10%'>R$/M²</th>
         <th width='20%'>Total</th>
     </tr>";

 // Loop para processar os 20 itens
 for ($i = 1; $i <= 20; $i++) {
     $local = $sql_predio["input_local$i"];
     if ($local) {
         $comp = br2float($sql_predio["item{$i}_comp"]);
         $alt = br2float($sql_predio["item{$i}_alt"]);
         
         // CORREÇÃO: Calcula o m2 caso o banco esteja zerado
         $area_p = br2float($sql_predio["item{$i}_area_parc"]);
         if ($area_p <= 0) {
             $area_p = $comp * $alt;
         }
         
         $valor_area = $area_p * $valor_metro;
         $soma_area_dinamica += $area_p;

         $html .= "<tr>
            <td style='text-align:left'>" . $local . "</td>
            <td style='text-align:right'>" . number_format($comp, 2, ',', '.') . "</td>
            <td style='text-align:right'>" . number_format($alt, 2, ',', '.') . "</td>
            <td style='text-align:right'>" . number_format($area_p, 2, ',', '.') . "</td>
            <td style='text-align:right'>" . number_format($valor_metro, 2, ',', '.') . "</td>
            <td style='text-align:right'>" . number_format($valor_area, 2, ',', '.') . "</td>
         </tr>";
     }
 }

$html .= "<tr style='background-color:#ccc'>
    <td style='text-align:right' colspan='3'><b>Área Total:</b></td>
    <td style='text-align:right'><b>" . number_format($soma_area_dinamica, 2, ',', '.') . " m²</b></td>
    <td style='text-align:center'>-</td>
    <td style='text-align:right'><b>R$ " . number_format($valor_total, 2, ',', '.') . "</b></td>
    </tr></table>
    <br>Malha: <b>" . $malha . "</b><br>
    Cor: <b>" . $cor . "</b><br>
    Gancho: <b>" . $gancho . "</b><br>
    Obs: <b>" . $obs . "</b><br><br>
    Forma de Pagamento: <br>";
    
    if ($select_pagto_desc > 0) { 
        $html .= "Desconto: <b>" . $select_pagto_desc . "%</b> de <s>R$ " . number_format($valor_total, 2, ',', '.') . "</s> por" . " R$ " . number_format($valor_total_desc, 2, ',', '.') .  "<br>";
    }
    
    if ($select_pagto_cartao > 0) { 
        $html .= "Parcela(s): <b>" . $qte_parcelas . "x</b> de <b>R$ " . number_format($parcela_valor_total, 2, ',', '.') . "</b><br>";
    } else {
        $qte_parcelas = 3;
        $html .= "<b>À Vista</b> <br> ou " . $qte_parcelas . "x de <b>R$ " . number_format($parcela_valor_padrao, 2, ',', '.') . "</b><br>";
    }

 $html .= "<p class='direita'>Salvador, " . date("d/m/Y") . "</p></fieldset>";

 $mpdf = new mPDF(); 
 $mpdf->SetDisplayMode('fullpage');
 $css = file_get_contents("gera_pdf/css/estilo.css");
 $mpdf->WriteHTML($css, 1);
 $mpdf->WriteHTML($html);
 
 $nome_predio_pdf = str_replace(" ", "_", $nome_predio);
 $mpdf->Output($nome_predio_pdf . "_" . date('d-m-Y') . '.pdf', 'D');
 
 unlink("error_log");
 exit;
?>