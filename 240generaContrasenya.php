<?php
function generarContrasena($longitud = 0)
{

    $contrasena = "";

    for ($i = 0; $i < $longitud; $i++) {
        $letraOnumero = rand(0, 1);
        if ($letraOnumero >= 1) {
            $ascii = rand(97, 122);
            $caracter = chr($ascii);
            $contrasena .= $caracter;
        } else {
            $numero = rand(0, 9);
            $contrasena .= $numero;
        }

    }
    return $contrasena;
}
echo generarContrasena(10);

?>