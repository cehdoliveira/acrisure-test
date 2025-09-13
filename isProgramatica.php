<?php

function isProgramatica($texto)
{
    // Converter para minúsculas para facilitar a comparação
    $texto = strtolower($texto);

    // Remover caracteres que não são letras (números, pontuação, espaços)
    $texto = preg_replace('/[^a-z]/', '', $texto);

    // Array com todas as letras do alfabeto
    $alfabeto = range('a', 'z');

    // Verificar se todas as letras do alfabeto estão presentes no texto
    foreach ($alfabeto as $letra) {
        if (strpos($texto, $letra) === false) {
            return false;
        }
    }

    return true;
}