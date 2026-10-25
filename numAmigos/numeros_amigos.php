<?php
    $StrNumero1 = $_POST["numero1"];
    $sumaDivisores1 = 0;
    $StrNumero2 = $_POST["numero2"];
    $sumaDivisores2 = 0;
    $numero1=intval($StrNumero1);
    $numero2=intval($StrNumero2);
    
if (isset($numero1, $numero2) && is_int($numero1) && is_int($numero2)) {

    for ($i = 1; $i < $numero1; $i++) {
        if ($numero1 % $i == 0) {
            $sumaDivisores1 += $i;
        }

    }
    for ($i = 1; $i < $numero2; $i++) {
        if ($numero2 % $i == 0) {
            $sumaDivisores2 += $i;
        }

    }
    if ($sumaDivisores2 == $numero1 && $sumaDivisores1 == $numero2) {
        echo $numero2 . " es numero amigo de  " . $numero1;
    } else {
        echo $numero2 . " NO es numero amigo de  " . $numero1;
    }
} else {
    echo " debes introducir dos números sin decimales";
}
?>