<?php
require_once("conexion.php");

$conexion=conexion();

$sql="insert into proyecto (titulo,logotipo) values (:titulo,:logotipo)";

$sentencia = $conexion-> prepare(query: $sql);

$titulo="ComidaSana";
$logotipo= file_get_contents(filename: "https://cdn.pixabay.com/photo/2015/06/11/13/40/apple-805819_640.png");

$sentencia->bindParam(param: ":titulo", var: $titulo,type: PDO::PARAM_STR);
$sentencia->bindParam(param: ":logotipo", var: $logotipo,type: PDO::PARAM_LOB);

$sentencia->execute();
 echo "datos insertados";
unset($sentencia);
unset($conexion);



function devolverImagen() {
    $conexion = conexion();
    $sql = "select logotipo from proyecto";
    $sentencia = $conexion->prepare($sql);
    $sentencia->setFetchMode(PDO::FETCH_OBJ);
    $sentencia->execute();

    $imagenes = [];
    while ($t = $sentencia->fetch()) {
        $imagenes[] = '<img src="'.$t->logotipo.'"';
    }

    $sentencia = null;
    $conexion = null;

    return $imagenes;
}

?>