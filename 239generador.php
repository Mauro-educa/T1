<?php

function letraRandom($esMayus=true)
{
    if ($esMayus) {
        $letra = rand(65, 90);
    } else {
        $letra = rand(97, 122);
    }

    return chr($letra);
}

echo letraRandom(false);

?>