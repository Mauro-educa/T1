<?php


function cifradoCesar($frase = "", $desplazamiento = 0)
{


    $arr = str_split($frase);
    $fraseCifrada = "";
    for ($i = 0; $i < count($arr); $i++) {

        $valorAscii = ord($arr[$i]);
        $caracterCifrado = $valorAscii + $desplazamiento;
        $fraseCifrada .= chr($caracterCifrado);

    }
    echo $fraseCifrada;
}
$frase = "esto es una frase";
$desplazamiento = 1;
cifradoCesar($frase, $desplazamiento);
?>