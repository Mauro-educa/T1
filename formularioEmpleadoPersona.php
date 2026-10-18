<!DOCTYPE html>
<html lang="es">

<head>
    <title>
        formulario empleado
    </title>
    <meta charset="UTF-8" />
</head>

<body>
    <form  method="POST">
        <label for="nombre">Nombre: </label><br>
        <input type="text" name="nombre" id="nombre"><br>

        <label for="apellido">Primer apellido:</label><br>
        <input type="text" name="apellido" id="apellido"><br>

        <label for="sueldo"> sueldo:</label><br>
        <input type="text" name="sueldo" id="sueldo"><br>

        <label for="edad">edad:</label><br>
        <input type="text" name="edad" id="edad"><br>

        <label for="telefono">telefono:</label><br>
        <input type="tel" name="telefono" id="telefono"><br>

        <input type="submit" value="enviar">
    </form>
</body>

</html>
<?php

include_once "250PersonaS.php";
$nombre = $_POST["nombre"];
$apellido = $_POST["apellido"];
$edad = $_POST["edad"];
$sueldo = $_POST["sueldo"];

$pepe = new Empleado($nombre, $apellido, $edad, $sueldo);
echo "<br>" . $pepe->getNombre();
$pepe->debePagarImpuestos();
$pepe->imprimirNombreCompleto();

echo "<br>" . $pepe->getSueldo() . "<br>";
echo $pepe->__toString();
?>