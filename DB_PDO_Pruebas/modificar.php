<?php
$nombre_old = "antiguo nombre";
$nombre_new = "nuevo nombre";
$sql = "update person set nombre= :nombre_new where nombre = :nombre_old";

$sentencia = $conexion->prepare($sql);
$sentencia->bindParam(":nombre_old", $nombre_old, PDO::PARAM_STR);

$sentencia->bindParam(":nombre_new", $nombre_new, PDO::PARAM_STR);
$resultado = $sentencia->execute();

?>