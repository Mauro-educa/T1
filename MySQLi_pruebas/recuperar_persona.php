
<?php
$conexion = new mysqli("localhost", "root", "", "pruebas");
if (mysqli_connect_errno()) {
    echo " fallo al conectar a MySQL:" . mysqli_connect_error();
    exit;

}
echo "<h1> conectado <h1>";

$id=$_GET["id"];
$consultaSelect=$conexion->$prepare("select * from persona where id=?");
$consultaSelect->bind_param("i",$id);

if($consultaSelect->execute()){
    $resultado = $consultaSelect ->getResult();
    $usuario=$resultado->fetch_assoc();

    if(!$usuario){

    exit("no hay resultados para ese id");
    }else{
        
    }
}
?>