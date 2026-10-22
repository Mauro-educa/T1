<?php

$nombre = $_POST["nombre"];
$apellidos = $_POST["apellidos"];
$fecha = $_POST["fecha"];
$dni = $_POST["dni"];
$correo = $_POST["correo"];

$validNombre = "/^([A-Z][a-z]*)( [A-Z][a-z]*)*$/";
$validApellidos = "/^([A-Z][a-z]*)( [A-Z][a-z]*)*$/";
$validFecha = "/^[0-9]{1,2}\/[0-9]{1,2}\/[0-9]{4}$/";
$validDNI = "/^[0-9]{9}[a-z]{1}$/i";
$validCorreo = "/[a-z_0-9]+[@][a-z0-9]+[.][a-z]{2,3}/";
comprobar("nombre", $nombre, $validNombre);
comprobar("apellidos", $apellidos, $validApellidos);

comprobar("dni", $dni, $validDNI);
comprobar("Correo", $correo, $validCorreo);

function comprobar($titulo = "", $dato = "", $expresion = "/.*/")
{
    $validDato = preg_match($expresion, $dato);
    if ($validDato) {
        
        echo $titulo . " introducido sí es válido. <br>";
    } else {
        echo $titulo . " introducido no es válido. <br>";

    }

}