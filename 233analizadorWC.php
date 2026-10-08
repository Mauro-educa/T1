<?php

$frase = "esto es una frase";

//función analizador imprime la cantidad de letras de cada palabra y letras en total
function analizador($frase){
$array = str_word_count($frase,1);
$fraseSinEspacios = str_replace(" ", "" ,$frase);
$tamFraseSinEspacios=strlen($fraseSinEspacios);
for ($i = 0; $i < count($array); $i++) {
echo $array[$i] . " cantidad de letras ".strlen($array[$i] )."<br>";

}
return "hay $tamFraseSinEspacios letras en la frase  <br> cantidad de palabras".str_word_count($frase);

}

echo analizador($frase);


?>