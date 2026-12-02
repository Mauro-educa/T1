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

        </main>

    </body>

    </html>