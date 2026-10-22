<?php

function numAleatorios($arrN= [], $min=1, $max=50, $cant=10, $puedeRepetir=true)
{
    $arrN = [];
    for ($i = 0; $i < $cant; $i++) {

        $numeroRandom = rand($min, $max);
        if ($puedeRepetir || !in_array($numeroRandom, $arrN)) {
            array_push($arrN, rand($min, $max));
        }

    }
    print_r($arrN);
    return $arrN;

}

?>