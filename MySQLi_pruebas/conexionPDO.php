<?php

$mysqli_conexion=new mysqli("localhost","root","","pruebas");
if ($mysqli_conexion->connect_errno) {
    echo " fallo al conectar a MySQL:" . $mysqli_conexion->connect_errno;
    exit;

}
$consulta="select * from persona";
$resultado= $mysqli_conexion->query($consulta);
$numRegistros=$resultado->num_rows;

$listaPersonas=$resultado->fetch_all(MYSQLI_ASSOC);
echo "número de registros". $numRegistros. "<br>";
if($numRegistros>0){
foreach($listaPersonas as $persona){
    echo "id ". $persona["id"]. "<br>";
}

}else{
    echo " error";
}
$resultado->free();
$mysqli_conexion->close();


?>