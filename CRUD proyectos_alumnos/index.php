<?php

$titulo = "Inicio | Proyectos de Alumnos";

require_once __DIR__ . '/controlador/alumnoController.php';
$listaAlumnos = listarAlumnoPDO();

require_once __DIR__ . '/encabezado.php';
?>

<main>
    <section class="portada">
        <h2>Bienvenido a la aplicación de Proyectos de Alumnos</h2>
        <p>Consulta, registra y gestiona los proyectos realizados por los alumnos.</p>
        <a class="boton" href="proyectos.php">Acceder a la aplicación</a>
    </section>

    <section class="listado">
        <h2>Alumnos</h2>
        <a class="boton" href="vista/form_alumno_insert.php">Añadir alumno</a>

        <table class="tabla">
            <tr>
                <th>ID</th>
                <th>dni</th>
                <th>Nombre</th>
                <th>Apellido 1</th>
                <th>Apellido 2</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Ciclo</th>
                <th colspan="2">Acciones</th>
            </tr>
            <?php
            if ($listaAlumnos == null) {
                echo "no hay registros";
            } else {
                foreach ($listaAlumnos as $alumno) { ?>
                    <tr>
                        <td><?= $alumno['id_alumno'] ?></td>
                        <td><?= $alumno['dni'] ?></td>
                        <td><?= $alumno['nombre'] ?></td>
                        <td><?= $alumno['apellido1'] ?></td>
                        <td><?= $alumno['apellido2'] ?></td>
                        <td><?= $alumno['email'] ?></td>
                        <td><?= $alumno['telefono'] ?></td>
                        <td><?= $alumno['ciclo'] ?></td>
                        <td>

                            <form action="vista/form_alumno_modificar.php" method="get">
                                <input type="hidden" name="id_alumno" value="<?= $alumno['id_alumno'] ?>">
                                <button type="submit">Modificar</button>
                            </form>
                        </td>
                        <td>
                            <form action="controlador/alumnoController.php" method="get">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id_alumno" value="<?= $alumno['id_alumno'] ?>">
                                <button type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php }
            } ?>
        </table>
    </section>
</main>

<?php require_once __DIR__ . '/pie.php'; ?>