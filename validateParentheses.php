<?php

function validateParentheses($str)
{
    $count = 0;

    // Percorre cada caractere da string
    for ($i = 0; $i < strlen($str); $i++) {
        $char = $str[$i];

        if ($char === '(') {
            // Incrementa o contador para parênteses de abertura
            $count++;
        } elseif ($char === ')') {
            // Decrementa o contador para parênteses de fechamento
            $count--;

            // Se o contador fica negativo, significa que há um parênteses de fechamento sem abertura
            if ($count < 0) {
                return false;
            }
        }
        // Ignora outros caracteres que não sejam parênteses
    }

    // Os parênteses estão balanceados se o contador é zero
    return $count === 0;
}
