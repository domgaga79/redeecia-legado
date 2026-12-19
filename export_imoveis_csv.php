<?php
require('conexao.php');

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=imoveis_' . date('Y-m-d_H-i-s') . '.csv');

$output = fopen('php://output', 'w');

// cabeçalho CSV
fputcsv($output, [
  'ID',
  'Prédio',
  'Cliente',
  'Área Total',
  'Valor m²',
  'Valor Total',
  'Desconto %',
  'Cartão %'
]);

$sql = mysqli_query($con, "SELECT * FROM predio ORDER BY id DESC");

while ($row = mysqli_fetch_assoc($sql)) {

    fputcsv($output, [
        $row['id'],
        $row['nome_predio'],
        $row['cliente'],
        $row['area_total'],
        $row['valor_metro'],
        $row['valor_total'],
        $row['select_pagto_desc'],
        $row['select_pagto_cartao']
    ]);
}

fclose($output);
exit;