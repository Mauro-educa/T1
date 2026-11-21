<?php
$nombre="";
$resultado= " ";
if(isset($_GET["nombre"])){
    $nombre=$_GET["nombre"];
}
$conexion = new mysqli("localhost", "root", "", "pruebas");
if (mysqli_connect_errno()) {
    echo " fallo al conectar a MySQL:" . mysqli_connect_error();

}else{
echo "<h1> conectado </h1>";



$consultaSelect=$conexion->prepare("select * from persona where nombre=?");
$consultaSelect->bind_param("s",$nombre);

if($consultaSelect->execute()){
    $resultado = $consultaSelect->get_result();
    $usuario=$resultado->fetch_assoc();

    if(!$usuario){

    echo ("no hay resultados para ese nombre");
    }else{
        $resultado=  "
        $usuario[id_persona]
         $usuario[nombre]
          $usuario[apellidos]
           $usuario[telefono]
            
        ";
    }
}}
?>
<!DOCTYPE html>
<html>
<head>

</head>
<body>
<form method="get" action="recuperar_persona_nombre.php">

    <label for="nombre">busca por nombre</label>
    <input type="text" id="nombre" name="nombre"><br>


<button type="submit">aceptar</button>

</form>
<p> <?= $resultado ?></p>

</body>
</html>

