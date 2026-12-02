<?php
// $titulo = "Inicio | Proyectos de Alumnos";
require_once __DIR__ . '/../encabezado.php';

$mensaje_dni="";
if(isset($_GET["mensaje_dni"])){
$mensaje_dni=$_GET["mensaje_dni"];
}
?>
<main>
    <form action="../controlador/alumnoController.php" method="get">

        <label for="dni">dni:</label>
        <input type="text" name="dni" id="dni">
        <label for="mensaje_dni"><?= $mensaje_dni ?></label>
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
        <input type="hidden" name="accion" value="insertar">
        <button type="submit">insertar</button>
        <br>
    </form>
    <a href="../index.php">volver </a>
</main>
<?php require_once __DIR__ . '/../pie.php'; ?>