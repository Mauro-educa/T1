<?php
function generarMiContrasena($longitud = 0,$mayus=true, $caracterNumerico=true,$caracterEspecial=true)
{

    $contrasena = "";

    for ($i = 0; $i < $longitud; $i++) {
        $tipoCracter = rand(0, 3);
        if ($tipoCracter == 0) {
            $ascii = rand(97, 122);
            $caracter = chr($ascii);
            $contrasena .= $caracter;
        } elseif ($tipoCracter == 1 && $mayus) {
            $ascii  = rand(65, 90);
            $caracter = chr($ascii);
            $contrasena .= $caracter;
        }
        elseif ($tipoCracter == 2 && $caracterEspecial) {
            $ascii = rand(33, 47);
            $caracter = chr($ascii);
            $contrasena .= $caracter;
        }
        elseif ($tipoCracter == 3 && $caracterNumerico ) {
            $ascii = rand(48, 57);
            $caracter = chr($ascii);
            $contrasena .= $caracter;
        }
        else{
            $ascii = rand(97, 122);
            $caracter = chr($ascii);
            $contrasena .= $caracter;
        }

    }
    return $contrasena;
}
echo generarMiContrasena(10,true,true,true);

?>