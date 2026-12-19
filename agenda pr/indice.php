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
$nombreBuscado = "";
if (isset($_GET["nombreBuscado"])) {
    $nombreBuscado = $_GET["nombreBuscado"];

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
        <input type="submit" value="aceptar">
    </form>



    <form action="indice.php" method="get">
        <label for="nombreBuscado">nombreBuscado:<br>
            <input type="text" id="nombreBuscado" name="nombreBuscado">
        </label>
        <span><?php echo $avisoNombre ?></span>

        <br><br>
        <input hidden="hidden" id="accion" name="accion" value="mostrarContacto">
        <input type="submit" value="buscar ">
    </form>

    <table>
        <th>nombre</th>
        <th>telefono</th>
        <?php
        $contacto = mostrarContacto($nombreBuscado);

        if ($contacto != null) {
            crearCookie($nombreBuscado);
            ?>
            <tr>
                <td><?= $contacto["nombre"] ?></td>
                <td><?= $contacto["telefono"] ?></td>
            </tr>

        <?php } ?>
    </table>
    <table>
        <th>nombre</th>
        <th>telefono</th>
        <?php
        if (isset($_COOKIE["contactoBuscado"]) && is_array($_COOKIE["contactoBuscado"])) {
            foreach ($_COOKIE["contactoBuscado"] as $nombreBuscado => $veces) {
                $contacto = mostrarContacto($nombreBuscado);
                if ($contacto != null) { ?>
                    <tr>
                        <td><?= htmlspecialchars($contacto["nombre"]) ?></td>
                        <td><?= htmlspecialchars($contacto["telefono"]) ?></td>
                        <td><?= $veces ?></td>
                    </tr>
                <?php }
            }
        }
        ?>
    </table>
</body>

</html>