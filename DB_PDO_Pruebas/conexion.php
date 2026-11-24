<?php
$servidor = "mysql:dbname=pruebas;";
$usuario = "alumno";
$pw = "1234";

try{
$conexion=new PDO($servidor,$usuario,$pw);
$conexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
echo "conectado";
}catch(PDOException $e){
    echo" fallo la conexión" . $e->getMessage();
}


?>