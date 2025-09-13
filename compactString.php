<?php

function compactString($str)
{
    if (empty($str)) {
        return "";
    }

    $result = "";
    $length = strlen($str);
    $currentChar = $str[0];
    $count = 1;

    for ($i = 1; $i < $length; $i++) {
        if ($str[$i] === $currentChar) {
            $count++;
        } else {
            // Adiciona o caractere atual e sua contagem ao resultado
            $result .= $currentChar . $count;
            // Atualiza para o próximo caractere
            $currentChar = $str[$i];
            $count = 1;
        }
    }

    // Adiciona o último caractere e sua contagem
    $result .= $currentChar . $count;

    return $result;
}