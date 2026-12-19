<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require('conexao.php');
require('posts.php');

if (!isset($_SESSION['usuario_redeecia']) || $_SESSION['usuario_redeecia']==='' || !isset($_SESSION['site_redeecia']) || $_SESSION['site_redeecia']!=='redeecia') {
  header('location:login.php');
  exit;
}

// Normaliza conexão (algumas telas usam $con, outras $conexao, outras $conn)
$db = $conn ?? $conexao ?? $con ?? null;

// Delete (opcional) direto na lista desta página
$flash = null;
if ($db && isset($_POST['delete_id'])) {
  $delId = (int)$_POST['delete_id'];
  if ($delId > 0) {
    // prepared para evitar SQL injection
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

$page_title = 'Rede&Cia - Múltipla';
$active_nav = 'multi';

// Se existir estrutura de includes, usa. Senão, cai em fallback (não quebra em hospedagens simples)
$hasInc = file_exists(__DIR__ . '/inc/header.php') && file_exists(__DIR__ . '/inc/navbar.php') && file_exists(__DIR__ . '/inc/footer.php');
if ($hasInc) {
  include __DIR__ . '/inc/header.php';
  include __DIR__ . '/inc/navbar.php';
} else {
?><!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>
  <link rel="icon" href="./images/logo_redeecia.png" type="image/png">
  <link rel="stylesheet" href="./css/bootstrap.min.css">
  <link rel="stylesheet" href="./css/style.css?v=<?php echo @file_exists('./css/style.css') ? @filemtime('./css/style.css') : time(); ?>">
</head>
<body class="bg-body-tertiary">
<nav class="navbar navbar-expand-lg navbar-dark" style="background: MidnightBlue;">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
      <img src="./images/logo_redeecia.png" alt="Rede&Cia" style="height:28px;width:auto;">
      <span>Rede&Cia</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navRede" aria-controls="navRede" aria-expanded="false" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navRede">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Cadastro</a></li>
        <li class="nav-item"><a class="nav-link active" aria-current="page" href="multi.php">Múltipla</a></li>
        <li class="nav-item"><a class="nav-link" href="imoveis.php">Imóveis</a></li>
        <li class="nav-item"><a class="nav-link" href="trocar_senha.php">Usuários</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Sair</a></li>
      </ul>
    </div>
  </div>
</nav>
<?php } ?>

<main class="py-3">
  <div class="container page-narrow">
    <div class="card shadow-sm border-0 mb-3">
      <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
          <h5 class="m-0 fw-bold">Medição múltipla</h5>
        </div>

<?php if ($flash) { ?>
      <div class="alert alert-<?php echo htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8'); ?> alert-dismissible fade show" role="alert">
        <?php echo htmlspecialchars($flash['msg'], ENT_QUOTES, 'UTF-8'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
      </div>
    <?php } ?>

    

        <form action="cadastra_rede_multi.php" method="post">
            <p class="small text-primary">PRÉDIO
                <input type="text" class="input_predio" placeholder="Nome do Prédio e Apt." id="nome_predio" name="nome_predio" maxlength="50" onkeyup="this.value=this.value.toUpperCase();" autocomplete="off" />
            </p>
            <p class="small text-primary">CLIENTE
                <input type="text" class="input_cliente" placeholder="Nome do Cliente" id="cliente" name="cliente" maxlength="50" onkeyup="this.value=this.value.toUpperCase();" autocomplete="off" />
            </p>
            <p class="small text-primary">ENDEREÇO
                <input type="text" class="input_endereco" placeholder="Endereço do Prédio" id="endereco" name="endereco" maxlength="250" onkeyup="this.value=this.value.toUpperCase();" autocomplete="off" />
            </p>
            
            <div class="row g-2">
                <div class="col-12 col-sm-4">
                    <select id="malha" name="malha" class="form-select form-select-sm select_malha">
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

                <div class="col-12 col-sm-4">
                    <select id="cor" name="cor" class="form-select form-select-sm select_cor">
                      <option hidden value="">COR</option>
                      <option value="Branca">Branca</option>
                      <option value="Cinza">Cinza</option>
                      <option value="Preta">Preta</option>
                      <option value="Verde">Verde</option>
                    </select>
                </div>
                
                <div class="col-12 col-sm-4">
                    <select id="gancho" name="gancho" class="form-select form-select-sm select_gancho">
                      <option hidden value="">GANCHO</option>
                      <option value="Nenhum">Nenhum</option>
                      <option value="Inox">Inox</option>
                      <option value="Galvanizado">Galvanizado</option>
                    </select>
                </div>
                <div class="col-12 col-lg-3"></div>
            </div>
            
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
                        <div class="divTableCell"><input type="text" class="local" id="input_local1" name="input_local1" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item1_comp" maxlength="5" name="item1_comp" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item1_alt" maxlength="5" name="item1_alt" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro1" name="valor_metro1" maxlength="6" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item1_area_parc" name="item1_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area1" name="valor_area1" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local2" name="input_local2" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item2_comp" maxlength="5" name="item2_comp" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item2_alt" maxlength="5" name="item2_alt" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>

                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro2" name="valor_metro2" maxlength="6" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item2_area_parc" name="item2_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area2" name="valor_area2" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local3" name="input_local3" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item3_comp" maxlength="5" name="item3_comp" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item3_alt" maxlength="5" name="item3_alt" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>

                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro3" name="valor_metro3" maxlength="6" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item3_area_parc" name="item3_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area3" name="valor_area3" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local4" name="input_local4" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item4_comp" maxlength="5" name="item4_comp" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item4_alt" maxlength="5" name="item4_alt" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro4" name="valor_metro4" maxlength="6" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item4_area_parc" name="item4_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area4" name="valor_area4" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local5" name="input_local5" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item5_comp" maxlength="5" name="item5_comp" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item5_alt" maxlength="5" name="item5_alt" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro5" name="valor_metro5" maxlength="6" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item5_area_parc" name="item5_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area5" name="valor_area5" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local6" name="input_local6" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item6_comp" maxlength="5" name="item6_comp" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item6_alt" maxlength="5" name="item6_alt" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro6" name="valor_metro6" maxlength="6" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item6_area_parc" name="item6_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area6" name="valor_area6" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local7" name="input_local7" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item7_comp" maxlength="5" name="item7_comp" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item7_alt" maxlength="5" name="item7_alt" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro7" name="valor_metro7" maxlength="6" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item7_area_parc" name="item7_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area7" name="valor_area7" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local8" name="input_local8" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item8_comp" maxlength="5" name="item8_comp" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item8_alt" maxlength="5" name="item8_alt" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro8" name="valor_metro8" maxlength="6" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item8_area_parc" name="item8_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area8" name="valor_area8" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local9" name="input_local9" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item9_comp" maxlength="5" name="item9_comp" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item9_alt" maxlength="5" name="item9_alt" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro9" name="valor_metro9" maxlength="6" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item9_area_parc" name="item9_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area9" name="valor_area9" autocomplete="off" readonly /></div>
                    </div>
                    
                    <div class="divTableRow hidden">
                        <div class="divTableCell"><input type="text" class="local" id="input_local10" name="input_local10" maxlength="50" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item10_comp" maxlength="5" name="item10_comp" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="item10_alt" maxlength="5" name="item10_alt" onkeyup="calcula_area_parc_multi();" autocomplete="off" /></div>
                        
                        <div class="divTableCell"><input type="text" inputmode="numeric" onkeyup="calcula_area_parc_multi();" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0.00" data-mask-reverse="true" id="valor_metro10" name="valor_metro10" maxlength="6" autocomplete="off" /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc" id="item10_area_parc" name="item10_area_parc" autocomplete="off" readonly /></div>
                        <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area10" name="valor_area10" autocomplete="off" readonly /></div>
                    </div>
                
                </div>
            </div>
            
            <div class="div_obs">
                <label for="obs" class="form-label small text-primary mb-1 obs_label">OBSERVAÇÕES</label>
                <textarea class="obs" id="obs" name="obs" rows="4" placeholder="Escreva observações"></textarea>
            </div>
            
            
            <div class="divTableRow pagto">
                
                <div class="divTableCell">
                    <select id="select_pagto_desc" name="select_pagto_desc" class="select_pagto_desc center">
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
            
                <div class="divTableCell right multi">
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
  </div>

</main>

<script src="./js/jquery.js"></script>
    <script src="./js/jquery-ui.js"></script>
    <script src="./js/jquery.mask.js" data-autoinit="true"></script>
    <script src="./js/gagarin.js"></script>
    
    <script>
    
    function acende_hidden(){
        $(".divTableRow").next(".divTableRow.hidden:first").removeClass("hidden")
    }
    
    const boxes = document.getElementsByClassName('local');
    
    for (const box of boxes) {
        box.addEventListener('click', function onClick() {
            acende_hidden()
            return false
        });
    }
    
    $('#obs').on('input', function (e) {
        this.value = this.value.replace(/['"]/g, "");
    }); 
    
    document.getElementById("nome_predio").focus();
    
</script>

<?php
if ($hasInc) {
  include __DIR__ . '/inc/footer.php';
} else {
  echo '<script src="./js/bootstrap.bundle.min.js"></script></body></html>';
}
?>