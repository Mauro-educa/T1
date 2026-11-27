<?php
// $titulo = "Inicio | Proyectos de Alumnos";
require_once __DIR__ . '/encabezado.php';
?>
<?php
// $titulo = "Inicio | Proyectos de Alumnos";


require_once __DIR__ . '../controlador/alumnoController.php';

$listaAlumnosTabla = listartAlumno();
echo "<table border=1>";
echo "<th> id_alumno</th><th> nombre</th><th> apellido1</th>
<th> apellido2</th><th> email</th><th> telefono</th><th> ciclo</th>";
foreach ($listaAlumnosTabla as $alumnos) {
    echo "<tr>";
    foreach ($alumnos as $alumno) {
        echo "<td>$alumno[id_alumno]</td>
               <td> $alumno[nombre]</td>
               <td> $alumno[apellido1]</td>
               <td> $alumno[apellido2]</td>
                <td>$alumno[email]</td>
               <td> $alumno[telefono]</td>
               <td> $alumno[ciclo]</td>";
    }
    echo "</tr>";
}
echo "</table>";

?>
<?php require_once __DIR__ . '/pie.php'; ?>