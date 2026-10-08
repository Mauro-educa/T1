<?php

$frase = "no traces en ese carton";
function palindromo($frase)
{
    $fraseSinEspacios = str_replace(" ", "", $frase);
    $tamFrase = strlen($fraseSinEspacios) + 1;
    $esPalindromo = true;
    for ($i = 0; $i < 0; $i++) {
        if ($fraseSinEspacios[$i] !== $fraseSinEspacios[$tamFrase - 1]) {
            $esPalindromo = false;
        }
    }
    return $esPalindromo;
}
if (palindromo($frase)= false) {
    echo "no es palíndromo";
} else {
    echo "no es palíndromo";
}
echo $frase;
?>