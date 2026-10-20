<?php
include_once "245EmpleadoSueldo.php";

$persona1 = new Empleado("pepe", "garcia", 1000);
$persona1->anadirTelefono(9333839);
$persona1->anadirTelefono(912345678);
$persona2 = new Empleado("juan", "perez", 100);
$persona2->anadirTelefono(67730039);
$persona3 = new Empleado("lionel", "messi", 57000);

$arrayPersonas=[$persona1,$persona2,$persona3];


$persona4 = new Empleado("lionel", "messi", 57000, new DateTime("2006-02-12"));
echo $persona4->edad();
echo "<table border='1'>";

for ($i = 0 ; $i < count($arrayPersonas);$i++) {
    echo "<tr>";

    echo "<td>". $arrayPersonas[$i]->getDatosCompleto(). "</td>";
    echo "<td>". $arrayPersonas[$i]->listarTelefonos(). "</td>";
    echo "</tr>";
}


echo "</table>";

?>