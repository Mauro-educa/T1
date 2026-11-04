<?php
include_once("libreriaValidaciones.php");

$nombre = "";
$resultadoNombre = "";
$nombre2 = "";
$resultadoNombre2 = "";
$apellido = "";
$resultadoApellido = "";
$apellido2 = "";
$resultadoApellido2 = "";
$fecha = "";
$resultadoFecha = "";
$fecha2 = "";
$resultadoFecha2 = "";
$checkbox = [];
$resultadoCheckBox = "";
$telefono = "";
$resultadoTelefono = "";
$email = "";
$resultadoEmail = "";
$contrasena = "";
$resultadoContrasena = "";

if (isset($_POST["nombre"])) {

    $nombre = $_POST["nombre"];
    $resultadoNombre = validarNombre($nombre);
    $nombre2 = $_POST["nombre2"];
    $resultadoNombre2 = validarNombre2($nombre2);

    $apellido = $_POST["apellido"];
    $resultadoApellido = validarApellido($apellido);
    $apellido2 = $_POST["apellido2"];
    $resultadoApellido2 = validarApellido2($apellido2);

    $fecha = $_POST["fecha"];
    $resultadoFecha = validarFecha($fecha);
    $fecha2 = $_POST["fecha2"];
    $resultadoFecha2 = validarFecha2($fecha2);

    $checkbox = $_POST["opcionesCheckBox"] ?? [];

    $resultadoCheckBox = validarCheckBox($checkbox);

    $telefono = $_POST["telefono"];
    $resultadoTelefono = validarTelefono($telefono);

    $email = $_POST["email"];
    $resultadoEmail = validarEmail($email);

    $contrasena = $_POST["contrasena"];
    $resultadoContrasena = validarContrasena($contrasena);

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
</head>

<body>

    <form action="libreriaValidaciones.php" method="POST">

        <label for="nombre">Alfabético: </label>
        <input type="text" name="nombre" id="nombre" placeholder="Nombre" value="<?= $nombre ?>">
        <br>

        <br>
        <label for="nombre2">Alfabético opcional: </label>
        <input type="text" name="nombre2" id="nombre2" placeholder="Nombre" value="<?= $nombre2 ?>">
        <span style="color: red;">
            <?php echo $resultadoNombre2; ?>
        </span>
        <br><br>
        <label for="apellido">Alfanumérico: </label>
        <input type="text" name="apellido" id="apellido" placeholder="Apellido" value="<?= $apellido ?>"><br>
        <span style="color: red;">
            <?php echo $resultadoApellido; ?>
        </span>
        <br>
        <label for="apellido2">Alfanumérico opcional: </label>
        <input type="text" name="apellido2" id="apellido2" placeholder="Apellido" value="<?= $apellido2 ?>">
        <span style="color: red;">
            <?php echo $resultadoApellido2; ?>
        </span><br>
        <br>
        <label for="fecha">Fecha:</label>
        <input type="date" name="fecha" id="fecha" value="<?= $fecha ?>">
        <span style="color: red;">
            <?php echo $resultadoFecha; ?>
        </span><br>
        <br>
        <label for="fecha2">Fecha Opcional:</label>
        <input type="date" name="fecha2" id="fecha2" value="<?= $fecha2 ?>">
        <span style="color: red;">
            <?php echo $resultadoFecha2; ?>
        </span><br>
        <br>

        <label for="radio">Radio obligatorio</label>
        <span style="color: red;">

        </span><br>
        <input type="radio" id="opcion1" name="mygroup" value="opcion1">
        <label for="opcion1">Option 1</label>

        <input type="radio" id="opcion2" name="mygroup" value="opcion2">
        <label for="opcion2">Option 2</label>

        <input type="radio" id="opcion3" name="mygroup" value="opcion3">
        <label for="opcion3">Option 3</label>
        <br><br>
        <label for="opciones">Elige una opción:</label>

        <select name="combo_ejemplo" id="opciones">
            <option value="1" selected>Opción 1</option>
            <option value="2">Opción 2 </option>
            <option value="3">Opción 3</option>
        </select>
        <br>
        <br>
        <label for="opciones">Elige al menos 1 y máximo 3:</label>
        <span style="color: red;">
            <?php echo $resultadoCheckBox; ?>
        </span><br>

        <input type="checkbox" id="option1" name="opcionesCheckBox[]" value="option1">
        <label for="option1">Option 1</label>

        <input type="checkbox" id="option2" name="opcionesCheckBox[]" value="option2">
        <label for="option2">Option 2</label>

        <input type="checkbox" id="option3" name="opcionesCheckBox[]" value="option3">
        <label for="option3">Option 3</label>

        <input type="checkbox" id="option1" name="opcionesCheckBox[]" value="option1">
        <label for="option1">Option 1</label>

        <input type="checkbox" id="option2" name="opcionesCheckBox[]" value="option2">
        <label for="option2">Option 2</label>

        <input type="checkbox" id="option3" name="opcionesCheckBox[]" value="option3">
        <label for="option3">Option 3</label>

        <br>
        <label for="telefono">telefono :</label>
        <input type="number" name="telefono" id="telefono" placeholder="600 000 000" value="<?= $telefono ?>"><br>
        <span style="color: red;">
            <?php echo $resultadoTelefono; ?>
        </span>
        <br>
        <label for="email">Email:</label>
        <input type="text" name="email" id="email" value="<?= $email ?>">
        <span style="color: red;">
            <?php echo $resultadoEmail; ?>
        </span><br>
        <br>
        <label for="contrasena">contraseña:</label>
        <input type="password" name="contrasena" id="contrasena">
        <span style="color: red;">
            <?php echo $resultadoContrasena; ?>
        </span><br>
        <br>
        <label for="documento">Subir documento :</label>
        <input type="file" name="documento" id="documento"><br>

        <input type="submit" value="Enviar">

    </form>
</body>

</html>