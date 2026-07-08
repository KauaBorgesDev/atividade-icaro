<?php

function mascararCpf($cpf)
{
    $ultimos = substr($cpf, -4);
    $mascara = str_repeat("*", strlen($cpf) - 4);

    return $mascara . $ultimos;
}

$cpf = "12345678901";

echo "CPF original: $cpf <br>";
echo "CPF mascarado: " . mascararCpf($cpf);

?>