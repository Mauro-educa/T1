<?php
define("IP", "127.0.0.1");
define("USUARIO", "alumno");
define("CLAVE", "alumno");
define("BD", "proyectos_alumnos");
function conexion($ip = IP, $usuario = USUARIO, $clave = CLAVE, $bd = BD)
{
    $conexion = @mysqli_connect($ip, $usuario, $clave, $bd);
    if (!$conexion) {
        echo "Ha ocurrido el error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "<br/>";
        exit;
    }
    mysqli_set_charset($conexion, "utf8");
    return $conexion;
}

function conexionPDO($ip = IP, $usuario = USUARIO, $clave = CLAVE, $bd = BD)
{
    try {
        $conexion = new PDO("mysql:host=$ip;dbname=$bd;charset=utf8", $usuario, $clave);
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conexion;
    } catch (PDOException $e) {
        print "¡Error!: " . $e->getMessage() . "<br/>";
        die();
    }
}



?>