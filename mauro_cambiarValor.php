

<?php
$datos = [2,5,9,7,6,3,1,5,4,8,3,2,6,9,3,5,1,2,3];
print_r($datos);
echo "<br>";
foreach($datos as $clave =>$valor ){
if($valor==3 ){
$datos[$clave]=$clave;
}
}

print_r($datos);

?>