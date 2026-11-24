<?php
$sql = "delete from persona where nombre=:nombre";
$sentencia = $conexion->prepare($sql);

$sentencia->bindParam(":nombre", $nombre, PDO::PARAM_STR);
$result = $sentencia->execute();

?>