<?php

function analisarTexto($texto)
{
    $palavras = str_word_count($texto);
    $caracteres = strlen($texto);

    $vogais = preg_match_all("/[aeiouAEIOU]/", $texto);

    $consoantes = preg_match_all("/[bcdfghjklmnpqrstvwxyzBCDFGHJKLMNPQRSTVWXYZ]/", $texto);

    echo "Quantidade de palavras: $palavras <br>";
    echo "Quantidade de caracteres: $caracteres <br>";
    echo "Quantidade de vogais: $vogais <br>";
    echo "Quantidade de consoantes: $consoantes";
}

$texto = "Programacao em PHP";

echo "Texto: $texto <br><br>";

analisarTexto($texto);

?>