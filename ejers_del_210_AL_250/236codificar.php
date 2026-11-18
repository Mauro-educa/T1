<?php


function cifradoCesar($frase = "", $desplazamiento = 0)
{


    $arr = str_split($frase);
    $fraseCifrada = "";
    for ($i = 0; $i < count($arr); $i++) {
        $valorAscii = ord($arr[$i]);
        if (($valorAscii >= 65 && $valorAscii <= 90) || ($valorAscii >= 97 && $valorAscii <= 122)) {
            $caracterCifrado = $valorAscii + $desplazamiento;
            $fraseCifrada .= chr($caracterCifrado);
        } else {
            $caracterCifrado = $valorAscii;
            $fraseCifrada .= chr($caracterCifrado);
        }

    }
    echo $fraseCifrada;
}
$frase = "esto Ç es ]una . frase";
$desplazamiento = 1;
cifradoCesar($frase, $desplazamiento);
?>