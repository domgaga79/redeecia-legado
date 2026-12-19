<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');

require('conexao.php');
require('functions.inc.php');
require('posts.php');

if(isset($_SESSION['usuario_redeecia']) && $_SESSION['usuario_redeecia']!='' && $_SESSION['site_redeecia']=='redeecia') {

}else{
   header('location:login.php');
   die();
}
?>

<?php
    $id_predio = isset($_POST["id_predio"]) ? (int)$_POST["id_predio"] : 0;
    if ($id_predio <= 0) { header("location:imoveis.php"); exit; }

    $sql_predio0 = mysqli_query($con, "SELECT * FROM `predio` WHERE id = $id_predio");
    $sql_predio = mysqli_fetch_array($sql_predio0);
    
    //$id_predio_bd = $sql_predio["id"];
    $cliente_bd = $sql_predio["cliente"];
    $nome_predio_bd = $sql_predio["nome_predio"];
    $endereco_bd = $sql_predio["endereco"];
    $malha_bd = $sql_predio["malha"];
    $cor_bd = $sql_predio["cor"];
    
    $input_local1_bd = $sql_predio["input_local1"];
    $input_local2_bd = $sql_predio["input_local2"];
    $input_local3_bd = $sql_predio["input_local3"];
    $input_local4_bd = $sql_predio["input_local4"];
    $input_local5_bd = $sql_predio["input_local5"];
    $input_local6_bd = $sql_predio["input_local6"];
    $input_local7_bd = $sql_predio["input_local7"];
    $input_local8_bd = $sql_predio["input_local8"];
    $input_local9_bd = $sql_predio["input_local9"];
    $input_local10_bd = $sql_predio["input_local10"];
    $input_local11_bd = $sql_predio["input_local11"];
    $input_local12_bd = $sql_predio["input_local12"];
    $input_local13_bd = $sql_predio["input_local13"];
    $input_local14_bd = $sql_predio["input_local14"];
    $input_local15_bd = $sql_predio["input_local15"];
    $input_local16_bd = $sql_predio["input_local16"];
    $input_local17_bd = $sql_predio["input_local17"];
    $input_local18_bd = $sql_predio["input_local18"];
    $input_local19_bd = $sql_predio["input_local19"];
    $input_local20_bd = $sql_predio["input_local20"];
    
    $valor_metro1_bd = $sql_predio["valor_metro1"];
    $valor_metro2_bd = $sql_predio["valor_metro2"];
    $valor_metro3_bd = $sql_predio["valor_metro3"];
    $valor_metro4_bd = $sql_predio["valor_metro4"];
    $valor_metro5_bd = $sql_predio["valor_metro5"];
    $valor_metro6_bd = $sql_predio["valor_metro6"];
    $valor_metro7_bd = $sql_predio["valor_metro7"];
    $valor_metro8_bd = $sql_predio["valor_metro8"];
    $valor_metro9_bd = $sql_predio["valor_metro9"];
    $valor_metro10_bd = $sql_predio["valor_metro10"];
    $valor_metro11_bd = $sql_predio["valor_metro11"];
    $valor_metro12_bd = $sql_predio["valor_metro12"];
    $valor_metro13_bd = $sql_predio["valor_metro13"];
    $valor_metro14_bd = $sql_predio["valor_metro14"];
    $valor_metro15_bd = $sql_predio["valor_metro15"];
    $valor_metro16_bd = $sql_predio["valor_metro16"];
    $valor_metro17_bd = $sql_predio["valor_metro17"];
    $valor_metro18_bd = $sql_predio["valor_metro18"];
    $valor_metro19_bd = $sql_predio["valor_metro19"];
    $valor_metro20_bd = $sql_predio["valor_metro20"];
    
    $item1_comp_bd = $sql_predio["item1_comp"];
    $item1_alt_bd = $sql_predio["item1_alt"];
    $item1_area_parc_bd = $sql_predio["item1_area_parc"];
    $item2_comp_bd = $sql_predio["item2_comp"];
    $item2_alt_bd = $sql_predio["item2_alt"];
    $item2_area_parc_bd = $sql_predio["item2_area_parc"];
    $item3_comp_bd = $sql_predio["item3_comp"];
    $item3_alt_bd = $sql_predio["item3_alt"];
    $item3_area_parc_bd = $sql_predio["item3_area_parc"];
    $item4_comp_bd = $sql_predio["item4_comp"];
    $item4_alt_bd = $sql_predio["item4_alt"];
    $item4_area_parc_bd = $sql_predio["item4_area_parc"];
    $item5_comp_bd = $sql_predio["item5_comp"];
    $item5_alt_bd = $sql_predio["item5_alt"];
    $item5_area_parc_bd = $sql_predio["item5_area_parc"];
    $item6_comp_bd = $sql_predio["item6_comp"];
    $item6_alt_bd = $sql_predio["item6_alt"];
    $item6_area_parc_bd = $sql_predio["item6_area_parc"];
    $item7_comp_bd = $sql_predio["item7_comp"];
    $item7_alt_bd = $sql_predio["item7_alt"];
    $item7_area_parc_bd = $sql_predio["item7_area_parc"];
    $item8_comp_bd = $sql_predio["item8_comp"];
    $item8_alt_bd = $sql_predio["item8_alt"];
    $item8_area_parc_bd = $sql_predio["item8_area_parc"];
    $item9_comp_bd = $sql_predio["item9_comp"];
    $item9_alt_bd = $sql_predio["item9_alt"];
    $item9_area_parc_bd = $sql_predio["item9_area_parc"];
    $item10_comp_bd = $sql_predio["item10_comp"];
    $item10_alt_bd = $sql_predio["item10_alt"];
    $item10_area_parc_bd = $sql_predio["item10_area_parc"];
    $item11_comp_bd = $sql_predio["item11_comp"];
    $item11_alt_bd = $sql_predio["item11_alt"];
    $item11_area_parc_bd = $sql_predio["item11_area_parc"];
    $item12_comp_bd = $sql_predio["item12_comp"];
    $item12_alt_bd = $sql_predio["item12_alt"];
    $item12_area_parc_bd = $sql_predio["item12_area_parc"];
    $item13_comp_bd = $sql_predio["item13_comp"];
    $item13_alt_bd = $sql_predio["item13_alt"];
    $item13_area_parc_bd = $sql_predio["item13_area_parc"];
    $item14_comp_bd = $sql_predio["item14_comp"];
    $item14_alt_bd = $sql_predio["item14_alt"];
    $item14_area_parc_bd = $sql_predio["item14_area_parc"];
    $item15_comp_bd = $sql_predio["item15_comp"];
    $item15_alt_bd = $sql_predio["item15_alt"];
    $item15_area_parc_bd = $sql_predio["item15_area_parc"];
    $item16_comp_bd = $sql_predio["item16_comp"];
    $item16_alt_bd = $sql_predio["item16_alt"];
    $item16_area_parc_bd = $sql_predio["item16_area_parc"];
    $item17_comp_bd = $sql_predio["item17_comp"];
    $item17_alt_bd = $sql_predio["item17_alt"];
    $item17_area_parc_bd = $sql_predio["item17_area_parc"];
    $item18_comp_bd = $sql_predio["item18_comp"];
    $item18_alt_bd = $sql_predio["item18_alt"];
    $item18_area_parc_bd = $sql_predio["item18_area_parc"];
    $item19_comp_bd = $sql_predio["item19_comp"];
    $item19_alt_bd = $sql_predio["item19_alt"];
    $item19_area_parc_bd = $sql_predio["item19_area_parc"];
    $item20_comp_bd = $sql_predio["item20_comp"];
    $item20_alt_bd = $sql_predio["item20_alt"];
    $item20_area_parc_bd = $sql_predio["item20_area_parc"];
    
    $gancho_bd = $sql_predio["gancho"];
    $obs_bd = $sql_predio["obs"];
    
    $area_total_bd = $sql_predio["area_total"];
    $valor_metro_bd = $sql_predio["valor_metro"];
    $valor_total_bd = $sql_predio["valor_total"];
    
    $select_pagto_desc = $sql_predio["select_pagto_desc"];
    $select_pagto_cartao = $sql_predio["select_pagto_cartao"];
?>


<?php
$page_title = 'Rede&Cia - Editar múltipla';
$active_nav = 'imoveis';
include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/navbar.php';
?>
<main class="py-3">
  <div class="container page-narrow">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h5 class="h5 mb-0">Editar medição múltipla</h5>
            <a class="btn btn-primary btn-sm" href="imoveis.php">Voltar</a>
        </div>
        
        <form action="edita_rede_multi.php" method="post">
            <input type="hidden" id="id_predio" name="id_predio" value="<?php echo $id_predio; ?>" />
            
            <p class="small text-primary">PRÉDIO:
                <input type="text" class="input_predio" placeholder="Nome do Prédio e Apt." id="nome_predio" name="nome_predio" maxlength="50" onkeyup="this.value=this.value.toUpperCase();" autocomplete="off" value="<?php echo $nome_predio_bd; ?>" />
            </p>
            <p class="small text-primary">CLIENTE:
                <input type="text" class="input_cliente" placeholder="Nome do Cliente" id="cliente" name="cliente" maxlength="50" onkeyup="this.value=this.value.toUpperCase();" value="<?php echo $cliente_bd; ?>" autocomplete="off" />
            </p>
            <p class="small text-primary">ENDEREÇO:
                <input type="text" class="input_endereco" placeholder="Endereço do Prédio" id="endereco" name="endereco" maxlength="250" onkeyup="this.value=this.value.toUpperCase();" value="<?php echo $endereco_bd; ?>" autocomplete="off" />
            </p>
            
            <p class="small text-primary malha">
                
                <span class="span_label small">MALHA</span>
                <select id="malha" name="malha" class="select_malha">
                  <option hidden value="">MALHA</option>  
                  <option value="Tela" <?php if ($malha_bd == 'Tela') { echo ' selected'; } ?> >Tela</option>
                  <option value="3" <?php if ($malha_bd == '3') { echo ' selected'; } ?> >3</option>
                  <option value="5" <?php if ($malha_bd == '5') { echo ' selected'; } ?> >5</option>
                  <option value="7" <?php if ($malha_bd == '7') { echo ' selected'; } ?> >7</option>
                  <option value="10" <?php if ($malha_bd == '10') { echo ' selected'; } ?> >10</option>
                  <option value="12" <?php if ($malha_bd == '12') { echo ' selected'; } ?> >12</option>
                  <option value="15" <?php if ($malha_bd == '15') { echo ' selected'; } ?> >15</option>
                </select>
                
                <span class="span_label small">COR</span>
                <select id="cor" name="cor" class="select_cor">
                  <option hidden value="">COR</option>
                  <option value="Branca" <?php if ($cor_bd == 'Branca') { echo ' selected'; } ?> >Branca</option>
                  <option value="Cinza" <?php if ($cor_bd == 'Cinza') { echo ' selected'; } ?> >Cinza</option>
                  <option value="Preta" <?php if ($cor_bd == 'Preta') { echo ' selected'; } ?> >Preta</option>
                  <option value="Verde" <?php if ($cor_bd == 'Verde') { echo ' selected'; } ?> >Verde</option>
                </select>
                
                <span class="span_label small">GANCHO</span>
                <select id="gancho" name="gancho" class="select_gancho">
                  <option hidden value="">GANCHO</option>
                  <option value="Nenhum" <?php if ($gancho_bd == 'Nenhum') { echo ' selected'; } ?> >Nenhum</option>
                  <option value="Inox" <?php if ($gancho_bd == 'Inox') { echo ' selected'; } ?> >Inox</option>
                  <option value="Galvanizado" <?php if ($gancho_bd == 'Galvanizado') { echo ' selected'; } ?> >Galvanizado</option>
                </select>
                
            </p>
            
            <div class="divTable blueTable">
                    
                <div class="divTableHeading">
                    <div class="divTableRow">
                        <div class="divTableHead text-primary">LOCAL</div>
                        <div class="divTableHead text-primary">COMP.</div>
                        <div class="divTableHead text-primary">ALT.</div>
                        <div class="divTableHead text-primary">R$/M²</div>
                        <div class="divTableHead text-primary">M²</div>
                        <div class="divTableHead text-primary">R$</div>
                    </div>
                </div>
                
                <div class="divTableBody">
                        
                    <div class="divTableRow">
                        <div class="divTableCell"><input type="text" class="local" id="input_local1" name="input_local1" maxlength="50" value="<?= $input_local1_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item1_comp" maxlength="5" name="item1_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item1_comp_bd) echo number_format($item1_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item1_alt" maxlength="5" name="item1_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item1_alt_bd) echo number_format($item1_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro1" name="valor_metro1" maxlength="6" autocomplete="off" value="<?php if ($valor_metro1_bd) echo number_format($valor_metro1_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item1_area_parc" name="item1_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area1" name="valor_area1" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local2_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local2" name="input_local2" maxlength="50" value="<?= $input_local2_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item2_comp" maxlength="5" name="item2_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item2_comp_bd) echo number_format($item2_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item2_alt" maxlength="5" name="item2_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item2_alt_bd) echo number_format($item2_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro2" name="valor_metro2" maxlength="6" autocomplete="off" value="<?php if ($valor_metro2_bd) echo number_format($valor_metro2_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item2_area_parc" name="item2_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area2" name="valor_area2" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local3_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local3" name="input_local3" maxlength="50" value="<?= $input_local3_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item3_comp" maxlength="5" name="item3_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item3_comp_bd) echo number_format($item3_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item3_alt" maxlength="5" name="item3_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item3_alt_bd) echo number_format($item3_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro3" name="valor_metro3" maxlength="6" autocomplete="off" value="<?php if ($valor_metro3_bd) echo number_format($valor_metro3_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item3_area_parc" name="item3_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area3" name="valor_area3" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local4_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local4" name="input_local4" maxlength="50" value="<?= $input_local4_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item4_comp" maxlength="5" name="item4_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item4_comp_bd) echo number_format($item4_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item4_alt" maxlength="5" name="item4_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item4_alt_bd) echo number_format($item4_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro4" name="valor_metro4" maxlength="6" autocomplete="off" value="<?php if ($valor_metro4_bd) echo number_format($valor_metro4_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item4_area_parc" name="item4_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area4" name="valor_area4" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local5_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local5" name="input_local5" maxlength="50" value="<?= $input_local5_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item5_comp" maxlength="5" name="item5_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item5_comp_bd) echo number_format($item5_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item5_alt" maxlength="5" name="item5_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item5_alt_bd) echo number_format($item5_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro5" name="valor_metro5" maxlength="6" autocomplete="off" value="<?php if ($valor_metro5_bd) echo number_format($valor_metro5_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item5_area_parc" name="item5_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area5" name="valor_area5" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local6_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local6" name="input_local6" maxlength="50" value="<?= $input_local6_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item6_comp" maxlength="5" name="item6_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item6_comp_bd) echo number_format($item6_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item6_alt" maxlength="5" name="item6_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item6_alt_bd) echo number_format($item6_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro6" name="valor_metro6" maxlength="6" autocomplete="off" value="<?php if ($valor_metro6_bd) echo number_format($valor_metro6_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item6_area_parc" name="item6_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area6" name="valor_area6" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local7_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local7" name="input_local7" maxlength="50" value="<?= $input_local7_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item7_comp" maxlength="5" name="item7_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item7_comp_bd) echo number_format($item7_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item7_alt" maxlength="5" name="item7_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item7_alt_bd) echo number_format($item7_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro7" name="valor_metro7" maxlength="6" autocomplete="off" value="<?php if ($valor_metro7_bd) echo number_format($valor_metro7_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item7_area_parc" name="item7_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area7" name="valor_area7" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local8_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local8" name="input_local8" maxlength="50" value="<?= $input_local8_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item8_comp" maxlength="5" name="item8_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item8_comp_bd) echo number_format($item8_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item8_alt" maxlength="5" name="item8_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item8_alt_bd) echo number_format($item8_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro8" name="valor_metro8" maxlength="6" autocomplete="off" value="<?php if ($valor_metro8_bd) echo number_format($valor_metro8_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item8_area_parc" name="item8_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area8" name="valor_area8" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local9_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local9" name="input_local9" maxlength="50" value="<?= $input_local9_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item9_comp" maxlength="5" name="item9_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item9_comp_bd) echo number_format($item9_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item9_alt" maxlength="5" name="item9_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item9_alt_bd) echo number_format($item9_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro9" name="valor_metro9" maxlength="6" autocomplete="off" value="<?php if ($valor_metro9_bd) echo number_format($valor_metro9_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item9_area_parc" name="item9_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area9" name="valor_area9" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local10_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local10" name="input_local10" maxlength="50" value="<?= $input_local10_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item10_comp" maxlength="5" name="item10_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item10_comp_bd) echo number_format($item10_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item10_alt" maxlength="5" name="item10_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item10_alt_bd) echo number_format($item10_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro10" name="valor_metro10" maxlength="6" autocomplete="off" value="<?php if ($valor_metro10_bd) echo number_format($valor_metro10_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item10_area_parc" name="item10_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area10" name="valor_area10" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local11_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local11" name="input_local11" maxlength="50" value="<?= $input_local11_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item11_comp" maxlength="5" name="item11_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item11_comp_bd) echo number_format($item11_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item11_alt" maxlength="5" name="item11_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item11_alt_bd) echo number_format($item11_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro11" name="valor_metro11" maxlength="6" autocomplete="off" value="<?php if ($valor_metro11_bd) echo number_format($valor_metro11_bd,2,'.',''); ?>"/></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item11_area_parc" name="item11_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area11" name="valor_area11" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local12_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local12" name="input_local12" maxlength="50" value="<?= $input_local12_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item12_comp" maxlength="5" name="item12_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item12_comp_bd) echo number_format($item12_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item12_alt" maxlength="5" name="item12_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item12_alt_bd) echo number_format($item12_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro12" name="valor_metro12" maxlength="6" autocomplete="off" value="<?php if ($valor_metro12_bd) echo number_format($valor_metro12_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item12_area_parc" name="item12_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area12" name="valor_area12" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local13_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local13" name="input_local13" maxlength="50" value="<?= $input_local13_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item13_comp" maxlength="5" name="item13_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item13_comp_bd) echo number_format($item13_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item13_alt" maxlength="5" name="item13_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item13_alt_bd) echo number_format($item13_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro13" name="valor_metro13" maxlength="6" autocomplete="off" value="<?php if ($valor_metro13_bd) echo number_format($valor_metro13_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item13_area_parc" name="item13_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area13" name="valor_area13" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local14_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local14" name="input_local14" maxlength="50" value="<?= $input_local14_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item14_comp" maxlength="5" name="item14_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item14_comp_bd) echo number_format($item14_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item14_alt" maxlength="5" name="item14_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item14_alt_bd) echo number_format($item14_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro14" name="valor_metro14" maxlength="6" autocomplete="off" value="<?php if ($valor_metro14_bd) echo number_format($valor_metro14_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item14_area_parc" name="item14_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area14" name="valor_area14" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local15_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local15" name="input_local15" maxlength="50" value="<?= $input_local15_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item15_comp" maxlength="5" name="item15_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item15_comp_bd) echo number_format($item15_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item15_alt" maxlength="5" name="item15_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item15_alt_bd) echo number_format($item15_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro15" name="valor_metro15" maxlength="6" autocomplete="off" value="<?php if ($valor_metro15_bd) echo number_format($valor_metro15_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item15_area_parc" name="item15_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area15" name="valor_area15" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local16_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local16" name="input_local16" maxlength="50" value="<?= $input_local16_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item16_comp" maxlength="5" name="item16_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item16_comp_bd) echo number_format($item16_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item16_alt" maxlength="5" name="item16_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item16_alt_bd) echo number_format($item16_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro16" name="valor_metro16" maxlength="6" autocomplete="off" value="<?php if ($valor_metro16_bd) echo number_format($valor_metro16_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item16_area_parc" name="item16_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area16" name="valor_area16" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local17_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local17" name="input_local17" maxlength="50" value="<?= $input_local17_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item17_comp" maxlength="5" name="item17_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item17_comp_bd) echo number_format($item17_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item17_alt" maxlength="5" name="item17_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item17_alt_bd) echo number_format($item17_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro17" name="valor_metro17" maxlength="6" autocomplete="off" value="<?php if ($valor_metro17_bd) echo number_format($valor_metro17_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item17_area_parc" name="item17_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area17" name="valor_area17" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local18_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local18" name="input_local18" maxlength="50" value="<?= $input_local18_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item18_comp" maxlength="5" name="item18_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item18_comp_bd) echo number_format($item18_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item18_alt" maxlength="5" name="item18_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item18_alt_bd) echo number_format($item18_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro18" name="valor_metro18" maxlength="6" autocomplete="off" value="<?php if ($valor_metro18_bd) echo number_format($valor_metro18_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item18_area_parc" name="item18_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area18" name="valor_area18" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local19_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local19" name="input_local19" maxlength="50" value="<?= $input_local19_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item19_comp" maxlength="5" name="item19_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item19_comp_bd) echo number_format($item19_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item19_alt" maxlength="5" name="item19_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item19_alt_bd) echo number_format($item19_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro19" name="valor_metro19" maxlength="6" autocomplete="off" value="<?php if ($valor_metro19_bd) echo number_format($valor_metro19_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item19_area_parc" name="item19_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area19" name="valor_area19" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow <?php if (!$input_local20_bd) { echo "hidden"; } ?> ">
                        <div class="divTableCell"><input type="text" class="local" id="input_local20" name="input_local20" maxlength="50" value="<?= $input_local20_bd; ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item20_comp" maxlength="5" name="item20_comp" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item20_comp_bd) echo number_format($item20_comp_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item20_alt" maxlength="5" name="item20_alt" maxlength="5" onkeyup="calcula_area_parc_multi();" autocomplete="off" value="<?php if ($item20_alt_bd) echo number_format($item20_alt_bd,2,'.',''); ?>" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro20" name="valor_metro20" maxlength="6" autocomplete="off" value="<?php if ($valor_metro20_bd) echo number_format($valor_metro20_bd,2,'.',''); ?>" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item20_area_parc" name="item20_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area20" name="valor_area20" autocomplete="off" readonly /></div>
                    </div>
                
                </div>
            </div>
            
            <div class="plus center"><img title="Adicionar Campos" src="./images/plus.png" width="28px" style="margin-top:30px"></div>
            
            
            <div class="div_obs">
                <label for="obs" class="obs_label text-primary">OBSERVAÇÕES</label>
                <textarea class="obs" id="obs" name="obs" rows="4" placeholder="Escreva observações"><?= $obs_bd; ?></textarea>
            </div>
            

            <div class="divTableRow pagto">
            
              <!-- ESQUERDA -->
              <div class="divTableCell pagto-left">
                <div class="pagto-controls">
                  <select id="select_pagto_desc"
                          name="select_pagto_desc"
                          class="select_pagto_desc center"
                          onchange="muda_desconto(<?= (float)$valor_total_bd; ?>)">
                    <option value="0">Desc.</option>
            
                    <?php for ($v=1; $v<=50; $v++) { ?>
                      <option value="<?=$v?>"<?php if ($select_pagto_desc == $v) echo " selected";?>>
                        <?=$v?>%
                      </option>
                    <?php } ?>
                  </select>
            
                  <select id="select_pagto_cartao"
                          name="select_pagto_cartao"
                          class="select_pagto_cartao center">
                    <option value="0">À VISTA</option>
            
                    <?php for ($c=1; $c<=10; $c++) { ?>
                      <option value="<?=$c?>"<?php if ($select_pagto_cartao == $c) echo " selected";?>>
                        <?=$c?>x
                      </option>
                    <?php } ?>
                  </select>
                </div>
              </div>
            
              <!-- DIREITA -->
              <div class="divTableCell right multi pagto-right">
                <div class="pagto-totais">
                  <input type="text"
                         class="input_area_total_edit"
                         id="area_total"
                         name="area_total"
                         readonly
                         autocomplete="off" />
            
                  <input type="text"
                         class="input_valor_total"
                         id="valor_total"
                         name="valor_total"
                         readonly
                         autocomplete="off" />
                </div>
              </div>
            
            </div>



            <div class="salvar">
                <input class="button salvar" id="salvar_submit" name="salvar_submit" onclick="return verifica_submit(event);" type="submit" value="SALVAR">
            </div>
    </form>
      </div>
    </div>
  </div>
</main>
<script src="./js/jquery.js"></script><script src="./js/jquery-ui.js"></script><script src="./js/jquery.mask.js" data-autoinit="true"></script><script src="./js/gagarin_multi.js"></script><script>calcula_area_parc_multi();</script>
<?php include __DIR__ . '/inc/footer.php'; ?>
