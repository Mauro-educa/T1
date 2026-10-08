<?php

$frase = "Eesto es una frase";
function vocales($frase){
$e=0;
$a=0;
$i=0;
$o=0;
$u=0;

for ($j = 0; $j < strlen($frase); $j++) {
    if (ord($frase[$j])== 97 || ord($frase[$j])== 65) {
        $a++;
    } if (ord($frase[$j])== 101|| ord($frase[$j])== 69) {
        $e++;
    } if (ord($frase[$j])== 105|| ord($frase[$j])== 73) {
        $i++;
    } if (ord($frase[$j])== 111|| ord($frase[$j])== 79) {
        $o++;
    } if (ord($frase[$j])== 117|| ord($frase[$j])== 65) {
        $u++;
    }
}

echo "numero de aes: $a número de es $e número de ies $i número de oes $o número de ues $u";
}
vocales($frase);
?>