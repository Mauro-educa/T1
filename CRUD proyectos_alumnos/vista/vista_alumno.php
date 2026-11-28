<?php
// $titulo = "Inicio | Proyectos de Alumnos";

require_once __DIR__ . '/../controlador/alumnoController.php';

$id = "";
if (isset($_GET["id_alumno"])) {
    $id = strip_tags(trim($_GET["id_alumno"]));
}
$listaAlumnos = listarAlumnoId($id);

require_once __DIR__ . '/encabezado.php';
?>

<main>
    <section class="portada">
        <p>Consultaalumnos.</p>
        <a class="boton" href="proyectos.php">Acceder a la aplicación</a>
    </section>

    <section class="listado">
        <h2>Alumnos</h2>
        <a class="boton" href="form_alumnos_insert.php">Añadir alumno</a>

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

                    </tr>
                <?php }
            } ?>
        </table>
    </section>
</main>
<?php require_once __DIR__ . '/pie.php'; ?>