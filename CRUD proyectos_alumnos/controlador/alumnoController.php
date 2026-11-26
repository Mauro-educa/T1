<?php

function insertAlumno()
{
    include_once __DIR__. "./../config/conexion.php";
    $dni = "";
    if (isset($_GET["dni"])) {
        $dni = strip_tags(trim($_GET["dni"]));
    }
    $nombre = "";
    if (isset($_GET["nombre"])) {
        $nombre = strip_tags(trim($_GET["nombre"]));
    }
    $apellido1 = "";
    if (isset($_GET["apellido1"])) {
        $apellido1 = strip_tags(trim($_GET["apellido1"]));
    }
    $apellido2 = "";
    if (isset($_GET["apellido2"])) {
        $apellido2 = strip_tags(trim($_GET["apellido2"]));
    }

    $email = "";
    if (isset($_GET["email"])) {
        $email = strip_tags(trim($_GET["email"]));
    }
    $telefono = "";
    if (isset($_GET["telefono"])) {
        $telefono = strip_tags(trim($_GET["telefono"]));
    }
    $ciclo = "";
    if (isset($_GET["ciclo"])) {
        $ciclo = strip_tags(trim($_GET["ciclo"]));
    }

    $sql="INSERT INTO ordenacion 
         (posicion, planta, seccion, estanteria, descripcion) 
         VALUES (?, ?, ?, ?, ?)";



}

?>