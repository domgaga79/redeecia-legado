<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');

require('conexao.php');
//require('functions.inc.php');
require('posts.php');

// Normaliza conexão (algumas telas usam $con, outras $conexao, outras $conn)
$db = $conn ?? $conexao ?? $con ?? null;

// Delete (opcional) direto na lista desta página
$flash = null;
if ($db && isset($_POST['delete_id'])) {
  $delId = (int)$_POST['delete_id'];
  if ($delId > 0) {
    if ($stmt = mysqli_prepare($db, "DELETE FROM predio WHERE id = ?")) {
      mysqli_stmt_bind_param($stmt, "i", $delId);
      if (mysqli_stmt_execute($stmt)) {
        $flash = ['type' => 'success', 'msg' => 'Registro excluído com sucesso.'];
      } else {
        $flash = ['type' => 'danger', 'msg' => 'Erro ao excluir registro.'];
      }
      mysqli_stmt_close($stmt);
    } else {
      $flash = ['type' => 'danger', 'msg' => 'Erro ao preparar exclusão.'];
    }
  }
}

if(isset($_SESSION['usuario_redeecia']) && $_SESSION['usuario_redeecia']!='' && $_SESSION['site_redeecia']=='redeecia') {

}else{
   header('location:login.php');
   die();
}
?>

<?php
$page_title = 'Rede&Cia - Cadastro';
$active_nav = 'home';
include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/navbar.php';
?>
<main class="py-3">
  <div class="container page-narrow">
    <div class="text-center mb-3">
      <a href="./"><img src="./images/logo_redeecia.png" alt="Rede&Cia" class="logo img-fluid" style="max-height:120px"></a>
    </div>
    <div class="card shadow-sm border-0">
      <div class="card-body">


        <form action="cadastra_rede.php" method="post">
          <div class="row g-2">

              <label for="nome_predio" class="form-label small text-primary mb-1">PRÉDIO</label>
              <input type="text" class="form-control form-control-sm input_predio" placeholder="Nome do Prédio e Apt." id="nome_predio" name="nome_predio" maxlength="50" onkeyup="this.value=this.value.toUpperCase();" autocomplete="off" />


              <label for="cliente" class="form-label small text-primary mb-1">CLIENTE</label>
              <input type="text" class="form-control form-control-sm input_cliente" placeholder="Nome do Cliente" id="cliente" name="cliente" maxlength="50" onkeyup="this.value=this.value.toUpperCase();" autocomplete="off" />


              <label for="endereco" class="form-label small text-primary mb-1">ENDEREÇO</label>
              <input type="text" class="form-control form-control-sm input_endereco" placeholder="Endereço do Prédio" id="endereco" name="endereco" maxlength="250" onkeyup="this.value=this.value.toUpperCase();" autocomplete="off" />


                        <div class="col-12 col-lg-2 offset-lg-2 d-flex flex-column align-items-lg-end">
                          <label for="malha" class="form-label small text-primary mb-1 text-lg-end">MALHA</label>
                          <select style="max-width: 160px;" id="malha" name="malha" class="form-select form-select-sm select_malha ms-lg-auto">
                              <option hidden value="">MALHA</option>
                              <option value="tela">tela</option>
                              <option value="3">3</option>
                              <option value="5">5</option>
                              <option value="7">7</option>
                              <option value="10">10</option>
                              <option value="12">12</option>
                              <option value="15">15</option>
                            </select>
                        </div>
            <div class="col-12 col-lg-2 d-flex flex-column align-items-lg-end">
                          <label for="cor" class="form-label small text-primary mb-1 text-lg-end">COR</label>
                          <select style="max-width: 160px;" id="cor" name="cor" class="form-select form-select-sm select_cor ms-lg-auto">
                              <option hidden value="">COR</option>
                              <option value="Branca">Branca</option>
                              <option value="Cinza">Cinza</option>
                              <option value="Preta">Preta</option>
                              <option value="Verde">Verde</option>
                            </select>
                        </div>
            <div class="col-12 col-lg-2 d-flex flex-column align-items-lg-end">
                          <label for="gancho" class="form-label small text-primary mb-1 text-lg-end">GANCHO</label>
                          <select style="max-width: 160px;" id="gancho" name="gancho" class="form-select form-select-sm select_gancho ms-lg-auto">
                              <option hidden value="">GANCHO</option>
                              <option value="Nenhum">Nenhum</option>
                              <option value="Inox">Inox</option>
                              <option value="Galvanizado">Galvanizado</option>
                            </select>
                        </div>
            <div class="col-12 col-lg-4 d-flex flex-column align-items-lg-end">
                          <label for="valor_metro" class="form-label small text-primary mb-1 text-lg-end">R$/M²</label>
                          <input style="max-width: 260px;" type="text" inputmode="numeric" placeholder="Ex: 35,00" onkeyup="calcula_area_parc();" class="form-control form-control-sm dados simple-field-data-mask-reverse ms-lg-auto" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro" name="valor_metro" maxlength="5" autocomplete="off" />
                        </div>
          </div>

            
            <div class="table-scroll mt-3"><div class="divTable blueTable">
                    
                <div class="divTableHeading">
                    <div class="divTableRow">
                        <div class="divTableHead text-primary">LOCAL</div>
                        <div class="divTableHead text-primary">COMP.</div>
                        <div class="divTableHead text-primary">ALT.</div>
                        <div class="divTableHead text-primary">M²</div>
                        <div class="divTableHead text-primary">R$</div>
                    </div>
                </div>
                
                <div class="divTableBody">
                        
                    <div class="divTableRow">
                        <div class="divTableCell"><input type="text" class="local" id="input_local1" name="input_local1" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item1_comp" maxlength="5" name="item1_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item1_alt" maxlength="5" name="item1_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item1_area_parc" name="item1_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area1" name="valor_area1" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local2" name="input_local2" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item2_comp" maxlength="5" name="item2_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item2_alt" maxlength="5" name="item2_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item2_area_parc" name="item2_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area2" name="valor_area2" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local3" name="input_local3" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item3_comp" maxlength="5" name="item3_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item3_alt" maxlength="5" name="item3_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item3_area_parc" name="item3_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area3" name="valor_area3" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local4" name="input_local4" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item4_comp" maxlength="5" name="item4_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item4_alt" maxlength="5" name="item4_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item4_area_parc" name="item4_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area4" name="valor_area4" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local5" name="input_local5" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item5_comp" maxlength="5" name="item5_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item5_alt" maxlength="5" name="item5_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item5_area_parc" name="item5_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area5" name="valor_area5" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local6" name="input_local6" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item6_comp" maxlength="5" name="item6_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item6_alt" maxlength="5" name="item6_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item6_area_parc" name="item6_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area6" name="valor_area6" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local7" name="input_local7" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item7_comp" maxlength="5" name="item7_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item7_alt" maxlength="5" name="item7_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item7_area_parc" name="item7_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area7" name="valor_area7" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local8" name="input_local8" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item8_comp" maxlength="5" name="item8_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item8_alt" maxlength="5" name="item8_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item8_area_parc" name="item8_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area8" name="valor_area8" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local9" name="input_local9" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item9_comp" maxlength="5" name="item9_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item9_alt" maxlength="5" name="item9_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item9_area_parc" name="item9_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area9" name="valor_area9" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local10" name="input_local10" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item10_comp" maxlength="5" name="item10_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item10_alt" maxlength="5" name="item10_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item10_area_parc" name="item10_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area10" name="valor_area10" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local11" name="input_local11" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item11_comp" maxlength="5" name="item11_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item11_alt" maxlength="5" name="item11_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item11_area_parc" name="item11_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area11" name="valor_area11" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local12" name="input_local12" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item12_comp" maxlength="5" name="item12_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item12_alt" maxlength="5" name="item12_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item12_area_parc" name="item12_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area12" name="valor_area12" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local13" name="input_local13" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item13_comp" maxlength="5" name="item13_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item13_alt" maxlength="5" name="item13_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item13_area_parc" name="item13_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area13" name="valor_area13" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local14" name="input_local14" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item14_comp" maxlength="5" name="item14_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item14_alt" maxlength="5" name="item14_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item14_area_parc" name="item14_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area14" name="valor_area14" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local15" name="input_local15" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item15_comp" maxlength="5" name="item15_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item15_alt" maxlength="5" name="item15_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item15_area_parc" name="item15_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area15" name="valor_area15" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local16" name="input_local16" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item16_comp" maxlength="5" name="item16_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item16_alt" maxlength="5" name="item16_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item16_area_parc" name="item16_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area16" name="valor_area16" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local17" name="input_local17" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item17_comp" maxlength="5" name="item17_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item17_alt" maxlength="5" name="item17_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item17_area_parc" name="item17_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area17" name="valor_area17" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local18" name="input_local18" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item18_comp" maxlength="5" name="item18_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item18_alt" maxlength="5" name="item18_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item18_area_parc" name="item18_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area18" name="valor_area18" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local19" name="input_local19" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item19_comp" maxlength="5" name="item19_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item19_alt" maxlength="5" name="item19_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item19_area_parc" name="item19_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area19" name="valor_area19" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local20" name="input_local20" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item20_comp" maxlength="5" name="item20_comp" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item20_alt" maxlength="5" name="item20_alt" onkeyup="calcula_area_parc();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item20_area_parc" name="item20_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area20" name="valor_area20" autocomplete="off" readonly /></div>
                    </div>
                
                </div>
            </div></div>

            <div class="div_obs mt-3">
                <label for="obs" class="form-label small text-primary mb-1 obs_label">OBSERVAÇÕES</label>
                <textarea class="form-control obs" id="obs" name="obs" rows="3" placeholder="Escreva observações"></textarea>
            </div>
            
            
            <div class="divTableRow pagto mt-3">
                
                <div class="divTableCell">
                    <span class="small text-primary">PAGTO </span>
                    <select id="select_pagto_desc" name="select_pagto_desc" class="select_pagto_desc center" onchange=muda_desconto(<?= $valor_total_bd; ?>)>
                      <option value="0">Desconto</option>
                      
                       <?php for ($v=1; $v<=50; $v++) { ?>
                         <option value="<?= $v ?>"><?= $v ?>%</option>
                       <?php } ?>

                    </select>
                    
                    <select id="select_pagto_cartao" name="select_pagto_cartao" class="select_pagto_cartao center">
                      <option value="0">À Vista</option>
                      
                      <?php for ($c=1; $c<=10; $c++) { ?>
                        <option value="<?= $c ?>"><?= $c ?>x</option>
                      <?php } ?>
                      
                    </select>
                </div>
            
                <div class="divTableCell right">
                    <input type="text" class="input_area_total" id="area_total" name="area_total" readonly autocomplete="off" />

                    <input type="text" class="input_valor_total" id="valor_total" name="valor_total" readonly autocomplete="off" />
                </div>
            
            </div>
            
            <div class="salvar">
                <input class="button salvar" id="salvar_submit" name="salvar_submit" onclick="return verifica_submit(event);" type="submit" value="SALVAR">
            </div>
            
            
            
        </form>
      </div>
    </div>
<?php
  // Lista de medições padrão (exclui registros com colunas valor_metro1 preenchidas)
  $rowsPadrao = [];
  if ($db) {
    $sqlPadrao = "SELECT id, nome_predio, valor_metro, area_total, valor_total
                  FROM predio
                  WHERE (valor_metro1 IS NULL OR valor_metro1 = '' OR valor_metro1 = 0)
                  ORDER BY id DESC";
    if ($resP = mysqli_query($db, $sqlPadrao)) {
      while ($row = mysqli_fetch_assoc($resP)) {
        $rowsPadrao[] = $row;
      }
      mysqli_free_result($resP);
    }
  }

  if (!function_exists('fmt_brl')) {
    function fmt_brl($v) {
      $f = (float)str_replace(',', '.', (string)$v);
      return number_format($f, 2, ',', '.');
    }
  }
  if (!function_exists('fmt_area')) {
    function fmt_area($v) {
      $f = (float)str_replace(',', '.', (string)$v);
      return number_format($f, 2, '.', '');
    }
  }

  $totalPadrao = count($rowsPadrao);
?>

<?php if (!empty($flash)) { ?>
  <div class="alert alert-<?php echo htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8'); ?> py-2 mb-3" role="alert">
    <?php echo htmlspecialchars($flash['msg'], ENT_QUOTES, 'UTF-8'); ?>
  </div>
<?php } ?>

<!-- <div class="card shadow-sm border-0 mt-3">
  <div class="card-body">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
      <h5 class="m-0 fw-bold">Medições padrão cadastradas</h5>
      <div class="small text-secondary">
        Total: <span class="fw-semibold"><?php //echo $totalPadrao; ?></span>
      </div>
    </div>

    <div class="table-responsive table-scroll">
      <table class="table table-light table-striped table-hover table-sm align-middle mb-0" style="min-width: 920px;">
        <thead>
          <tr>
            <th>Prédio</th>
            <th class="text-center">R$/m²</th>
            <th class="text-center">m²</th>
            <th class="text-end">R$</th>
            <th class="text-center" style="width:56px;">Edit</th>
            <th class="text-center" style="width:56px;">Dup.</th>
            <th class="text-center" style="width:56px;">Orçar</th>
            <th class="text-center" style="width:56px;">Del.</th>
          </tr>
        </thead>
        <tbody>
          <?php //if ($totalPadrao === 0) { ?>
            <tr><td colspan="8" class="text-center text-secondary py-4">Nenhuma medição padrão cadastrada ainda.</td></tr>
          <?php //} //else {
            //foreach ($rowsPadrao as $r) {
              //$id = (int)$r['id'];
              //$predio = (string)($r['nome_predio'] ?? '');
              //$valorMetro = $r['valor_metro'] ?? '0';
              //$area = $r['area_total'] ?? '0';
              //$valorTotal = $r['valor_total'] ?? '0';
          ?>
            <tr>
              <td class="text-start"><?php //echo htmlspecialchars($predio, ENT_QUOTES, 'UTF-8'); ?></td>
              <td class="text-center"><?php //echo fmt_brl($valorMetro); ?></td>
              <td class="text-center"><?php //echo fmt_area($area); ?></td>
              <td class="text-end"><?php //echo fmt_brl($valorTotal); ?></td>

              <td class="text-center">
                <form action="editar.php" method="POST" class="d-inline">
                  <input type="hidden" name="id_predio" value="<?php echo $id; ?>">
                  <button class="btn btn-sm btn-outline-light" type="submit" title="Editar">
                    <img width="16" src="./images/edit.png" alt="Editar">
                  </button>
                </form>
              </td>

              <td class="text-center">
                <form action="duplicar.php" method="POST" class="d-inline">
                  <input type="hidden" name="id_predio" value="<?php echo $id; ?>">
                  <button class="btn btn-sm btn-outline-light" type="submit" title="Duplicar">
                    <img width="18" src="./images/duplicate.png" alt="Duplicar">
                  </button>
                </form>
              </td>

              <td class="text-center">
                <a class="btn btn-sm btn-outline-danger" target="_blank" href="gera_pdf.php?id=<?php echo $id; ?>" title="Orçamento">
                  <img width="18" src="./images/pdf.png" alt="PDF">
                </a>
              </td>

              <td class="text-center">
                <form method="POST" class="d-inline"
                      onsubmit="return confirm('Tem certeza que deseja EXCLUIR o Prédio: <?php echo htmlspecialchars(addslashes($predio), ENT_QUOTES, 'UTF-8'); ?>?');">
                  <input type="hidden" name="delete_id" value="<?php echo $id; ?>">
                  <button class="btn btn-sm btn-outline-danger" type="submit" title="Excluir">
                    <img width="18" src="./images/trash.png" alt="Excluir">
                  </button>
                </form>
              </td>
            </tr>
          <?php //} } ?>
        </tbody>
      </table>
    </div>

  </div>
</div> -->

  </div>
</main>

    <script src="./js/jquery.js"></script>
    <script src="./js/jquery-ui.js"></script>
    <script src="./js/gagarin.js"></script>
    <script src="./js/jquery.mask.js" data-autoinit="true"></script>
    
    <script>
    
    const boxes = document.getElementsByClassName('local');
    //boxes[0].addEventListener('click', function onClick() {
    //  acende_hidden()
    //})
    
    for (const box of boxes) {
        box.addEventListener('click', function onClick() {
            acende_hidden()
            return false
        });
    }
    
    document.getElementById("nome_predio").focus();
    </script>
<?php include __DIR__ . '/inc/footer.php'; ?>
