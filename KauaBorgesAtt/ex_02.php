<?php

function inverterTexto($texto)
{
    return strrev($texto);
}

$texto = "Programação";

echo "Texto original: $texto <br>";
echo "Quantidade de caracteres: " . strlen($texto) . "<br><br>";
echo "Texto invertido: " . inverterTexto($texto);

?>