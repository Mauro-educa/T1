<?php
include_once("formulario.php");

if (enviado()){
$nombre = $_POST["nombre"];
$nombre2 = $_POST["nombre2"];
$apellido = $_POST["apellido"];
$apellido2 = $_POST["apellido2"];
$fecha = $_POST["fecha"];
$fecha2 = $_POST["fecha2"];
$checkbox = $_POST["opcionesCheckBox"] ?? [];
$telefono = $_POST["telefono"];
$email = $_POST["email"];
$contrasena = $_POST["contrasena"];

echo $nombre . "<br>";
echo $nombre2 . "<br>";
echo $apellido . "<br>";
echo $apellido2 . "<br>";
echo $fecha . "<br>";
echo $fecha2 . "<br>";
echo $checkbox . "<br>";
echo $telefono . "<br>";
echo $email . "<br>";
echo $contrasena . "<br>";


}
?>