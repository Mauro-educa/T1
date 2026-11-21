<?php

$conexion = new mysqli("localhost", "root", "", "pruebas");
if (mysqli_connect_errno()) {
    echo " fallo al conectar a MySQL:" . mysqli_connect_error();
    exit;

}
echo "<h1> conectado <h1>";
$nombre=$_POST["nombre"];
$edad=$_POST["edad"];

$consultaInsert=$conexion->prepare("insert into persona(nombre,telefono) values (?,?)");
$consultaInsert->bind_param("si",$nombre,$edad);

if($consultaInsert->execute()){
echo "todo correcto";
}else{
    echo "error";

}

?>