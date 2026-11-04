<?php
include_once "libreriaValidaciones2.php";

$nombre = "";
$resultadoNombre = "";
$apellido = "";
$resultadoApellido = "";
$fecha = "";
$resultadoFecha = "";
$fecha = "";
$resultadoFecha = "";
$dni = "";
$resultadoDni = "";
$email = "";
$resultadoEmail = "";

if (isset($_POST["nombre"])) {

    $nombre = $_POST["nombre"];
    $resultadoNombre = validarNombre($nombre);


    $apellido = $_POST["apellido"];
    $resultadoApellido = validarApellido($apellido);

    $fecha = $_POST["fecha"];
    $resultadoFecha = validarFecha($fecha);

    $dni = $_POST["dni"];
    $resultadoDni = validarDni($dni);

    $email = $_POST["email"];
    $resultadoEmail = validarEmail($email);


    //0235-4488-7271
    function enviado()
    {
        if (isset($nombre, $apellido, $fecha, $checkbox, $telefono, $email, $contrasena)) {
            return true;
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

        <br><br>
        <label for="apellido">Apellido: </label>
        <input type="text" name="apellido" id="apellido" placeholder="Apellido" value="<?= $apellido ?>"><br>
        <span style="color: red;">
            <?php echo $resultadoApellido; ?>
        </span>
        <br>

        <br>
        <label for="fecha">Fecha:</label>
        <input type="text" name="fecha" id="fecha" value="<?= $fecha ?>">
        <span style="color: red;">
            <?php echo $resultadoFecha; ?>
        </span><br>



        <label for="dni">DNI:</label>
        <input type="text" name="dni" id="dni" value="<?= $dni ?>">
        <span style="color: red;">
            <?php echo $resultadoDni; ?>
        </span><br>

        <label for="email">Email:</label>
        <input type="text" name="email" id="email" value="<?= $email ?>">
        <span style="color: red;">
            <?php echo $resultadoEmail; ?>
        </span><br>


        <input type="submit" value="Enviar">

    </form>
</body>

</html>