

<?php
$datos = [2,5,9,7,6,3,1,5,4,8,3,2,6,9,3,5,1,2,3];
$datosOrdenado=$datos;
sort($datosOrdenado);
$datosSinRepe=[];
foreach($datosOrdenado as $valor  ){
if(!in_array($valor,$datosSinRepe)){
array_push($datosSinRepe,$valor);
}
}
print_r($datosOrdenado);
echo "<br>";
print_r($datosSinRepe);
echo "<br>";

$datos = [2,5,9,7,6,3,1,5,4,8,3,2,6,9,3,5,1,2,3];
for ($i=0;$i<count($datos)-1;$i++){
if($datos[$i]>$datos[$i+1]){
    $aux=$datos[$i];
    $datos[$i]=$datos[$i+1];
     $datos[$i+1]=$aux;
    $i=-1;
}
}
print_r($datos);

?>