<?php

function countCharacters($text)
{
    // Remove espaços e pontuação, mantém apenas letras e números
    $cleanText = preg_replace('/[^a-zA-Z0-9]/u', '', $text);

    // Converte para minúsculas para tratar maiúsculas e minúsculas como iguais
    $cleanText = strtolower($cleanText);

    // Converte para array de caracteres e remove duplicatas
    $uniqueChars = array_unique(str_split($cleanText));

    // Retorna a quantidade de caracteres únicos
    return count($uniqueChars);
}
