<?php
include_once __DIR__ . '/../config/conexiones.php';

$accion = "";
if (isset($_GET["accion"])) {
    $accion = $_GET["accion"];

    switch ($accion) {
        case "insertarCarrera":
            insertarCarrera();
            break;
        case "insertarPiloto":
            insertarPiloto();
            break;
        case "insertarEquipo":
            insertarEquipo();
            break;
    }
}
function insertarCarrera()
{
    $nombre = "";
    if (isset($_GET["nombre"])) {
        $nombre = $_GET["nombre"];
    }
    $barrio = "";
    if (isset($_GET["barrio"])) {
        $barrio = $_GET["barrio"];
    }
    $fecha = "";
    if (isset($_GET["fecha"])) {
        $fecha = $_GET["fecha"];
        $conexion = conexionPDO();
        $sql = " SELECT fecha from carreras GROUP BY barrio";
        $sentencia = $conexion->prepare($sql);
        $sentencia->execute();
        $fechasConsultadas = $sentencia->fetchAll(PDO::FETCH_ASSOC);

        foreach ($fechasConsultadas as $fechaConsultada) {
            $fechaCarrera = new DateTime($fechaConsultada["fecha"]);

            if ($fechaCarrera == $fecha) {
                echo $fechaConsultada["fecha"].": es la misma fecha<br>";
                die();
            }
        }
    } else {
        $fechaInicial = new DateTime('2027-1-1');
    }
    $conexion = conexionPDO();
    $sql = " INSERT INTO carreras (nombre, barrio, fecha) VALUES
  (:nombre,:barrio,:fecha)";
    $sentencia = $conexion->prepare($sql);
    $sentencia->bindParam(":nombre", $nombre, PDO::PARAM_STR);
    $sentencia->bindParam(":barrio", $barrio, PDO::PARAM_STR);
    $sentencia->bindParam(":fecha", $fecha, PDO::PARAM_STR);
    $sentencia->execute();
    $resultados = $sentencia->fetchAll(PDO::FETCH_ASSOC);
    return $resultados;
}
function mostrarCarrera()
{

    $conexion = conexionPDO();
    $sql = " SELECT nombre, barrio,fecha from carreras GROUP BY barrio";
    $sentencia = $conexion->prepare($sql);
    $sentencia->execute();
    $resultados = $sentencia->fetchAll(PDO::FETCH_ASSOC);
    return $resultados;
}


function mostrarEquipo()
{
    $arrEquipos = [];
    $conexion = conexionMySQLi();

    $sql = "SELECT codigo, piloto_principal, copiloto, lema FROM equipos";
    $result = $conexion->query($sql);

    if ($result !== false) {
        $arrEquipos = $result->fetch_all(MYSQLI_ASSOC);
    }

    $conexion->close();

    return $arrEquipos;
}

function mostrarPiloto($id)
{
    $conexion = conexionMySQLi();
    $sql = " SELECT nombre, apellidos from pilotos where codigo=?";
    $sentencia = $conexion->prepare($sql);

    $sentencia->bind_param("i", $id);
    $sentencia->execute();
    $resultado = $sentencia->get_result();
    $resultados = $resultado->fetch_assoc();
    $conexion->close();
    return $resultados;
}

function insertarPiloto()
{
    $codigo = "";
    if (isset($_GET["codigo"])) {
        $codigo = $_GET["codigo"];
    }
    $nombre = "";
    if (isset($_GET["nombre"])) {
        $nombre = $_GET["nombre"];
    }
    $apellidos = "";
    if (isset($_GET["apellidos"])) {
        $apellidos = $_GET["apellidos"];
    }
    $especialidad = "velocidad";

    $conexion = conexionMySQLi();
    $sql = " INSERT INTO pilotos (codigo,nombre, apellidos, especialidad) VALUES
            (?,?,?,?) for update";
    $sentencia = $conexion->prepare($sql);

    $sentencia->bind_param("isss", $codigo, $nombre, $apellidos, $especialidad);
    $sentencia->execute();
    $conexion->close();

}

function insertarEquipo()
{
    $codigo = "";
    if (isset($_GET["codigo"])) {
        $codigo = $_GET["codigo"];
    }
    $piloto_principal = "";
    if (isset($_GET["piloto_principal"])) {
        $piloto_principal = $_GET["piloto_principal"];
    }
    $copiloto = "";
    if (isset($_GET["copiloto"])) {
        $copiloto = $_GET["copiloto"];
    }
    $lema = "";
    if (isset($_GET["lema"])) {
        $lema = $_GET["lema"];
    }
    $conexion = conexionMySQLi();
    // $conexion->begin_transaction(MYSQLI_TRANS_START_READ_ONLY);
    $sql = " INSERT INTO equipos (codigo,piloto_principal, copiloto, lema) VALUES
            (?,?,?,?) for update";
    $sentencia = $conexion->prepare($sql);

    $sentencia->bind_param("isss", $codigo, $piloto_principal, $copiloto, $lema);
    $sentencia->execute();
    // $conexion->commit();
    $conexion->close();

}


function nivelBusqueda($infracciones)
{
    foreach ($infracciones as $infraccion) {
        mb_strtolower($infraccion);
        $estrellas = 0;
        switch ($infraccion) {
            case "exceso de velocidad":
                $estrellas += 1;
                break;
            case "saltarse un semáforo":
                $estrellas += 1;
                break;
            case "conducción temearia":
                $estrellas += 2;
                break;
            case "huir de la policía":
                $estrellas += 3;
                break;
        }

    }
    if ($estrellas > 5) {
        $estrellas = 5;
    }
    return $estrellas;
}

function premioNeto($premios)
{
    $total = 0;
    foreach ($premios as $premio) {
        if ($premio > 5000) {
            $premio = $premio - ($premio * 0.2);
        }
        $total += $premio;
    }
    return $total;
}

function nombreEnClave($nombreCompleto)
{
    $nombreEnClave = "";
    $arrNombre = explode(" ", $nombreCompleto);
    foreach ($arrNombre as $palabra) {
        $nombreEnClave .= strtoupper($palabra[0]);
    }
    return $nombreEnClave;
}


function garajeMapa($fila, $columna, $codigo, $mapa = null)
{
    $filComisaria1 = 0;
    $colComisaria1 = 2;
    $filComisaria2 = 2;
    $colComisaria2 = 4;

    // Si no nos pasan un mapa, creamos uno vacío (4 filas x 5 columnas)
    if ($mapa === null) {
        $mapa = array_fill(0, 4, array_fill(0, 5, "---"));
        $mapa[$filComisaria1][$colComisaria1] = "comis";
        $mapa[$filComisaria2][$colComisaria2] = "comis";
    }

    // 1. Posición fuera del mapa
    if ($fila < 0 || $fila > 3 || $columna < 0 || $columna > 4) {
        echo "posicion fuera del mapa";
        return $mapa;
    }

    // 2. Comisaría
    if ($mapa[$fila][$columna] === "comis") {
        echo "en una comisaria";
        return $mapa;
    }

    // 3. Garaje ocupado
    if ($mapa[$fila][$columna] !== "---") {
        echo "el garaje esta ocupado";
        return $mapa;
    }

    // 4. Buscar el equipo
    $conexion = conexionPDO();
    $sql = "SELECT codigo, piloto_principal, copiloto FROM equipos WHERE codigo = :codigo";
    $sentencia = $conexion->prepare($sql);
    $sentencia->bindParam(":codigo", $codigo, PDO::PARAM_INT);
    $sentencia->execute();
    $equipo = $sentencia->fetch(PDO::FETCH_ASSOC);

    if (!$equipo) {
        echo "el equipo no esta inscrito";
        return $mapa;
    }

    // 5. Colocar el equipo
    $mapa[$fila][$columna] = nombreEnClave($equipo["piloto_principal"])
        . "&"
        . nombreEnClave($equipo["copiloto"]);

    return $mapa;
}
?>