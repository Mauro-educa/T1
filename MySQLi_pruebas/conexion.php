<?php
$conexion = mysqli_connect("localhost", "root", "", "pruebas");
if (mysqli_connect_errno()) {
    echo " fallo al conectar a MySQL:" . mysqli_connect_error();
    exit;

}
echo "<h1> conectado <h1>";

$consulta = "select * from persona";
$listaPersonas = mysqli_query($conexion, $consulta);

if ($listaPersonas) {
    foreach ($listaPersonas as $persona) {
        echo "
        $persona[id]
         $persona[nombre]
          $persona[apellidos]
           $persona[telefono]
            <br>
        ";
    }
}
?>