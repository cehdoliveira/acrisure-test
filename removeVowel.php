<?php

function removeVowel($text)
{
    // Define as vogais em minúsculas e maiúsculas
    $vowels = ['a', 'e', 'i', 'o', 'u', 'A', 'E', 'I', 'O', 'U'];

    // Remove todas as vogais do texto
    return str_replace($vowels, '', $text);
}