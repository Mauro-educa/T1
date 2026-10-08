<?php
$nombre = $_POST["nombre"];
$apellido1 = $_POST["apellido1"];
$apellido2 = $_POST["apellido2"];
$email = $_POST["email"];
$anio = $_POST["anio"];
$telefono = $_POST["telefono"];
$foto = $_POST["foto"];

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
echo "<td>" . $nombre . "</td>";
echo "</tr>";
echo "<tr>";
echo "<td>primer apellido </td>";
echo "<td>" . $apellido1 . "</td>";
echo "</tr>";
echo "<tr>";
echo "<td>segundo apellido </td>";
echo "<td>" . $apellido2 . "</td>";
echo "</tr>";
echo "<tr>";
echo "<td>email </td>";
echo "<td>" . $email . "</td>";
echo "</tr>";
echo "<tr>";
echo "<td>año de nacimiento </td>";
echo "<td>" . $anio . "</td>";
echo "</tr>";
echo "<tr>";
echo "<td>telefono </td>";
echo "<td>" . $telefono . "</td>";
echo "</tr>";
echo "<tr>";
echo "<td>foto </td>";
echo "<td>" . $foto . "</td>";
echo "</tr>";


echo "</tbody>";

echo "</table>";
?>