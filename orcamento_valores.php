<?php

function orcamentoNumero($valor): float
{
    $valor = trim((string)$valor);
    if (strpos($valor, ',') !== false) {
        $valor = str_replace(['.', ' '], '', $valor);
        $valor = str_replace(',', '.', $valor);
    } elseif (preg_match('/^-?\d{1,3}(?:\.\d{3})+\.\d{2}$/', $valor)) {
        // A máscara de medidas e preços usa ponto para milhar e decimal.
        $valor = str_replace('.', '', substr($valor, 0, -3)) . substr($valor, -3);
    }

    return is_numeric($valor) ? (float)$valor : 0.0;
}
