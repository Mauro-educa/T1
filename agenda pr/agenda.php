<?php
include_once "validador.php";
$nombre = $_POST["nombre"];
$telefono = $_POST["telefono"];
$avisoNombre = "";
$avisoTelefono = "";

if (isset($nombre)) {
    if ($nombre == "" || $nombre == null) {
        $avisoNombre = "el nombre no puede estar vacío";
    }
    $telefono = trim($telefono);
    if ($telefono != "" && validarTelefono($telefono)) {
        if ($agenda != null && array_key_exists($nombre, $agenda)) {
            $telefonoAnterior = array_slice($agenda, -1);
            $agenda[$nombre] = $telefonoAnterior;

        } else {
            $agenda[$nombre] = $telefono;
        }
    $avisoTelefono ="correcto";
    }else{
         $avisoTelefono ="telefono incorrecto";
    }


    if ($telefono == "") {

        if ($agenda != null && array_key_exists($nombre, $agenda)) {
            $agenda[$nombre] = "";
        }
    }
}



?>

<html>
<header>

</header>

<body>
    <textarea name="text" rows="10" cols="30">
    <?php if ($agenda != null) {
        foreach ($agenda as $nombre => $telefono) {
            echo "nombre " . $nombre . " telefono " . $telefono;
        }
        print_r($agenda);
    }
    ?>
    </textarea>

    </textarea>
    <form action="agenda.php" method="post">
        <label for="nombre">nombre:</label><br>
        <input type="text" id="nombre" name="nombre">
        <span><?php echo $avisoNombre ?></span>
        <br>
        <label for="telefono">Teléfono:</label><br>
        <input type="text" id="telefono" name="telefono">
        <span><?php echo $avisoTelefono ?></span>
        <br><br>
        <input type="submit" value="Submit">
    </form>

</body>

</html>