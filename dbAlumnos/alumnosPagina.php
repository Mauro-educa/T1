<?php


$nombre = "";
$resultadoNombre = "";


if (isset($_POST["nombre"])) {
    $nombre = $_POST["nombre"];
    function enviar()
    {
        if (isset($nombre)) {
            return $nombre;
        } else {
            return false;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <title>Formulario</title>
    <meta charset="UTF-8">

    <meta name="description" content="formulario de inicio">
    <meta name="keywords" content="formulario,form, html">
    <meta name="author" content="Mauro Garcia">
</head>

<body>

    <form action="formulario.php" method="POST">

        <label for="nombre">Nombre: </label>
        <input type="text" name="nombre" id="nombre" placeholder="Nombre" value="<?= $nombre ?>">
        <br>

        <br>


    </form>
</body>

</html>