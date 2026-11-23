<?php
include "conexionPDO.php";
$conexion = conexion();
try {
    $sql = "select * from alumnos";

    $sentencia = $conexion->prepare($sql);
    $sentencia->setFetchMode(PDO::FETCH_ASSOC);
    $sentencia->execute();

    while ($fila = $sentencia->fetch()) {
        echo "id: " . $fila["id_persona"] . "<br>";
        echo "titulo: " . $fila["nombre"] . "<br>";

    }
} catch (PDOException $e) {
    echo $e->getMessage();
}

//matriz de datos

$sql = "select * from persona";

$sentencia = $conexion->prepare($sql);
$sentencia->setFetchMode(PDO::FETCH_ASSOC);
$sentencia->execute();

$personas = $sentencia->fetchAll();

foreach ($personas as $persona) {
    echo "ID: " . $persona["id_persona"] . "<br>";
    echo "nombre: " . $persona["nombre"] . "<br>";
}

// objetos
$sql = "select * from persona";
$sentencia = $conexion->prepare($sql);
$sentencia->setFetchMode(PDO::FETCH_OBJ);
$sentencia->execute();
while ($t = $sentencia->fetch()) {
    echo "id: " . $t->id_persona . "<br>";
    echo "titulo: " . $t->$nombre . "<br>";

}

?>