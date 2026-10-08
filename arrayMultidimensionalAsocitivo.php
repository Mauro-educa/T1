***arrayMultidimensionalAsocitivo: Inventa un array multidimensional de tipo asociativo. Añade datos
 y léelo. Realiza un cambio (por ejemplo aumentar la nómina) Crea arrays unidimesionales donde guardes los datos en ese recorrido
 Muestra posteriormente los datos de esos creados. (NOTA: Puedes usar formulario para introducir datos).
 <?ph
 $personas = array(
    array("Nombre" => "Juan", "Edad" => 25),
    array("Nombre" => "María", "Edad" => 30)
);

echo count($personas); // Esto imprimirá la cantidad de elementos (2)

$nuevaPersona = array("Nombre" => "Carlos", "Edad" => 28);
array_push($personas, $nuevaPersona); // Agrega una nueva persona
print_r($personas); // Esto imprimirá el array modificado

array_pop($personas); // Elimina la última persona
print_r($personas); // Esto imprimirá el array modificado

$nuevasPersonas = array(
    array("Nombre" => "Laura", "Edad" => 32),
    array("Nombre" => "Pedro", "Edad" => 29)
);
$personasCompleto = array_merge($personas, $nuevasPersonas);
print_r($personasCompleto); // Esto imprimirá el array combinado
