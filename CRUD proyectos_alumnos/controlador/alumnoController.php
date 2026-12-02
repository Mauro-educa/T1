<?php
include_once __DIR__ . "/../config/conexion.php";
include_once __DIR__ . "/validaciones.php";


if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (isset($_GET["accion"])) {
        switch ($_GET["accion"]) {
            case "insertar":
                validaciones("form_alumno_insert.php");
                insertAlumnoPDO();
                break;
            case "modificar":
                modificarAlumnoPDO();
                break;
            case "eliminar":
                eliminarAlumnoPDO();
                header("Location: ../index.php");
                break;
            default:
                header("Location: ../index.php");
                exit;
        }
    }
}
function insertAlumno()
{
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

    $sql = "INSERT INTO alumnos 
         (dni, nombre, apellido1, apellido2, email,telefono,ciclo) 
         VALUES (?, ?, ?, ?, ?, ?, ?)";
    $conexion = conexion();
    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($consulta, "sssssis", $dni, $nombre, $apellido1, $apellido2, $email, $telefono, $ciclo);

    if (!$consulta) {
        echo "Ha ocurrido el error: " . mysqli_errno($conexion) . " " . mysqli_error($conexion) . "<br />";
        exit;
    }
    mysqli_stmt_execute($consulta);


}
function insertAlumnoPDO()
{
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

    $sql = "INSERT INTO alumnos 
         (dni, nombre, apellido1, apellido2, email,telefono,ciclo) 
         VALUES (:dni, :nombre, :apellido1, :apellido2, :email,:telefono,:ciclo)";
    $conexion = conexionPDO();
    $sentencia = $conexion->prepare($sql);
    $sentencia->bindParam(":dni", $dni, PDO::PARAM_STR);
    $sentencia->bindParam(":nombre", $nombre, PDO::PARAM_STR);
    $sentencia->bindParam(":apellido1", $apellido1, PDO::PARAM_STR);
    $sentencia->bindParam(":apellido2", $apellido2, PDO::PARAM_STR);
    $sentencia->bindParam(":email", $email, PDO::PARAM_STR);
    $sentencia->bindParam(":telefono", $telefono, PDO::PARAM_INT);
    $sentencia->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);

    $sentencia->execute();



}
function listarAlumno()
{
    $arrAlumnos = [];
    $conexion = conexion();
    if (mysqli_connect_errno()) {
        echo " fallo al conectar a MySQL:" . mysqli_connect_error();
        exit;

    }
    echo "<h1> conectado <h1>";

    $consulta = "select * from alumnos";
    $listaAlumnos = mysqli_query($conexion, $consulta);

    if ($listaAlumnos) {
        return $listaAlumnos;
    } else {
        return false;
    }

}
function listarAlumnoPDO()
{
    $conexion = conexionPDO();

    echo "<h1> conectado <h1>";

    $sql = "select * from alumnos";
    $conexion = conexionPDO();
    $sentencia = $conexion->prepare($sql);
    $sentencia->execute();
    $listaAlumnos = $sentencia->fetchAll(PDO::FETCH_ASSOC);

    if ($listaAlumnos) {

        return $listaAlumnos;
    } else {
        return false;
    }

}
function listarAlumnoId($id)
{

    $conexion = conexion();
    $sql = "SELECT * FROM alumnos WHERE id_alumno LIKE ?";
    $stmt = mysqli_prepare($conexion, $sql);

    $busqueda = "%" . $id . "%";   // los comodines % van en el valor, no en el SQL
    mysqli_stmt_bind_param($stmt, "s", $busqueda);
    mysqli_stmt_execute($stmt);

    $listaAlumnos = mysqli_stmt_get_result($stmt);
    $columnasAlumno = [];

    if ($listaAlumnos) {

        return $listaAlumnos;
    } else {
        return false;
    }
}

function listarAlumnoIdPDO($id)
{

    $conexion = conexionPDO();
    $sql = "SELECT * FROM alumnos WHERE id_alumno LIKE ?";

    $sentencia = $conexion->prepare($sql);
    $sentencia->execute();
    $listaAlumnos = $sentencia->fetchAll(PDO::FETCH_ASSOC);

    if ($listaAlumnos) {

        return $listaAlumnos;
    } else {
        return false;
    }
}

function modificarAlumno()
{
    $id = "";
    if (isset($_GET["id_alumno"])) {
        $id = strip_tags(trim($_GET["id_alumno"]));
    }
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
    $conexion = conexion();
    $sql = "UPDATE alumnos SET dni = ?,nombre = ?, apellido1 = ?,apellido2 = ?,email = ? ,telefono = ?,ciclo = ? WHERE id_alumno =?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "sssssisi", $dni, $nombre, $apellido1, $apellido2, $email, $telefono, $ciclo, $id);
    mysqli_stmt_execute($stmt);
    if (mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
}

function modificarAlumnoPDO()
{
    $id = "";
    if (isset($_GET["id_alumno"])) {
        $id = strip_tags(trim($_GET["id_alumno"]));
    }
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
    $conexion = conexionPDO();
    $sql = "UPDATE alumnos SET dni = :dni,nombre = :nombre, apellido1 = :apellido1,
    apellido2 = :apellido2, email = :email ,telefono = :telefono,ciclo = :ciclo WHERE id_alumno =:id_alumno";
    $sentencia = $conexion->prepare($sql);
    $sentencia->bindParam(":dni", $dni, PDO::PARAM_STR);
    $sentencia->bindParam(":nombre", $nombre, PDO::PARAM_STR);
    $sentencia->bindParam(":apellido1", $apellido1, PDO::PARAM_STR);
    $sentencia->bindParam(":apellido2", $apellido2, PDO::PARAM_STR);
    $sentencia->bindParam(":email", $email, PDO::PARAM_STR);
    $sentencia->bindParam(":telefono", $telefono, PDO::PARAM_INT);
    $sentencia->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);
    $sentencia->bindParam(":id_alumno", $id, PDO::PARAM_INT);
    if ($sentencia->execute()) {
        return true;
    } else {
        return false;
    }
}


function eliminarAlumno()
{
    $id = "";
    if (isset($_GET["id_alumno"])) {
        $id = strip_tags(trim($_GET["id_alumno"]));
    }
    $conexion = conexion();
    $sql = "DELETE from alumnos  WHERE id_alumno =?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
}

function eliminarAlumnoPDO()
{
    $id = "";
    if (isset($_GET["id_alumno"])) {
        $id = strip_tags(trim($_GET["id_alumno"]));
    }
    $conexion = conexionPDO();
    $sql = "DELETE from alumnos  WHERE id_alumno =:id_alumno";
    $sentencia = $conexion->prepare($sql);
    $sentencia->bindParam(":id_alumno", $id, PDO::PARAM_INT);


    if ($sentencia->execute()) {
        return true;
    } else {
        return false;
    }
}
?>