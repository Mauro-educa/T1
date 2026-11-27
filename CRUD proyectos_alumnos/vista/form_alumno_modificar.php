<?php
// $titulo = "Inicio | Proyectos de Alumnos";
require_once __DIR__ . '/encabezado.php';
?>
<main>
    <h1>Modificar</h1>
    <form action="alumnoController.php" method="post">

        <label for="id_alumno">id del alumno:</label>
        <input type="number" name="id_alumno" id="id_alumno">

        <label for="dni">dni:</label>
        <input type="text" name="dni" id="dni">

        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre">

        <label for="apellido1">Primer apellido:</label>
        <input type="text" name="apellido1" id="apellido1">

        <label for="apellido2">segundo apellido :</label>
        <input type="text" name="apellido2" id="apellido2">

        <label for="email">Email:</label>
        <input type="text" name="email" id="email">

        <label for="telefono">telefono:</label>
        <input type="number" name="telefono" id="telefono">

        <label for="telefono">telefono:</label>
        <input type="number" name="telefono" id="telefono">

        <label for="ciclo">ciclo:</label>
        <input type="text" name="ciclo" id="ciclo">
    </form>
</main>
<?php 
if(modificarAlumno()){
    require_once __DIR__ . '/vista_alumno.php';
}
 ?>
<?php require_once __DIR__ . '/pie.php'; ?>