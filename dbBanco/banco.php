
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
define("USUARIO","banco");
define("CLAVE","bancoMalo");
define("BD","banco");
//si pongo @ no muestra errores por pantalla
$conexion=@mysqli_connect(IP,USUARIO,CLAVE,BD,3307);
if(!$conexion){
    echo "error: ". mysqli_connect_errno()." ". mysqli_connect_error();
    exit;
}

// $consulta="select clientes.* ,cuentas.*
//  from `clientes` 
// inner join movimientos on clientes.dni=movimientos.dni 
// from `cuentas`
// inner join movimientos on cuentas.ccc=movimientos.ccc 
// ";
$consulta="select clientes.* from `clientes`";

$listaClientes=mysqli_query($conexion,$consulta);

if($listaClientes){
    echo"<table border='1'>";
    
    foreach($listaClientes as $cliente){
        echo"<tr>";
        echo "<td>". $cliente['dni']. "</td>";
        echo "<td>" .$cliente['nombre']."</td>";
        // echo "<td> $cliente[fechaalta] <td>";
        // echo "<td> $cliente[ccc] <td>";
        echo"</tr>";
    }
    
    echo"</table >";
}

mysqli_close($conexion);
// mysqli_set_charset($conexion,"utf8");
// echo "<br> conexión establecida";
// mysqli_close($conexion);
?>
</section>
<footer>
<a href="cliente2.php">Volver</a>
</footer>
</body>
</html>
<!-- select c.dni , c.nombre, p.ccc from clientes c, posee p where   -->