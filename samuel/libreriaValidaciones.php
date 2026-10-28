<?php

function validarNombre($nombre)
{
    $nombreSinEspacios = str_replace(" ", "", $nombre);

    if (ctype_alpha($nombreSinEspacios)) {
        return "Todo bien";
    } else {
        return "Mal";
    }
}

function validarNombre2($nombre2)
{
    $nombreSinEspacios = str_replace(" ", "", $nombre2);

    if (ctype_alpha($nombreSinEspacios)) {
        return "Todo bien";
    } else {
        return "Mal";
    }
}

function validarApellido($apellido)
{
    $sinEspacios = str_replace(" ", "", $apellido);

    if (ctype_alnum($sinEspacios)) {
        return "Todo bien";
    } else {
        return "Mal";
    }
}

function validarApellido2($apellido2)
{
    $sinEspacios = str_replace(" ", "", $apellido2);

    if (ctype_alnum($sinEspacios)) {
        return "Todo bien";
    } else {
        return "Mal";
    }
}

function validarFecha($fecha)
{
    // $fechaArr = explode("/",$fecha);
    $hoy = date('d-m-Y');
    if ($fecha <= $hoy) {
        return "Todo bien";
    } else {
        return "Mal";
    }
}

function validarFecha2($fecha2)
{
    // $fechaArr = explode("/",$fecha);
    $hoy = date('d-m-Y');
    if ($fecha2 <= $hoy) {
        return "Todo bien";
    } else {
        return "Mal";
    }
}

function validarCheckBox($mygroup)
{
    if (count($mygroup)>=1 && count($mygroup)<=3) {
        return "Todo bien";
    } else {
        return "Mal";
    }
}

function validarTelefono($telefono)
{
       $sinEspacios = str_replace(" ", "", $telefono);

    if (ctype_digit($sinEspacios)) {
        return "Todo bien";
    } else {
        return "Mal";
    }
}

function validarEmail($email)
{
       $sinEspacios = str_replace(" ", "", $email);

    if (preg_match("/[a-z_0-9]+[@][a-z0-9]+[.][a-z]{2,3}/", $sinEspacios)) {
        return "Todo bien";
    } else {
        return "Mal";
    }
}

function validarContrasena($contrasena)
{

    if (preg_match("/^(?=.*[a-zA-Z])(?=.*\d)(?=.*[^a-zA-Z0-9\s]).+$/", $contrasena)) {
        return "Todo bien";
    } else {
        return "Mal";
    }
}

?>