<?php

$frase = "esto es una frase";

// pone la primera letra de cada palabra en mayúscula y las demás en minúscula
echo ucwords($frase).  "<br>";

//devuelve el sting invertido
echo strrev($frase).  "<br>";
//devuelve el string  repetido n veces.
echo str_repeat($frase, 10).  "<br>";
//Devuelve el md5 del string, en forma de un número hexadecimal de 32 caracteres.
echo md5($frase).  "<br>";
?>