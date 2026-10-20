<?php

const filas = 5;
for ($i = 0; $i < filas; $i++) {

    for ($j = 0; $j < filas - $i - 1; $j++) {


        echo "-";
    }
    echo "*";
    for ($j = 0; $j < $i * 2; $j++) {
        echo "-";


    }
    if ($i > 0) {
        echo "*";
    }

    echo "<br>";

}

for ($i = 0; $i < filas - 1; $i++) {

    for ($j = 0; $j < $i + 1; $j++) {


        echo "-";
    }
        echo "*";

    for ($j = 0; $j < filas+1  - $i * 2; $j++) {

        echo "-";
    }
    if($i < filas - 2){
        echo "*";
    }
        
    echo "<br>";

}
?>