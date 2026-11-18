<?php
include_once "245EmpleadoSueldo.php";
$nombre = $_POST["nombre"];
$apellido = $_POST["apellido"];
$sueldo = $_POST["sueldo"];
$telefono = $_POST["telefono"];

$persona = new Empleado($nombre, $apellido, $sueldo);
$persona->anadirTelefono($telefono);

$mostrarNombre = $persona->getNombre();
$mostrarApellido = $persona->getApellido();
$mostrarSueldo = $persona->getSueldo();
$mostrarTelefono = $persona->listarTelefonos();

echo "<table border='1'>";
echo "<thead>";
echo "<tr>";
echo "<th>título</th>";
echo "<th>datos</th>";
echo "</tr>";
echo "</thead>";

echo "<tbody>";

echo "<tr>";
echo "<td>nombre </td>";
echo "<td>" . $mostrarNombre . "</td>";
echo "</tr>";
echo "<tr>";
echo "<td>primer apellido </td>";
echo "<td>" . $mostrarApellido . "</td>";
echo "</tr>";
echo "<tr>";
echo "<td>sueldo </td>";
echo "<td>" . $mostrarSueldo . "</td>";
echo "</tr>";
echo "<tr>";
echo "<td>teléfonos  </td>";
echo "<td>" . $mostrarTelefono . "</td>";
echo "</tr>";

echo "</tbody>";

echo "</table>";
?>