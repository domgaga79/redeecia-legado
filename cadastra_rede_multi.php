<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');

require('conexao.php');

if (!isset($_SESSION['usuario_redeecia']) || $_SESSION['usuario_redeecia']==='' || !isset($_SESSION['site_redeecia']) || $_SESSION['site_redeecia']!=='redeecia') {
    header('location:login.php');
    exit;
}

// Helpers (sem mudar a lógica; só evita notices e SQL injection)
function post_str(string $key): string {
    return isset($_POST[$key]) ? (string)$_POST[$key] : '';
}

function bind_params(mysqli_stmt $stmt, string $types, array $params): void {
    $bind = [$types];
    foreach ($params as $k => $v) {
        $bind[] = $params[$k]; // cópia
    }
    // bind_param exige referências
    $refs = [];
    foreach ($bind as $k => &$v) {
        $refs[$k] = &$v;
    }
    call_user_func_array([$stmt, 'bind_param'], $refs);
}




function toFloat($v) {
    if ($v === null || $v === '') return 0;
    if (strpos($v, ',') !== false) {
        $v = str_replace('.', '', $v);
        $v = str_replace(',', '.', $v);
    }
    return (float)$v;
}




function js_alert_and_redirect(string $msg, string $to): void {
    $msg = str_replace(['\\', "'"], ['\\\\', "\\'"], $msg);
    echo "<script>alert('{$msg}')</script>";
    echo "<script>document.location.href = '{$to}'</script>";
}

    $cliente = post_str('cliente');
    $nome_predio = post_str('nome_predio');
    $endereco = post_str('endereco');

    $malha = post_str('malha');
    $cor = post_str('cor');

    $gancho = post_str('gancho');
    $obs = post_str('obs');

    $select_pagto_desc = post_str('select_pagto_desc');
    $select_pagto_cartao = post_str('select_pagto_cartao');

    $input_local = [];
    for ($i=1; $i<=20; $i++) { $input_local[$i] = post_str('input_local'.$i); }

    $item_comp = $item_alt = $item_area_calc = [];
    for ($i=1; $i<=20; $i++) {
        
        $item_comp[$i] = toFloat(post_str('item'.$i.'_comp'));
        $item_alt[$i]  = toFloat(post_str('item'.$i.'_alt'));
        
        // Mantém a regra atual: PHP faz a conta do jeito original (sem normalizar vírgula/ponto agora)
        $item_area_calc[$i] = (float)$item_comp[$i] * (float)$item_alt[$i];
    }

    $valor_metro_item = [];
    for ($i=1; $i<=20; $i++) { $valor_metro_item[$i] = toFloat(post_str('valor_metro'.$i)); }
    
    $valor_metro = toFloat(post_str('valor_metro'));
    
    
    
    $area_total_calc = 0;
    for ($i=1; $i<=20; $i++) {
        $area_total_calc += (float)$item_area_calc[$i];
    }
    
    
    
    // mantém valor numérico real
    $area_total_calc = round($area_total_calc, 2);
    
    // calcula com precisão
    $valor_total = $area_total_calc * $valor_metro;
    
    // só formata na saída (banco)
    $valor_total = number_format($valor_total, 2, '.', '');
    $area_total_calc = number_format($area_total_calc, 2, '.', '');
    


    $cols = [
        'cliente',
        'nome_predio',
        'endereco',
        'malha',
        'cor',
        'input_local1',
        'input_local2',
        'input_local3',
        'input_local4',
        'input_local5',
        'input_local6',
        'input_local7',
        'input_local8',
        'input_local9',
        'input_local10',
        'input_local11',
        'input_local12',
        'input_local13',
        'input_local14',
        'input_local15',
        'input_local16',
        'input_local17',
        'input_local18',
        'input_local19',
        'input_local20',
        'item1_comp',
        'item1_alt',
        'item1_area_parc',
        'item2_comp',
        'item2_alt',
        'item2_area_parc',
        'item3_comp',
        'item3_alt',
        'item3_area_parc',
        'item4_comp',
        'item4_alt',
        'item4_area_parc',
        'item5_comp',
        'item5_alt',
        'item5_area_parc',
        'item6_comp',
        'item6_alt',
        'item6_area_parc',
        'item7_comp',
        'item7_alt',
        'item7_area_parc',
        'item8_comp',
        'item8_alt',
        'item8_area_parc',
        'item9_comp',
        'item9_alt',
        'item9_area_parc',
        'item10_comp',
        'item10_alt',
        'item10_area_parc',
        'item11_comp',
        'item11_alt',
        'item11_area_parc',
        'item12_comp',
        'item12_alt',
        'item12_area_parc',
        'item13_comp',
        'item13_alt',
        'item13_area_parc',
        'item14_comp',
        'item14_alt',
        'item14_area_parc',
        'item15_comp',
        'item15_alt',
        'item15_area_parc',
        'item16_comp',
        'item16_alt',
        'item16_area_parc',
        'item17_comp',
        'item17_alt',
        'item17_area_parc',
        'item18_comp',
        'item18_alt',
        'item18_area_parc',
        'item19_comp',
        'item19_alt',
        'item19_area_parc',
        'item20_comp',
        'item20_alt',
        'item20_area_parc',
        'valor_metro1',
        'valor_metro2',
        'valor_metro3',
        'valor_metro4',
        'valor_metro5',
        'valor_metro6',
        'valor_metro7',
        'valor_metro8',
        'valor_metro9',
        'valor_metro10',
        'valor_metro11',
        'valor_metro12',
        'valor_metro13',
        'valor_metro14',
        'valor_metro15',
        'valor_metro16',
        'valor_metro17',
        'valor_metro18',
        'valor_metro19',
        'valor_metro20',
        'area_total',
        'valor_metro',
        'valor_total',
        'select_pagto_desc',
        'select_pagto_cartao',
        'gancho',
        'obs'
    ];
    $placeholders = rtrim(str_repeat('?,', count($cols)), ',');
    $sql = "INSERT INTO predio (`" . implode('`,`', $cols) . "`) VALUES ($placeholders)";
    $stmt = mysqli_prepare($con, $sql);
    if (!$stmt) {
        js_alert_and_redirect('Erro ao preparar cadastro (SQL).', './imoveis.php');
        exit;
    }

    $values = [];
    $values[] = $cliente;
    $values[] = $nome_predio;
    $values[] = $endereco;
    $values[] = $malha;
    $values[] = $cor;
    for ($i=1; $i<=20; $i++) { $values[] = $input_local[$i]; }
    for ($i=1; $i<=20; $i++) { $values[] = $item_comp[$i]; $values[] = $item_alt[$i]; $values[] = number_format($item_area_calc[$i], 2, '.', ''); }
    for ($i=1; $i<=20; $i++) { $values[] = number_format($valor_metro_item[$i], 2, '.', ''); }
    $values[] = $area_total_calc;
    $values[] = number_format($valor_metro, 2, '.', '');
    $values[] = $valor_total;
    $values[] = $select_pagto_desc;
    $values[] = $select_pagto_cartao;
    $values[] = $gancho;
    $values[] = $obs;

    bind_params($stmt, str_repeat('d', count($values)), $values);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($ok) {
        js_alert_and_redirect('Cadastro prédio: `'.$nome_predio.'` realizado com Sucesso!', './imoveis.php');
    } else {
        js_alert_and_redirect('Erro ao salvar. Verifique os dados e tente novamente.', './imoveis.php');
    }

?>
