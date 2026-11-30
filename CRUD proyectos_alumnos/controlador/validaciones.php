<?php

function validaciones($archivo){
 validarDNI($archivo);
}
function validarDNI($archivo)
{
       $dni = "";
    if (isset($_GET["dni"])) {
        $dni = strip_tags(trim($_GET["dni"]));
    }
    trim($dni);
    if(strlen($dni)>9){
        header("Location: ../vista/".$archivo."?mensaje_dni=" . urlencode("debe tener menos de 9 caracteres"));
	exit;
    }
    return "correcto";
  
}

?>