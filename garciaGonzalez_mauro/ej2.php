<?php

function numAleatorios(&$arrN, $min, $max, $cant, $puedeRepetir)
{
    
    for ($i = 0; $i < $cant; $i++) {

        $numeroRandom = rand($min, $max);
        if ($puedeRepetir || !in_array($numeroRandom, $arrN)) {
            array_push($arrN, $numeroRandom);
        }

    }
    print_r($arrN);
    return $arrN;

}

?>