<?php

$numeros = $_POST["numeros"];

$arrNumeros = explode(" ", $numeros);

$arrImpares = [];
for ($i = 0; $i < count($arrNumeros); $i++) {
    if ($arrNumeros[$i] % 2 != 0) {
        array_push($arrImpares,$arrNumeros[$i]);
    }
}
$numerosImpares=implode(" ", $arrImpares );

echo " $numerosImpares";

?>