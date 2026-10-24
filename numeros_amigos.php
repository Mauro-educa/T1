<?php

$numero1 = 220;
$sumaDivisores1 = 0;
$numero2 = 284;
$sumaDivisores2 = 0;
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
    echo $numero2." es numero amigo de  ".$numero1;
}
else{
    echo $numero2." NO es numero amigo de  ".$numero1;
}
?>