<?php
$servidor="mysql:dbname=banco;host=localhost";
$usuario="banco";
$pw="bancoMalo";
try{
    $conexion=new PDO($servidor,$usuario,$pw);
    $conexion-> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

}catch(PDOException $e){
    echo "falló la conexión" .$e->getMessage();
}
echo "conectado";
?>