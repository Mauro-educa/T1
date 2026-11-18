***arrayMultidimensionalAsocitivo: Inventa un array multidimensional de tipo asociativo.
Añade datos y léelo.
Realiza un cambio (por ejemplo aumentar la nómina)
Crea arrays unidimesionales donde guardes los datos en ese recorrido
Muestra posteriormente los datos de esos creados. (NOTA: Puedes usar formulario para introducir datos).


<!DOCTYPE html>
<html lang="es">

<head>
    <title>
        titulo
    </title>
    <meta charset="UTF-8" />
</head>

<body>
    <form method="POST">
        <label for="nombre">Nombre: </label><br>
        <input type="text" name="nombre" id="nombre"><br>



        <label for="anio">Años:</label><br>
        <input type="text" name="anio" id="anio"><br>


        <label for="nomina">nomina:</label><br>
        <input type="text" name="nomina" id="nomina"><br>

        <input type="submit" value="enviar">

    </form>
</body>

</html>
<?php

$nombre = $_POST["nombre"];
$nomina = $_POST["nomina"];
$anio = $_POST["anio"];

$personas = array(
    array("Nombre" => "Juan", "Edad" => 25),
    array("Nombre" => "María", "Edad" => 30)
);

$nuevaPersona = array("Nombre" => $nombre, "Edad" => $anio, "Nomina" => $nomina);
array_push($personas, $nuevaPersona);
print_r($personas);
echo "<br>";


$nombre = array();
$edad = array();
$nomina = array();
foreach ($personas as $persona => $array) {
    if (!isset($personas[$persona]["Nomina"])) {
        $personas[$persona]["Nomina"] = 0;
    }
    $personas[$persona]["Nomina"] += 1000;
    foreach ($array as $clave => $valor) {
        $nombre[] = $personas[$persona]["Nombre"];
        $edad[] = $personas[$persona]["Nombre"];
        $nomina[] = $personas[$persona]["Nomina"];
    }
}

print_r($personas);
echo "<br>";
$person1 = array();
$person2 = array();
$person3 = array();

$person1 = $personas[0];
$person2 = $personas[1];
if (count($personas) > 2) {
    $person3 = $personas[2];
}
print_r($person1);
echo "<br>";
print_r($person2);
echo "<br>";
print_r($person3);
echo "<br>";

?>