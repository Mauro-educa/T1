<?php

function conexionPDO()
{

    $dsn = 'mysql:dbname=vice_city;host=127.0.0.1;port=3307';
    $usuario = 'vice_city';
    $contraseña = 'carreras2027';
    echo "conexion";
    try {
        $conexion = new PDO($dsn, $usuario, $contraseña);
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conexion;
    } catch (PDOException $e) {

        echo 'Falló la conexión: ' . $e->getMessage();
        return $conexion;
    }
}

function conexionMySQLi()
{

    $servername = "127.0.0.1";
    $username = "vice_city";
    $password = "carreras2027";
    $dbname = "vice_city";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;

}



?>