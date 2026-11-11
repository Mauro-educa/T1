
<!doctype html>
<html>
<head>
<meta charset="utf-8" />
<title>Recepción</title>
<style type="text/css" >
header {
	font-family: verdana;
	font-size: 2em;
	font-weight: bold;
	color: white;
	background-color: red;
	padding: 10px;
	margin-bottom: 20px;
}
footer {
	 position: fixed;
    bottom: 0;
    right: 0;
    width: 300px;
    background-color: red;
	font-weight: bold;
	color: white;
	margin: 5px;
	padding: 10px;
}
</style>
</head>
<body>
<header>
Datos recibidos
</header>
<section>
<?php
define("IP","127.0.0.1");
define("USUARIO","alumnosDB");
define("CLAVE","usuario");
define("BD","alumnosDB");
//si pongo @ no muestra errores por pantalla
$canal=@mysqli_connect(IP,USUARIO,CLAVE,BD);
if(!$canal){
    echo "error: ". mysqli_connect_errno()." ". mysqli_connect_error();
    exit;
}
mysqli_set_charset($canal,"utf8");
echo "<br> conexión establecida";
mysqli_close($canal);
?>
</section>
<footer>
<a href="cliente2.php">Volver</a>
</footer>
</body>
</html>
<!-- mysqli_stmt_execute  mysqli_stmt_bind_result -->