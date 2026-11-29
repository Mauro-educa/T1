<?php
// $titulo = "Inicio | Proyectos de Alumnos";
require_once __DIR__ . '/../encabezado.php';
require_once __DIR__ . '/../controlador/alumnoController.php';
?>
<main>
    <h1>Modificar</h1>
    <form action="../controlador/alumnoController.php" method="get">

 
        <br>
        <label for="dni">dni:</label>
        <input type="text" name="dni" id="dni">
        <br>
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre">
        <br>
        <label for="apellido1">Primer apellido:</label>
        <input type="text" name="apellido1" id="apellido1">
        <br>
        <label for="apellido2">segundo apellido :</label>
        <input type="text" name="apellido2" id="apellido2">
        <br>
        <label for="email">Email:</label>
        <input type="text" name="email" id="email">
        <br>
        <label for="telefono">telefono:</label>
        <input type="number" name="telefono" id="telefono">
        <br>
        <label for="ciclo">ciclo:</label>
        <input type="text" name="ciclo" id="ciclo">
        <br>
        <input type="hidden" name="accion" value="modificar">
        <input type="hidden" name="id_alumno" value="<?= $_GET['id_alumno'] ?>">
        <button type="submit">modificar</button>
    </form>

</main>

<?php
if (modificarAlumno()) {
    require_once __DIR__ . '/vista_alumno.php';
}
?>
<?php require_once __DIR__ . '/../pie.php'; ?>