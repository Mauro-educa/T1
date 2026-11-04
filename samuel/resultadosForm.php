
<?php

include_once("libreriaValidaciones.php");

// Si se accede directamente, vuelve al formulario
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: formulario.php");
    exit;
}

$datosCorrectos = true;

$nombre = $_POST['nombre'] ?? "";
$nombre2 = $_POST['nombre2'] ?? "";
$apellido = $_POST['apellido'] ?? "";
$apellido2 = $_POST['apellido2'] ?? "";
$fecha = $_POST['fecha'] ?? "";
$fecha2 = $_POST['fecha2'] ?? "";
$telefono = $_POST['telefono'] ?? "";
$email = $_POST['email'] ?? "";
$contrasena = $_POST['contrasena'] ?? "";

// El nombre debe coincidir con el del formulario
$check = $_POST['opcionesCheckBox'] ?? [];

if (!is_array($check)) {
    $check = [];
}

// Ejecutamos las validaciones
$resultadoNombre = validarNombre($nombre);
$resultadoNombre2 = validarNombre2($nombre2);

$resultadoApellido = validarApellido($apellido);
$resultadoApellido2 = validarApellido2($apellido2);

$resultadoFecha = validarFecha($fecha);
$resultadoFecha2 = validarFecha2($fecha2);

$resultadoCheckBox = validarCheckBox($check);

$resultadoTelefono = validarTelefono($telefono);
$resultadoEmail = validarEmail($email);
$resultadoContrasena = validarContrasena($contrasena);

// Si hay algún error, volvemos al formulario
if (!$datosCorrectos) {

    $parametros = [
        "nombre" => $nombre,
        "nombre2" => $nombre2,
        "apellido" => $apellido,
        "apellido2" => $apellido2,
        "fecha" => $fecha,
        "fecha2" => $fecha2,
        "telefono" => $telefono,
        "email" => $email,
        "check" => $check,

        "nombreCorrecto" => $resultadoNombre,
        "nombre2Correcto" => $resultadoNombre2,
        "apellidoCorrecto" => $resultadoApellido,
        "apellido2Correcto" => $resultadoApellido2,
        "fechaCorrecta" => $resultadoFecha,
        "fecha2Correcta" => $resultadoFecha2,
        "telefonoCorrecto" => $resultadoTelefono,
        "emailCorrecto" => $resultadoEmail,
        "contrasenaCorrecta" => $resultadoContrasena,
        "checkCorrecto" => $resultadoCheckBox
    ];

    header("Location: formulario.php?" . http_build_query($parametros));
    exit;
}

?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Recepción</title>
</head>

<body>

    <header>
        Datos recibidos
    </header>

    <section>
        Nombre: <?= htmlspecialchars($nombre) ?><br>
        Segundo nombre: <?= htmlspecialchars($nombre2) ?><br>
        Primer apellido: <?= htmlspecialchars($apellido) ?><br>
        Segundo apellido: <?= htmlspecialchars($apellido2) ?><br>
        Fecha: <?= htmlspecialchars($fecha) ?><br>
        Segunda fecha: <?= htmlspecialchars($fecha2) ?><br>
        Teléfono: <?= htmlspecialchars($telefono) ?><br>
        Email: <?= htmlspecialchars($email) ?><br>
        Contraseña: No se muestra por seguridad.<br>

        Las opciones seleccionadas son:

        <?php
        foreach ($check as $valor) {
            echo " " . htmlspecialchars($valor);
        }
        ?>
    </section>

    <footer>
        <a href="formulario.php">Volver</a>
    </footer>

</body>
</html>
