<?php



$validCorreo = "/[a-z_0-9]+[@][a-z0-9]+[.][a-z]{2,3}/";

function validarNombre($nombre)
{
    $validNombre = "/.{3}/";

    if (preg_match($validNombre, $nombre)) {
        return "correcto";
    } else {
        return "Mal";
    }
}


function validarApellido($apellido)
{
    $validApellidos = "/.{3} .{3}/";

    if (preg_match($validApellidos, $apellido)) {
        return "Correcto";
    } else {
        return "Mal";
    }
}


function validarFecha($fecha)
{
    $validFecha = "/^[0-9]{1,2}\/[0-9]{1,2}\/[0-9]{4}$/";

    if (preg_match($validFecha, $fecha)) {

        $fechaNacimiento = DateTime::createFromFormat('d/m/Y', $fecha);
        $hoy = new DateTime();

        if ($fechaNacimiento->format('d/m/Y') == $fecha) {

            $intervalo = $fechaNacimiento->diff($hoy);

            if ($fechaNacimiento > $hoy) {
                return "La fecha no puede ser futura";
            }

            if ($intervalo->y >= 18) {
                return "Correcto";
            } else {
                return "Debes ser mayor de edad";
            }

        } else {
            return "Fecha inexistente";
        }

    } else {
        return "Mal formato";
    }
}


function validarDNI($dni)
{
    $validDNI = "/^[0-9]{8}[a-z]{1}$/i";
    $numeros = substr($dni, 0, 8);
    
    $numeros=intval($numeros);
     echo $numeros;
     echo "<br>";
    $letraFinal = substr($dni, 8, 1);
     echo $letraFinal;
    $letra = "";
    $resto = 0;
    if (preg_match($validDNI, $dni)) {

        $resto = $numeros % 23;

        switch ($resto) {
            case 0:
                $letra = "t";
                break;
            case 1:
                $letra = "r";
                break;
            case 2:
                $letra = "w";
                break;
            case 3:
                $letra = "a";
                break;
            case 4:
                $letra = "g";
                break;
            case 5:
                $letra = "m";
                break;
            case 6:
                $letra = "y";
                break;
            case 7:
                $letra = "f";
                break;
            case 8:
                $letra = "p";
                break;
            case 9:
                $letra = "d";
                break;
            case 10:
                $letra = "x";
                break;
            case 11:
                $letra = "b";
                break;
            case 12:
                $letra = "n";
                break;
            case 13:
                $letra = "j";
                break;
            case 14:
                $letra = "z";
                break;
            case 15:
                $letra = "s";
                break;
            case 16:
                $letra = "q";
                break;
            case 17:
                $letra = "v";
                break;
            case 18:
                $letra = "h";
                break;
            case 19:
                $letra = "l";
                break;
            case 20:
                $letra = "c";
                break;
            case 21:
                $letra = "k";
                break;
            case 22:
                $letra = "e";
                break;

        }
        if ($letra == $letraFinal) {
            return "el dni es correcto";
        } else {
            return "hay un error en el dni";
        }

    } else {
        return "Mal";
    }
}

function validarEmail($email)
{
    $sinEspacios = str_replace(" ", "", $email);

    if (preg_match("/[a-z_0-9]+[@][a-z0-9]+[.][a-z]{2,3}/", $sinEspacios)) {
        return "Todo bien";
    } else {
        return "Mal";
    }
}



?>