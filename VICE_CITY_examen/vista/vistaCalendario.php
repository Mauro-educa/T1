<?php include_once __DIR__ . '/../controlador/calendario_controlador.php';
?>
<DOCTYPE! html>
    <html>

    <head>

    </head>

    <body>

        <main>

            <form action=" ../controlador/calendario_controlador.php" method="get">

                <label for="nombre"> nombre</label>
                <input type="text" id="nombre" name="nombre">
                <br>
                <label for="barrio"> barrio</label>
                <input type="text" id="barrio" name="barrio">
                <br>
                <label for="fecha"> fecha</label>
                <input type="text" id="fecha" name="fecha">
                <br>
                <input hidden="hidden" id="accion" name="accion" value="insertarCarrera">
                <button type="submit">aceptar</button>
            </form>
            <br>
            <table>
                <th>nombre</th>
                <th>barrio</th>
                <th>fecha</th>
                <?php
                $listaCarreras = mostrarCarrera();
                if ($listaCarreras != null) {

                    foreach ($listaCarreras as $carrera) { ?>
                        <tr>
                            <td><?= $carrera["nombre"] ?></td>
                            <td><?= $carrera["barrio"] ?></td>
                            <td><?= $carrera["fecha"] ?></td>
                        </tr>
                    <?php }
                } ?>
            </table>

            <br>
            <!------------------------------------->
            <form action=" vistaCalendario.php" method="get">

                <label for="fila"> fila</label>
                <input type="text" id="fila" name="fila">
                <br>
                <label for="columna"> columna</label>
                <input type="text" id="columna" name="columna">
                <br>
                <label for="codigo"> codigo</label>
                <input type="text" id="codigo" name="codigo">
                <br>
                <button type="submit">aceptar</button>
            </form>
            <br>
            <table border="1">

                <?php
                $fila = "";
                if (isset($_GET["fila"])) {
                    $fila = $_GET["fila"];
                }
                $columna = "";
                if (isset($_GET["columna"])) {
                    $columna = $_GET["columna"];
                }
                $codigo = "";
                if (isset($_GET["codigo"])) {
                    $codigo = $_GET["codigo"];
                }
                 $listaCarreras = [];
                $listaCarreras = garajeMapa($fila, $columna, $codigo);
                if ($listaCarreras != null) {

                    for ($i = 0; $i < 4; $i++) {
                        ?>
                <tr>
                    <?php for ($j = 0; $j < 5; $j++) {
                        ?>
                    <td>
                        <?= $listaCarreras[$i][$j] ?>
                    </td>
                    <?php }
                    ?>
                </tr>
                <?php
                    }
                } ?>
            </table>

        </main>
        </main>

    </body>

    </html>