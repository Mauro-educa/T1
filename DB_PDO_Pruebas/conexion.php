<?php
$servidor = "mysql:host=127.0.0.1;port=3307;dbname=pruebas;charset=utf8mb4";
$usuario  = "pruebas";
$pw       = "pruebas";

try{
$conexion=new PDO($servidor,$usuario,$pw);
$conexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
echo "conectado";
}catch(PDOException $e){
    echo" fallo la conexión" . $e->getMessage();
}


?>


