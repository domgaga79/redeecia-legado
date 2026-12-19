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

// Normaliza conexão
$db = $conn ?? $conexao ?? $con ?? null;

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
        }
    }
}

$page_title = 'Rede&Cia - Múltipla';
$active_nav = 'multi';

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
    <link rel="stylesheet" href="./css/style.css?v=<?php echo time(); ?>">
</head>
<body class="bg-body-tertiary">
<nav class="navbar navbar-expand-lg navbar-dark" style="background: MidnightBlue;">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <img src="./images/logo_redeecia.png" alt="Rede&Cia" style="height:28px;width:auto;">
            <span>Rede&Cia</span>
        </a>
        <div class="collapse navbar-collapse" id="navRede">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Cadastro</a></li>
                <li class="nav-item"><a class="nav-link active" href="multi.php">Múltipla</a></li>
                <li class="nav-item"><a class="nav-link" href="imoveis.php">Imóveis</a></li>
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
                <h5 class="fw-bold mb-3">Medição múltipla</h5>

                <?php if ($flash): ?>
                    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show" role="alert">
                        <?= $flash['msg'] ?>
                        <button type="button" class="btn-close" data-bs-alert="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="cadastra_rede_multi.php" method="post">
                    <p class="small text-primary">PRÉDIO
                        <input type="text" class="input_predio" id="nome_predio" name="nome_predio" maxlength="50" onkeyup="this.value=this.value.toUpperCase();" autocomplete="off" />
                    </p>
                    <p class="small text-primary">CLIENTE
                        <input type="text" class="input_cliente" id="cliente" name="cliente" maxlength="50" onkeyup="this.value=this.value.toUpperCase();" autocomplete="off" />
                    </p>
                    <p class="small text-primary">ENDEREÇO
                        <input type="text" class="input_endereco" id="endereco" name="endereco" maxlength="250" onkeyup="this.value=this.value.toUpperCase();" autocomplete="off" />
                    </p>
                    
                    <div class="row g-2 mb-3">
                        <div class="col-12">
                            <select name="malha" id="malha" class="form-select form-select-sm">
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
                        <div class="col-12">
                            <select name="cor" id="cor" class="form-select form-select-sm">
                                <option hidden value="">COR</option>
                                <option value="Branca">Branca</option>
                                <option value="Cinza">Cinza</option>
                                <option value="Preta">Preta</option>
                                <option value="Verde">Verde</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <select name="gancho" id="gancho" class="form-select form-select-sm">
                                <option hidden value="">GANCHO</option>
                                <option value="Nenhum">Nenhum</option>
                                <option value="Inox">Inox</option>
                                <option value="Galvanizado">Galvanizado</option>
                            </select>
                        </div>
                    </div>

                    <div class="divTable blueTable">
                        <div class="divTableHeading">
                            <div class="divTableRow">
                                <div class="divTableHead text-primary small">LOCAL</div>
                                <div class="divTableHead text-primary small">COMP.</div>
                                <div class="divTableHead text-primary small">ALT.</div>
                                <div class="divTableHead text-primary small">R$/M²</div>
                                <div class="divTableHead text-primary small">M²</div>
                                <div class="divTableHead text-primary small">R$</div>
                            </div>
                        </div>
                        
                        <div class="divTableBody">
                            <?php for ($i = 1; $i <= 20; $i++): 
                                $hiddenClass = ($i > 1) ? 'hidden' : ''; 
                            ?>
                            <div class="divTableRow <?= $hiddenClass ?>">
                                <div class="divTableCell"><input type="text" class="local" id="input_local<?= $i ?>" name="input_local<?= $i ?>" maxlength="50" /></div>
                                <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0,00" data-mask-reverse="true" id="item<?= $i ?>_comp" name="item<?= $i ?>_comp" onkeyup="calcula_area_parc_multi();" /></div>
                                <div class="divTableCell"><input type="text" inputmode="numeric" class="dados right simple-field-data-mask-reverse" data-mask="#.##0,00" data-mask-reverse="true" id="item<?= $i ?>_alt" name="item<?= $i ?>_alt" onkeyup="calcula_area_parc_multi();" /></div>
                                <div class="divTableCell"><input type="text" inputmode="numeric" class="dados_multi right simple-field-data-mask-reverse" data-mask="#.##0,00" data-mask-reverse="true" id="valor_metro<?= $i ?>" name="valor_metro<?= $i ?>" onkeyup="calcula_area_parc_multi();" /></div>
                                <div class="divTableCell"><input type="text" class="input_area_parc" id="item<?= $i ?>_area_parc" name="item<?= $i ?>_area_parc" readonly /></div>
                                <div class="divTableCell"><input type="text" class="input_area_parc_valor" id="valor_area<?= $i ?>" name="valor_area<?= $i ?>" readonly /></div>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <div class="div_obs mt-3">
                        <label for="obs" class="form-label small text-primary mb-1">OBSERVAÇÕES</label>
                        <textarea class="obs" id="obs" name="obs" rows="4" placeholder="Escreva observações"></textarea>
                    </div>

                    <div class="divTableRow pagto">
                        <div class="divTableCell">
                            <select id="select_pagto_desc" name="select_pagto_desc" class="select_pagto_desc center" onchange="muda_desconto()">
                                <option value="0">Desconto</option>
                                <?php for ($v=1; $v<=50; $v++) echo "<option value='$v'>$v%</option>"; ?>
                            </select>
                            
                            <select id="select_pagto_cartao" name="select_pagto_cartao" class="select_pagto_cartao center">
                                <option value="0">À Vista</option>
                                <?php for ($c=1; $c<=10; $c++) echo "<option value='$c'>{$c}x</option>"; ?>
                            </select>
                        </div>
                        <div class="divTableCell right multi">
                            <input type="text" class="input_area_total" id="area_total" name="area_total" readonly />
                            <input type="text" class="input_valor_total" id="valor_total" name="valor_total" readonly data-base="0" />
                        </div>
                    </div>

                    <div class="salvar mt-3">
                        <input class="button salvar" id="salvar_submit" name="salvar_submit" onclick="return verifica_submit(event);" type="submit" value="SALVAR">
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script src="./js/jquery.js"></script>
<script src="./js/jquery.mask.js"></script>
<script src="./js/gagarin_multi.js"></script>

<script>
    // Revela a próxima linha oculta ao clicar em qualquer campo "Local"
    $(document).on('click', '.local', function() {
        $(".divTableRow.hidden").first().removeClass("hidden");
    });

    // Remove aspas simples e duplas das observações
    $('#obs').on('input', function() {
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