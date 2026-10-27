<?php

$nombre = $_POST["nombre"];
$nombre2 = $_POST["nombre2"];
$apellido = $_POST["apellido"];
$apellido2 = $_POST["apellido2"];

$fecha = $_POST["fecha"];
$fecha2 = $_POST["fecha2"];

$opcion1 = $_POST["opcion1"];
$opcion2 = $_POST["opcion2"];
$opcion3 = $_POST["opcion3"];

$opciones = $_POST["opciones"];
 
$option1 = $_POST["option1"];

$email = $_POST["email"];

$validNombre = "/^([A-Z][a-z]*)( [A-Z][a-z]*)*$/";
$validApellidos = "/^([A-Z][a-z]*)( [A-Z][a-z]*)*$/";
$validFecha = "/^[0-9]{1,2}\/[0-9]{1,2}\/[0-9]{4}$/";
// $validDNI = "/^[0-9]{9}[a-z]{1}$/i";
$validCorreo = "/[a-z_0-9]+[@][a-z0-9]+[.][a-z]{2,3}/";
comprobar("nombre", $nombre, $validNombre);
comprobar("nombre2", $nombre, $validNombre);
comprobar("apellido", $apellido, $validApellidos);
comprobar("email", $email, $validCorreo);

function comprobar($titulo = "", $dato = "", $expresion = "/.*/")
{
    $validDato = preg_match($expresion, $dato);
    if ($validDato) {
        
        echo $titulo . " introducido sí es válido. <br>";
    } else {
        echo $titulo . " introducido no es válido. <br>";

    }

}
?>