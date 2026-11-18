<?php

$numeros = $_POST["numeros"];

$arrNumeros = explode(" ", $numeros);

$arrImpares = [];
for ($i = 0; $i < count($arrNumeros); $i++) {
    echo $arrNumeros[$i];
    echo getType($arrNumeros[$i]);
    if (ctype_digit($arrNumeros[$i])) {
        if ($arrNumeros[$i] % 2 != 0) {
            array_push($arrImpares, $arrNumeros[$i]);
        }
    }
}
$numerosImpares = implode(" ", $arrImpares);

echo " $numerosImpares";

?>