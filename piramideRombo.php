<?php

  const filas = 5;
for ($i = 0; $i < filas; $i++) {

    for ($j = 0; $j <filas-$i-1; $j++) {

     
       echo "-";
    }

    for ($j = 0; $j < $i*2 +1 ; $j++) {
     
       echo "*";
    }
 echo "<br>";

}

for ($i = 0; $i < filas-1; $i++) {

    for ($j = 0; $j <$i+1; $j++) {

     
       echo "-";
    }

    for ($j = 0; $j < filas+(filas-3)-$i*2; $j++) {
     
       echo "*";
    }
 echo "<br>";

}
?>