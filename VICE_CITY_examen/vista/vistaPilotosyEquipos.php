<?php include_once __DIR__ . '/../controlador/calendario_controlador.php';
?>
<DOCTYPE! html>
    <html>

    <head>

    </head>

    <body>
        <h2>pilotos y equipos</h2>
        <main>
            <h3>pilotos</h3>
            <form action=" ../controlador/calendario_controlador.php" method="get">

                <label for="codigo"> codigo</label>
                <input type="number" id="codigo" name="codigo">
                <br>
                <label for="nombre"> nombre</label>
                <input type="text" id="nombre" name="nombre">
                <br>
                <label for="apellidos"> apellidos</label>
                <input type="text" id="apellidos" name="apellidos">
                <br>

                <input hidden="hidden" id="accion" name="accion" value="insertarPiloto">
                <button type="submit">aceptar</button>
            </form>
            <br>
            <h3>equipos</h3>
            <form action=" ../controlador/calendario_controlador.php" method="get">

                <label for="codigo"> codigo</label>
                <input type="number" id="codigo" name="codigo">
                <br>
                <label for="piloto_principal"> cod de piloto principal</label>
                <input type="text" id="piloto_principal" name="piloto_principal">
                <br>
                <label for="copiloto"> copiloto</label>
                <input type="text" id="copiloto" name="copiloto">
                <br>
                <label for="lema"> lema</label>
                <input type="text" id="lema" name="lema">
                <br>

                <input hidden="hidden" id="accion" name="accion" value="insertarEquipo">
                <button type="submit">aceptar</button>
            </form>
            <br>
            <table>
                <th>piloto y copiloto</th>
                <th>lema</th>
                <th>infracciones</th>
                <th>premios (€)</th>

                <?php
                $listaEquipos = mostrarEquipo();
                if ($listaEquipos != null) {
                    foreach($listaEquipos as $equipo){
                    ?>
                    <tr>
                        <?php
                        $equipo["codigo"];
                        $listaPilotos = mostrarPiloto($equipo["piloto_principal"]);
                        ?>
                        <td> <?= $listaPilotos["nombre"] . " y " .
                            $listaPilotos["apellidos"] ?></td>
                        <?php ?>

                        <?php $listaPilotos = mostrarPiloto($equipo["copiloto"]);
                        ?>
                        <td> <?= $listaPilotos["nombre"] . " y " .
                            $listaPilotos["apellidos"] ?></td>
                        <?php ?>

                        <td><?= $equipo["lema"] ?></td>
                    </tr>
                <?php }}
                ?>
            </table>

        </main>

    </body>

    </html>