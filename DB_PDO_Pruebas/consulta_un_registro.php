<?php
$sql="select * from persona where id_persona = :id";
$sentencia = $conexion-> prepare($sql);
 $id_a_buscar=1;

 $sentencia-> bindParam(":id", $id_a_buscar,PDO::PARAM_INT);
 $sentencia->execute();
 $resultados = $sentencia->fetchAll(PDO::FETCH_ASSOC);
?>
