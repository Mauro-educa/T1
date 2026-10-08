<?php

$frase = "esto es una frase";
function caniRandom(){
$fraseImpares = "";
for ($i = 0; $i < strlen($frase); $i++) {
    $mayus=Rand(1,10);
    if ($frase[$i] !== " ") {
        if ($mayus >5) {
            $frase[$i] = strtoupper($frase[$i]);
        } else {
            $frase[$i] = strtolower($frase[$i]);
        }
    }
}
}
echo $frase;
?>