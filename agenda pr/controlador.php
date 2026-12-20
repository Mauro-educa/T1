<?php
include_once "validador.php";

if (isset($_GET["accion"])) {

    switch ($_GET["accion"]) {
        case "mostrarContacto":
            $nombreBuscado = "";
            if (isset($_GET["nombreBuscado"])) {
                $nombreBuscado = $_GET["nombreBuscado"];
                crearCookie($nombreBuscado);


            }
            header("Location: indice.php");
            break;

        case "insertarContacto":


            $nombre = "";
            if (isset($_GET["nombre"])) {
                $nombre = $_GET["nombre"];


                $telefono = "";
                if (isset($_GET["telefono"])) {
                    $telefono = $_GET["telefono"];

                    validarNombreTelefono($nombre, $telefono);
                }
            }
            header("Location: indice.php");

            break;
    }
}

function conexionPDO()
{
    $dsn = 'mysql:dbname=agenda;host=127.0.0.1;port=3307';
    $usuario = 'agenda';
    $contraseña = 'agenda1234';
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
function insertarContacto($nombre, $telefono)
{

    $conexion = conexionPDO();
    $sql = " INSERT INTO contactos (nombre, telefono) VALUES
  (:nombre,:telefono)";
    $sentencia = $conexion->prepare($sql);
    $sentencia->bindParam(":nombre", $nombre, PDO::PARAM_STR);
    $sentencia->bindParam(":telefono", $telefono, PDO::PARAM_INT);
    $sentencia->execute();
    $resultados = $sentencia->fetchAll(PDO::FETCH_ASSOC);
    return $resultados;
}
function mostrarContactos()
{
    $conexion = conexionPDO();
    $sql = " SELECT nombre, telefono from contactos";
    $sentencia = $conexion->prepare($sql);
    $sentencia->execute();
    $resultados = $sentencia->fetchAll(PDO::FETCH_ASSOC);
    return $resultados;
}
function mostrarContacto($nombre)
{
    $conexion = conexionPDO();
    $sql = " SELECT nombre, telefono from contactos where nombre like :nombre";
    $sentencia = $conexion->prepare($sql);
    $sentencia->bindParam(":nombre", $nombre, PDO::PARAM_STR);
    $sentencia->execute();
    $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);


    return $resultado;
}
function crearCookie($nombreBuscado)
{
    if (isset($nombreBuscado) && $nombreBuscado !== "") {
        $valor = 0;
        if (isset($_COOKIE["contactoBuscado"][$nombreBuscado])) {
            $valor = intval($_COOKIE["contactoBuscado"][$nombreBuscado]) + 1;
        }
        setcookie("contactoBuscado[$nombreBuscado]", $valor, 0);
        // Para que esté disponible en esta misma petición:
        $_COOKIE["contactoBuscado"][$nombreBuscado] = $valor;

    }
}

function arrFrecuentes()
{
            $arrayFrecuentes = [];

        foreach ($_COOKIE["contactoBuscado"] as $nombre=>$veces) {
           $arrayFrecuentes[$nombre]=$veces;

        }
        arsort($arrayFrecuentes);

        
    return array_slice($arrayFrecuentes, 0, 5);
}
function eliminarContacto($nombre)
{

    $conexion = conexionPDO();
    $sql = " delete from contactos where nombre 0like :nombre ";
    $sentencia = $conexion->prepare($sql);
    $sentencia->bindParam(":nombre", $nombre, PDO::PARAM_STR);
    $sentencia->execute();
    $resultados = $sentencia->fetchAll(PDO::FETCH_ASSOC);
    return $resultados;
}

function actualizarContacto($nombre, $telefono)
{

    $conexion = conexionPDO();
    $sql = " UPDATE contactos SET nombre = :nombre,telefono = :telefono where nombre = :nombre ";
    $sentencia = $conexion->prepare($sql);
    $sentencia->bindParam(":nombre", $nombre, PDO::PARAM_STR);
    $sentencia->bindParam(":telefono", $telefono, PDO::PARAM_INT);
    $sentencia->execute();
    $resultados = $sentencia->fetchAll(PDO::FETCH_ASSOC);

    return $resultados;
}


?>