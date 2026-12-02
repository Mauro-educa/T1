<?php
include_once 'controlador.php';
$avisoNombre = "";
if (isset($_GET["avisoNombre"])) {
    $nombavisoNombrere = $_GET["avisoNombre"];
}
$avisoTelefono = "";
if (isset($_GET["avisoTelefono"])) {
    $avisoTelefono = $_GET["avisoTelefono"];
}

?>

<html>
<header>

</header>

<body>
    <table>
        <th>nombre</th>
        <th>telefono</th>
        <?php
        $listaContactos = mostrarContactos();
        if ($listaContactos != null) {
            foreach ($listaContactos as $contacto) { ?>
                <tr>
                    <td><?= $contacto["nombre"] ?></td>
                    <td><?= $contacto["telefono"] ?></td>
                </tr>
            <?php }
        } ?>
    </table>
    <form action="controlador.php" method="get">
        <label for="nombre">nombre:<br>
            <input type="text" id="nombre" name="nombre">
        </label>
        <span><?php echo $avisoNombre ?></span>
        <br>
        <label for="telefono">Teléfono:<br>
            <input type="text" id="telefono" name="telefono">
        </label>
        <span><?php echo $avisoTelefono ?></span>
        <br><br>
        <input hidden="hidden" id="accion" name="accion" value="insertarContacto">
        <input type="submit" value="Submit">
    </form>

</body>

</html>