<?php

$datosCorrectos = true;

$nombre = $_POST['nombre'] ?? "";
$nombre2 = $_POST['nombre2'] ?? "";
$apellido = $_POST['apellido'] ?? "";
$apellido2 = $_POST['apellido2'] ?? "";
$fecha = $_POST['fecha'] ?? "";
$fecha2 = $_POST['fecha2'] ?? "";
$telefono = $_POST['telefono'] ?? "";
$email = $_POST['email'] ?? "";
$contrasena = $_POST['contrasena'] ?? "";
$check = $_POST['check'] ?? [];
function validarNombre($nombre)
{
    global $datosCorrectos;
    $nombreSinEspacios = str_replace(" ", "", $nombre);

    if (ctype_alpha($nombreSinEspacios)) {
        return "Todo bien";
    } else {
        $datosCorrectos = false;
        return "Mal";

    }
}


function validarNombre2($nombre2)
{
    global $datosCorrectos;
    $nombreSinEspacios = str_replace(" ", "", $nombre2);

    if (ctype_alpha($nombreSinEspacios)) {
        return "Todo bien";
    } else {
        $datosCorrectos=false;
        return "Mal";
    }
}

function validarApellido($apellido)
{
    global $datosCorrectos;
    $sinEspacios = str_replace(" ", "", $apellido);

    if (ctype_alnum($sinEspacios)) {
        return "Todo bien";
    } else {
        $datosCorrectos=false;
        return "Mal";
    }
}

function validarApellido2($apellido2)
{
    global $datosCorrectos;
    $sinEspacios = str_replace(" ", "", $apellido2);

    if (ctype_alnum($sinEspacios)) {
        return "Todo bien";
    } else {
        $datosCorrectos=false;
        return "Mal";
    }
}

function validarFecha($fecha)
{
    global $datosCorrectos;
    // $fechaArr = explode("/",$fecha);
    $hoy = date('d-m-Y');
    if ($fecha <= $hoy) {
        return "Todo bien";
    } else {
        $datosCorrectos=false;
        return "Mal";
    }
}

function validarFecha2($fecha2)
{
    global $datosCorrectos;
    // $fechaArr = explode("/",$fecha);
    $hoy = date('d-m-Y');
    if ($fecha2 <= $hoy) {
        return "Todo bien";
    } else {
        $datosCorrectos=false;
        return "Mal";
    }
}

function validarCheckBox($mygroup)
{
    global $datosCorrectos;
    if (count($mygroup) >= 1 && count($mygroup) <= 3) {
        return "Todo bien";
    } else {
        $datosCorrectos=false;
        return "Mal";
    }
}

function validarTelefono($telefono)
{
    global $datosCorrectos;
    $sinEspacios = str_replace(" ", "", $telefono);

    if (ctype_digit($sinEspacios)) {
        return "Todo bien";
    } else {
        $datosCorrectos=false;
        return "Mal";
    }
}

function validarEmail($email)
{
    global $datosCorrectos;
    $sinEspacios = str_replace(" ", "", $email);

    if (preg_match("/[a-z_0-9]+[@][a-z0-9]+[.][a-z]{2,3}/", $sinEspacios)) {
        return "Todo bien";
    } else {
        $datosCorrectos=false;
        return "Mal";
    }
}

function validarContrasena($contrasena)
{
global $datosCorrectos;
    if (preg_match("/^(?=.*[a-zA-Z])(?=.*\d)(?=.*[^a-zA-Z0-9\s]).+$/", $contrasena)) {
        return "Todo bien";
    } else {
        $datosCorrectos=false;
        return "Mal";
    }
}


if (!$datosCorrectos) {

    $http = "Location: formulario.php?";
    $http .= "nombre=" . urlencode($nombre);
    $http .= "&nombre2=" . urlencode($nombre2);
    $http .= "&apellido=" . urlencode($apellido);
    $http .= "&apellido2=" . urlencode($apellido2);
    $http .= "&fecha=" . urlencode($fecha);
    $http .= "&fecha2=" . urlencode($fecha2);
    $http .= "&telefono=" . urlencode($telefono);
    $http .= "&email=" . urlencode($email);

    foreach ($check as $valor) {
        $http .= "&check[]=" . urlencode($valor);
    }

    header($http);
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Recepción</title>

    <style type="text/css">
        header {
            font-family: verdana;
            font-size: 2em;
            font-weight: bold;
            color: white;
            background-color: red;
            padding: 10px;
            margin-bottom: 20px;
        }

        footer {
            position: fixed;
            bottom: 0;
            right: 0;
            width: 300px;
            background-color: red;
            font-weight: bold;
            color: white;
            margin: 5px;
            padding: 10px;
        }
    </style>
</head>

<body>

    <header>
        Datos recibidos
    </header>

    <section>
        Nombre: <?= htmlspecialchars($nombre) ?><br>
        Segundo nombre: <?= htmlspecialchars($nombre2) ?><br>
        Apellido: <?= htmlspecialchars($apellido) ?><br>
        Segundo apellido: <?= htmlspecialchars($apellido2) ?><br>
        Primera fecha: <?= htmlspecialchars($fecha) ?><br>
        Segunda fecha: <?= htmlspecialchars($fecha2) ?><br>
        Teléfono: <?= htmlspecialchars($telefono) ?><br>
        Email: <?= htmlspecialchars($email) ?><br>

        Las cajas seleccionadas son: <?php
	foreach($selectMultiple as $valor){
		echo " ".$valor;
	}
?>

        <?php
        if (isset($check) && is_array($check)) {
            foreach ($check as $valor) {
                echo " " . htmlspecialchars($valor);
            }
        }
        ?>
    </section>

    <footer>
        <a href="formulario.php">Volver</a>
    </footer>

</body>

</html>