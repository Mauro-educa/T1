<?php

  const filas = 3;


for ($i = 0; $i < filas; $i++) {

    for ($j = 0; $j <filas-$i-1; $j++) {

     
       echo "-";
    }

    for ($j = 0; $j < $i*2 +1 ; $j++) {
     
       echo "*";
    }
 echo "<br>";

}
?>