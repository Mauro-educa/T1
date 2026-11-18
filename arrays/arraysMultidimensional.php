<?php

$personas = array(
    array("Nombre" => "Juan", "Edad" => 25),
    array("Nombre" => "María")
);
foreach ($personas as $fila) { 
      foreach ($fila as $elemento) {
                echo $elemento . " "; 
      }
      echo "<br>"; // Salto de línea al final de cada fila
}
echo $personas[0]["Edad"];

echo $personas[1]["Edad"];

?>