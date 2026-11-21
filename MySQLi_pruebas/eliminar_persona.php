<?php
$id = "";
$resultado = " ";
if (isset($_GET["id"])) {
    $id = $_GET["id"];
}
$conexion = new mysqli("localhost", "root", "", "pruebas");
if (mysqli_connect_errno()) {
    echo " fallo al conectar a MySQL:" . mysqli_connect_error();

} else {
    echo "<h1> conectado </h1>";

    $consultaDelete = $conexion->prepare("delete from persona where id_persona =?");
    $consultaDelete->bind_param("i", $id);

    if ($consultaDelete->execute()) {
        $resultado= "eliminado correctamente";
    }

}
?>

<!DOCTYPE html>
<html>
<head>

</head>
<body>
<form method="get" action="eliminar_persona.php">

    <label for="id">busca por id</label>
    <input type="text" id="id" name="id"><br>


<button type="submit">aceptar</button>

</form>
<p> <?= $resultado ?></p>

</body>
</html>