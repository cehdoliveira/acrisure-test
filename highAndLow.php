<?php

function highAndLow($numbers)
{
    // Converte a string em um array de números
    $numbersArray = array_map('intval', explode(' ', trim($numbers)));

    // Encontra o maior e menor número
    $max = max($numbersArray);
    $min = min($numbersArray);

    // Retorna no formato "maior menor"
    return $max . ' ' . $min;
}