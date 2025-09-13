<?php

function closeSum($number)
{
    // Converte o número para string para facilitar o acesso aos dígitos
    $digits = str_split((string)$number);
    $length = count($digits);
    $sum = 0;

    // Percorre da extremidade para o centro
    for ($i = 0; $i < ceil($length / 2); $i++) {
        $leftIndex = $i;
        $rightIndex = $length - 1 - $i;

        if ($leftIndex == $rightIndex) {
            // Dígito do meio (para números ímpares)
            $sum += (int)$digits[$leftIndex];
        } else {
            // Forma um número com o dígito da esquerda e da direita
            $pairedNumber = (int)($digits[$leftIndex] . $digits[$rightIndex]);
            $sum += $pairedNumber;
        }
    }

    return $sum;
}
