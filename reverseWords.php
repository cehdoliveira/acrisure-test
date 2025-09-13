<?php

function reverseWords($str)
{
    // Divide a string em caracteres
    $chars = str_split($str);
    $result = [];
    $wordStart = 0;

    for ($i = 0; $i <= strlen($str); $i++) {
        // Se encontramos um espaço ou chegamos ao final da string
        if ($i == strlen($str) || $chars[$i] == ' ') {
            // Se há uma palavra para inverter
            if ($i > $wordStart) {
                // Extrai a palavra
                $word = substr($str, $wordStart, $i - $wordStart);
                // Inverte a palavra e adiciona ao resultado
                $result[] = strrev($word);
            }

            // Se não estamos no final, adiciona o espaço
            if ($i < strlen($str)) {
                $result[] = ' ';
            }

            // Atualiza o início da próxima palavra (pula espaços consecutivos)
            $wordStart = $i + 1;
        }
    }

    return implode('', $result);
}
