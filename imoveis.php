<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false); // legado IE (opcional)
header("Pragma: no-cache");
header("Expires: 0");

date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');

// Garante sessão ativa antes de acessar $_SESSION
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

require('conexao.php');

if(isset($_SESSION['usuario_redeecia']) && $_SESSION['usuario_redeecia']!='' && $_SESSION['site_redeecia']=='redeecia') {
} else {
  header('location:login.php');
  die();
}

$page_title = 'Rede&Cia - Imóveis';
$active_nav = 'imoveis';
include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/navbar.php';
?>

<style>
  /* Remove folga inferior específica desta página */
  main{padding-bottom:0 !important;
      font-size: smaller;
      padding: 0px;
  }
  main .card:last-child{margin-bottom:0 !important;}
  
/* Oculta colunas R$/m² e R$ no celular */
  @media (max-width: 991.98px){
    .hide-mobile { display: none !important; }
  }
  
  @media (min-width: 779.98px){
    main{padding-bottom:0 !important;
          font-size: medium;
          padding: 0px;
    }
  }
  
</style>

<main class="pt-3 pb-0">
  <div class="container page-narrow">
      
    <div class="alert alert-danger alert-dismissible" id="error_cliente" style="display:none;">
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
    </div>

    <div class="alert alert-success alert-dismissible" id="success_cliente" style="display:none;">
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
    </div>

    <div class="div-flex mb-2">
      <img src="./images/loader.gif" class="loader" alt="loader" width="80" style="display:none;" />
    </div>

    <!-- Modal -->
    <div class="modal fade bd-carregamento-modal-lg" id="ModalCentralizado" tabindex="-1" role="dialog" aria-labelledby="TituloModalCentralizado" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="ModalCentralizado">VALORES DE CORTE</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
          </div>
          
          <div class="topo_corte">
              <div>PRÉDIO:<span id="predio"></span></div>
              <div>CLIENTE:<span id="cliente"></span></div>
              
              <div>
                  MALHA:<span id="malha" style="padding-right:40px"></span>
                  COR:<span id="cor" style="padding-right:40px"></span>
                  GANCHO:<span id="gancho"></span>
              </div>
              
          </div>

          <div class="modal-body">
                <div class="divTabela blueTabela dados_corte">
                    <div class="divTabelaHeading menu_corte">
                    </div>
                    
                </div>
                
                <div class="divTableCell center_btn">
                    <button type="button" class="btn btn-secondary center" data-bs-dismiss="modal">Fechar</button>
                </div>
              
          </div>
        </div>
      </div>
    </div>

    <?php
$sql_predio0 = mysqli_query($con, "SELECT * FROM `predio` ORDER BY `nome_predio`");
$num_rows_predio = $sql_predio0 ? mysqli_num_rows($sql_predio0) : 0;
?>

<div class="card_imoveis shadow-sm border-0">
  <div class="card-body">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
      <h5 class="m-0 fw-bold">Imóveis cadastrados</h5>
      
          <div class="d-flex align-items-center gap-2">
        
            <!-- BOTÃO CSV -->
            <a href="export_imoveis_csv.php" class="btn btn-sm btn-outline-success">
              ⬇️ Exportar
            </a>
        
            <div class="small text-secondary">
              Total: <span class="fw-semibold"><?= (int)$num_rows_predio ?></span>
            </div>
        
          </div>
  
    </div>

    <?php if ($num_rows_predio): ?>
      <div class="table-responsive table-scroll">
         <table class="table table-light table-striped table-hover table-sm align-middle mb-0">
          <thead>
            <tr>
              <th class="text-center">Prédio</th>
              <th class="text-center hide-mobile">R$/m²</th> <th class="text-center">m²</th>
              <th class="text-end hide-mobile">R$</th> <th class="text-center">Edit</th>
              <th class="text-center">Dup.</th>
              <th class="text-center">Orçar</th>
              <th class="text-center">Del.</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($sql_predio = mysqli_fetch_assoc($sql_predio0)): 
              $id_predio = (int)$sql_predio["id"];
              $nome_predio = (string)$sql_predio["nome_predio"];
              $cliente = (string)$sql_predio["cliente"];
              $area_total = (float)$sql_predio["area_total"];
              $valor_metro = (string)$sql_predio["valor_metro"];
              $valor_total = (float)$sql_predio["valor_total"];
              $select_pagto_desc = (int)$sql_predio["select_pagto_desc"];
              $select_pagto_cartao = (int)$sql_predio["select_pagto_cartao"];
        
              $is_multi = (!$valor_metro || $valor_metro === '0.00' || $valor_metro === 0 || $valor_metro === 0.0);
        
              $valor_total_desc = $valor_total;
              if ($select_pagto_desc > 0) {
                $valor_total_desc = $valor_total - ($valor_total * $select_pagto_desc / 100.0);
              }
        
              $row_class = ($cliente === 'NOVO CLIENTE') ? 'table-success' : '';
            ?>
              <tr class="<?= $row_class ?>">
                <td class="text-start"><?= htmlspecialchars($nome_predio, ENT_QUOTES, 'UTF-8') ?></td>
                
                <td class="text-center hide-mobile">
                  <?php if (!$is_multi): ?>
                    <?= number_format((float)$valor_metro, 2, '.', '') ?>
                  <?php else: ?>
                    <span class="badge text-bg-secondary">Multi</span>
                  <?php endif; ?>
                </td>
        
                <td class="text-center">
                  <?= number_format($area_total, 2, '.', '') ?>
                  <button type="button" class="btn btn-sm ms-2" onclick="Corte(<?= $id_predio ?>)" title="Valores de Corte">
                    <img src="./images/tesoura.png" width="18" alt="Corte">
                  </button>
                </td>
        
                <td class="text-end hide-mobile"><?= number_format($valor_total, 2, ',', '.') ?></td>
        
                <td class="text-center">
                  <form action="<?= $is_multi ? 'editar_multi.php' : 'editar.php' ?>" method="POST" class="d-inline">
                    <input type="hidden" name="id_predio" value="<?= $id_predio ?>">
                    <button class="btn btn-sm" type="submit" title="Editar">
                      <img width="16" src="./images/edit.png" alt="Editar">
                    </button>
                  </form>
                </td>
        
                <td class="text-center">
                  <form action="duplicar.php" method="POST" class="d-inline">
                    <input type="hidden" name="id_predio" value="<?= $id_predio ?>">
                    <button class="btn btn-sm" type="submit" title="Duplicar">
                      <img width="18" src="./images/duplicate.png" alt="Duplicar">
                    </button>
                  </form>
                </td>
        
                <td class="text-center">
                  <a class="btn btn-sm" target="_blank"
                     href="<?= $is_multi ? ('gera_pdf_multi.php?id=' . $id_predio) : ('gera_pdf.php?id=' . $id_predio) ?>"
                     title="Orçamento">
                    <img width="18" src="./images/pdf.png" alt="PDF">
                  </a>
                </td>
        
                <td class="text-center">
                  <form method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja EXCLUIR o Prédio: <?= addslashes($nome_predio) ?>?');">
                    <input type="hidden" name="delete_id" value="<?= $id_predio ?>">
                    <button class="btn btn-sm" type="submit" title="Excluir">
                      <img width="16" src="./images/cancel.png" alt="Excluir">
                    </button>
                  </form>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="alert alert-secondary mb-0">Sem registros.</div>
    <?php endif; ?>
  </div>
</div>

<?php
$delete_id = isset($_POST["delete_id"]) ? (int)$_POST["delete_id"] : 0;
if ($delete_id > 0) {
  // delete safe
  if ($stmtDel = mysqli_prepare($con, "DELETE FROM `predio` WHERE id=?")) {
    mysqli_stmt_bind_param($stmtDel, "i", $delete_id);
    mysqli_stmt_execute($stmtDel);
    mysqli_stmt_close($stmtDel);
  } else {
    mysqli_query($con, "DELETE FROM `predio` WHERE id=" . $delete_id);
  }
  echo "<script>document.location.href='imoveis.php'</script>";
  exit;
}
?>


  </div>
</main>

<!-- JS base (mantém seus arquivos locais) -->
<script src="./js/jquery.js"></script>
<script src="./js/jquery-ui.js"></script>

<!-- Bootstrap JS PRECISA estar disponível antes do Corte() -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function Corte(id) {
        var fieldid = id;

        $.ajax({
    	    url: 'save.php',
    		type: 'POST',
    		data: {
    			type:8,
    			fieldid: fieldid
    		},
    		cache: false,
    		success: function(dataResult){
    		    const obj = JSON.parse(dataResult);
    		    
    		    const modalEl = document.getElementById('ModalCentralizado');
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();

                $('#predio').html(obj["nome_predio"]);
                $('#cliente').html(obj["cliente"]);
                $('#malha').html(obj["malha"]);
                $('#cor').html(obj["cor"]);
                $('#gancho').html(obj["gancho"]);
                
                $('.dados_corte').html('');
                $('.dados_corte').append('<div class="divTabelaHeading menu_corte"></div>');
                
                $('.menu_corte').append('<div class="divTabelaRow"><div class="divTabelaHead">LOCAL</div><div class="divTabelaHead">COMP. / CORTE</div><div class="divTabelaHead">ALT. / CORTE</div></div>');
                
                for (c=1; c<=20; c++) {
                    if (obj["input_local"+c]!='') {
                        $('.dados_corte').append('<div class="divTableRow"><div class="divTableCell" id="local' + c + '"></div><div class="divTableCell" id="comp_corte' + c + '"></div><div class="divTableCell" id="alt_corte' + c + '"></div></div>');
                    }
                    
                    $('#local'+c).html(obj["input_local"+c]);
                    
                    var item_comp = "item" + c + "_comp";
                    var item_alt = "item" + c + "_alt";
                    
                    var comp = 1.2*obj[item_comp];
                    var alt = 1.2*obj[item_alt];
                    
                    var obj_comp = obj[item_comp];
                    var obj_alt = obj[item_alt];

                    //setTimeout(() => {
                    $('#comp_corte'+c).html(parseFloat(obj_comp).toFixed(2) + " » " + comp.toFixed(2));
                    $('#alt_corte'+c).html(parseFloat(obj_alt).toFixed(2) + " » " + alt.toFixed(2));
                    //}, "0");
                }
    		},
	    
            beforeSend: function(){
                $('.loader').css({display:'block'});
            }
      
        }).done(function() {
            $('.loader').css({display:'none'});

        });
    }
</script>

<?php
// Evita duplicar o bundle (já carregamos acima para o Corte)
$include_bootstrap_js = false;
include __DIR__ . '/inc/footer.php';
?>
