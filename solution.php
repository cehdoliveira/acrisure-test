<?php

function solution($str, $ending)
{
    // Se o sufixo for vazio, sempre retorna true
    if ($ending === '') {
        return true;
    }

    // Se o sufixo for maior que a string, não pode terminar com ele
    if (strlen($ending) > strlen($str)) {
        return false;
    }

    // Verifica se a string termina com o sufixo especificado
    return substr($str, -strlen($ending)) === $ending;
}
