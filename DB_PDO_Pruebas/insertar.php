<?php
$sql = "insert into persona (nombre,apellido) values (:nombre, :apellido)";

$sentencia = $conexion->prepare($sql);
$sentencia->bindParam(":nombre", $nombre, PDO::PARAM_STR);
$sentencia->bindParam(":apellido", $nombre, PDO::PARAM_STR);
$sentencia->execute();
echo "datos insertados";

//con bind value

$sql = "insert into persona (nombre,apellido) values (:nombre, :apellido)";

$sentencia = $conexion->prepare($sql);
$sentencia->bindValue(":nombre", $nombre, PDO::PARAM_STR);
$sentencia->bindValue(":apellido", $nombre, PDO::PARAM_STR);
$sentencia->execute();

//con execute
$sql="INSERT INTO personas ( nombre ,email)VALUES (:nombre,:email)";
$sentencia= $conexion-> prepare($sql);
$datos=["nombre" => "lolo",
"email"=> "lolo@email.com"];
$sentencia->execute($datos);

?>