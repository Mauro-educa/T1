<?php
include_once 'controlador.php';



function validarNombreTelefono($nombre, $telefono)
{
    $nombre = trim($nombre);
    if ($nombre != "") {
        $telefono = trim($telefono);
        if ($telefono != "") {
            if (preg_match("/^[697][0-9]{8}$/", $telefono)) {
                nombreExiste($nombre, $telefono);
                exit();
            } else {
                $http = "Location: indice.php?";
                $http .= "avisoTelefono=" . urlencode("el teléfono debe empezar por 6 o 9 y contener 9 cifras");
                header($http);
                exit();
            }
        } else {
            $http = "Location: indice.php?";
            $http .= "avisoTelefono=" . urlencode("si teléfono está vacío se elimina el contacto");
            header($http);
            telefonoVacio($nombre, $telefono);
            exit();
        }
    } else {
        $http = "Location: indice.php?";
        $http .= "avisoNombre=" . urlencode("el nombre no puede estar vacío");
        header($http);
        exit();

    }
}


function telefonoVacio($nombre, $telefono)
{
    $telefono = trim($telefono);
    if ($telefono == "" && $nombre != "") {
        eliminarContacto($nombre);
    }
}
function nombreExiste($nombre, $telefono)
{
    $existe = false;
    $listaContactos = mostrarContactos();
    foreach ($listaContactos as $contacto) {
        if (mb_strtolower(trim($contacto["nombre"])) == mb_strtolower($nombre)) {
            actualizarContacto($nombre, $telefono);
            $existe = true;
            exit();

        }
    }
    if (!$existe) {
        insertarContacto($nombre, $telefono);
    }

    return true;
}

// function nombreExiste($nombre)
// {
//     $nombre = trim($nombre);
//     $listaContactos = mostrarContactos();
//     foreach ($listaContactos as $contacto) {
//         if ($contacto == $nombre) {
//             $http = "Location: indice.php?";
//             $http .= "avisoNombre=" . urlencode("ya existe un contacto con ese nombre");
//             header($http);
//             return false;
//         }
//     }
//     return true;
// }

// function existen()
// {
//     $nombre = $_POST["nombre"];
//     $telefono = $_POST["telefono"];
//     $avisoNombre = "";
//     $avisoTelefono = "";

//     if (isset($nombre)) {
//         if ($nombre == "" || $nombre == null) {
//             $avisoNombre = "el nombre no puede estar vacío";
//         }
//         $telefono = trim($telefono);
//         if ($telefono != "" && validarTelefono($telefono)) {
//             if ($agenda != null && array_key_exists($nombre, $agenda)) {
//                 $telefonoAnterior = array_slice($agenda, -1);
//                 $agenda[$nombre] = $telefonoAnterior;

//             } else {
//                 $agenda[$nombre] = $telefono;
//             }
//             $avisoTelefono = "correcto";
//         } else {
//             $avisoTelefono = "telefono incorrecto";
//         }


//         if ($telefono == "") {

//             if ($agenda != null && array_key_exists($nombre, $agenda)) {
//                 $agenda[$nombre] = "";
//             }
//         }
//     }
// }

// function validarTelefono($telefono)
// {
//     $telefono = trim($telefono);
//     if ($telefono != "") {
//         if (preg_match("/^[6,9,7][0-9]{8}$/", $telefono) || $telefono = "") {

//             return true;
//         } else {
//             $http = "Location: indice.php?";
//             $http .= "avisoTelefono=" . urlencode("el teléfono debe empezar por 6 o 9 y contener 9 cifras");
//             header($http);
//             return false;
//         }
//     } else {
//         $http = "Location: indice.php?";
//         $http .= "avisoTelefono=" . urlencode("el telefono no puede estar vacío");
//         header($http);
//         return false;
//     }
// }
// function validarNombre($nombre)
// {
//     $nombre = trim($nombre);
//     if ($nombre != "") {
//         return true;
//     } else {
//         $http = "Location: indice.php?";
//         $http .= "avisoNombre=" . urlencode("el nombre no puede estar vacío");
//         header($http);
//         return false;
//     }
// }
?>