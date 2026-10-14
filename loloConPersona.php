<?php

include_once "Persona.php";

$lolo = new Persona("lOLo", "garcia",2020);
$lolo->getNacimiento();
echo "<br>";

$lolo->setNacimiento(2001);
echo $lolo->getNombre();
echo "<br>";

echo $lolo;

?>