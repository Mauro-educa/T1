<?php
// Inicializamos la bandera de validación
$datosCorrectos = true;

// Variables para los campos del formulario y los mensajes de error
$nombre = "";
$nombre2 = "";
$apellido = "";
$apellido2 = "";
$fecha = "";
$fecha2 = "";
$telefono = "";
$email = "";
$contrasena = "";
$check = [];

$resultadoNombre = "";
$resultadoNombre2 = "";
$resultadoApellido = "";
$resultadoApellido2 = "";
$resultadoFecha = "";
$resultadoFecha2 = "";
$resultadoCheckBox = "";
$resultadoTelefono = "";
$resultadoEmail = "";
$resultadoContrasena = "";

// Funciones de validación
function validarNombre($nombre) {
    global $datosCorrectos;
    $nombreSinEspacios = str_replace(" ", "", $nombre);
    if (ctype_alpha($nombreSinEspacios)) {
        return "Todo bien";
    } else {
        $datosCorrectos = false;
        return "Mal";
    }
}

function validarNombre2($nombre2) {
    global $datosCorrectos;
    $nombreSinEspacios = str_replace(" ", "", $nombre2);
    // Si está vacío y es opcional, lo damos por bueno, si trae algo validamos
    if (empty($nombre2) || ctype_alpha($nombreSinEspacios)) {
        return "Todo bien";
    } else {
        $datosCorrectos = false;
        return "Mal";
    }
}

function validarApellido($apellido) {
    global $datosCorrectos;
    $sinEspacios = str_replace(" ", "", $apellido);
    if (ctype_alnum($sinEspacios)) {
        return "Todo bien";
    } else {
        $datosCorrectos = false;
        return "Mal";
    }
}

function validarApellido2($apellido2) {
    global $datosCorrectos;
    $sinEspacios = str_replace(" ", "", $apellido2);
    if (empty($apellido2) || ctype_alnum($sinEspacios)) {
        return "Todo bien";
    } else {
        $datosCorrectos = false;
        return "Mal";
    }
}

function validarFecha($fecha) {
    global $datosCorrectos;
    $hoy = date('Y-m-d');
    if (!empty($fecha) && $fecha <= $hoy) {
        return "Todo bien";
    } else {
        $datosCorrectos = false;
        return "Mal";
    }
}

function validarFecha2($fecha2) {
    global $datosCorrectos;
    $hoy = date('Y-m-d');
    if (empty($fecha2) || $fecha2 <= $hoy) {
        return "Todo bien";
    } else {
        $datosCorrectos = false;
        return "Mal";
    }
}

function validarCheckBox($mygroup) {
    global $datosCorrectos;
    if (count($mygroup) >= 1 && count($mygroup) <= 3) {
        return "Todo bien";
    } else {
        $datosCorrectos = false;
        return "Mal";
    }
}

function validarTelefono($telefono) {
    global $datosCorrectos;
    $sinEspacios = str_replace(" ", "", $telefono);
    if (ctype_digit($sinEspacios)) {
        return "Todo bien";
    } else {
        $datosCorrectos = false;
        return "Mal";
    }
}

function validarEmail($email) {
    global $datosCorrectos;
    $sinEspacios = str_replace(" ", "", $email);
    if (preg_match("/[a-z_0-9]+[@][a-z0-9]+[.][a-z]{2,3}/", $sinEspacios)) {
        return "Todo bien";
    } else {
        $datosCorrectos = false;
        return "Mal";
    }
}

function validarContrasena($contrasena) {
    global $datosCorrectos;
    if (preg_match("/^(?=.*[a-zA-Z])(?=.*\d)(?=.*[^a-zA-Z0-9\s]).+$/", $contrasena)) {
        return "Todo bien";
    } else {
        $datosCorrectos = false;
        return "Mal";
    }
}

// Detectar si el formulario ha sido enviado
$enviado = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $enviado = true;

    $nombre = $_POST['nombre'] ?? "";
    $nombre2 = $_POST['nombre2'] ?? "";
    $apellido = $_POST['apellido'] ?? "";
    $apellido2 = $_POST['apellido2'] ?? "";
    $fecha = $_POST['fecha'] ?? "";
    $fecha2 = $_POST['fecha2'] ?? "";
    $telefono = $_POST['telefono'] ?? "";
    $email = $_POST['email'] ?? "";
    $contrasena = $_POST['contrasena'] ?? "";
    $check = $_POST['opcionesCheckBox'] ?? []; // Alineado con el name del formulario de abajo

    // Ejecutamos validaciones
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
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Formulario y Recepción</title>
    <style type="text/css">
        body { font-family: sans-serif; margin: 20px; }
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
            margin-top: 20px;
            background-color: red;
            font-weight: bold;
            color: white;
            padding: 10px;
            display: inline-block;
        }
        footer a { color: white; text-decoration: none; }
        .error { color: red; }
    </style>
</head>

<body>

<?php 
// 1. SI SE ENVIó EL FORMULARIO Y TODO ES CORRECTO -> MOSTRAR VISTA DE RECEPCIÓN
if ($enviado && $datosCorrectos): 
?>
    <header>
        Datos recibidos
    </header>

    <section>
        Nombre: <?= htmlspecialchars($nombre) ?><br>
        Segundo nombre: <?= htmlspecialchars($nombre2) ?><br>
        Apellido: <?= htmlspecialchars($apellido) ?><br>
        Segundo apellido: <?= htmlspecialchars($apellido2) ?><br>
        Primera fecha: <?= htmlspecialchars($fecha) ?><br>
        Segunda fecha: <?= htmlspecialchars($fecha2) ?><br>
        Teléfono: <?= htmlspecialchars($telefono) ?><br>
        Email: <?= htmlspecialchars($email) ?><br>

        Las cajas seleccionadas son: 
        <?php
        if (isset($check) && is_array($check)) {
            foreach ($check as $valor) {
                echo " " . htmlspecialchars($valor);
            }
        }
        ?>
    </section>

    <footer>
        <a href="formulario.php">Volver</a>
    </footer>

<?php 
// 2. SI NO SE HA ENVIADO O HAY ERRORES -> MOSTRAR EL HTML DEL FORMULARIO DE ABAJO
else: 
?>
    <header>
        Formulario de Registro
    </header>

    <form action="formConTodo.php" method="POST">

        <label for="nombre">Alfabético: </label>
        <input type="text" name="nombre" id="nombre" placeholder="Nombre" value="<?= htmlspecialchars($nombre) ?>">
        <span class="error"><?= $resultadoNombre ?></span>
        <br><br>

        <label for="nombre2">Alfabético opcional: </label>
        <input type="text" name="nombre2" id="nombre2" placeholder="Nombre" value="<?= htmlspecialchars($nombre2) ?>">
        <span class="error"><?= $resultadoNombre2 ?></span>
        <br><br>

        <label for="apellido">Alfanumérico: </label>
        <input type="text" name="apellido" id="apellido" placeholder="Apellido" value="<?= htmlspecialchars($apellido) ?>">
        <span class="error"><?= $resultadoApellido ?></span>
        <br><br>

        <label for="apellido2">Alfanumérico opcional: </label>
        <input type="text" name="apellido2" id="apellido2" placeholder="Apellido" value="<?= htmlspecialchars($apellido2) ?>">
        <span class="error"><?= $resultadoApellido2 ?></span>
        <br><br>

        <label for="fecha">Fecha:</label>
        <input type="date" name="fecha" id="fecha" value="<?= htmlspecialchars($fecha) ?>">
        <span class="error"><?= $resultadoFecha ?></span>
        <br><br>

        <label for="fecha2">Fecha Opcional:</label>
        <input type="date" name="fecha2" id="fecha2" value="<?= htmlspecialchars($fecha2) ?>">
        <span class="error"><?= $resultadoFecha2 ?></span>
        <br><br>

        <label for="radio">Radio obligatorio</label><br>
        <input type="radio" id="opcion1" name="mygroup" value="opcion1">
        <label for="opcion1">Option 1</label>
        <input type="radio" id="opcion2" name="mygroup" value="opcion2">
        <label for="opcion2">Option 2</label>
        <input type="radio" id="opcion3" name="mygroup" value="opcion3">
        <label for="opcion3">Option 3</label>
        <br><br>

        <label for="opciones">Elige una opción (Combo):</label>
        <select name="combo_ejemplo" id="opciones">
            <option value="1">Opción 1</option>
            <option value="2">Opción 2</option>
            <option value="3">Opción 3</option>
        </select>
        <br><br>

        <label for="opcionesCheckBox">Elige al menos 1 y máximo 3 (Checkboxes):</label>
        <span class="error"><?= $resultadoCheckBox ?></span><br>

        <input type="checkbox" id="option1" name="opcionesCheckBox[]" value="option1" <?= in_array('option1', $check) ? 'checked' : '' ?>>
        <label for="option1">Option 1</label>

        <input type="checkbox" id="option2" name="opcionesCheckBox[]" value="option2" <?= in_array('option2', $check) ? 'checked' : '' ?>>
        <label for="option2">Option 2</label>

        <input type="checkbox" id="option3" name="opcionesCheckBox[]" value="option3" <?= in_array('option3', $check) ? 'checked' : '' ?>>
        <label for="option3">Option 3</label>
        <br><br>

        <label for="telefono">Teléfono:</label>
        <input type="text" name="telefono" id="telefono" placeholder="600000000" value="<?= htmlspecialchars($telefono) ?>">
        <span class="error"><?= $resultadoTelefono ?></span>
        <br><br>

        <label for="email">Email:</label>
        <input type="text" name="email" id="email" value="<?= htmlspecialchars($email) ?>">
        <span class="error"><?= $resultadoEmail ?></span>
        <br><br>

        <label for="contrasena">Contraseña:</label>
        <input type="password" name="contrasena" id="contrasena">
        <span class="error"><?= $resultadoContrasena ?></span>
        <br><br>

        <label for="documento">Subir documento:</label>
        <input type="file" name="documento" id="documento">
        <br><br>

        <input type="submit" value="Enviar">

    </form>
<?php endif; ?>

</body>
</html>