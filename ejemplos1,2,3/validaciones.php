<?php
function validarFecha($fecha)
{
    if (preg_match("/^[0-9]{1,2}\-[0-9]{1,2}\-[0-9]{4}$/", $fecha)) {
        return false;
    }
    $arrFecha = explode('-', $fecha);
    $dia = intval($arrFecha[0]);
    $mes = intval($arrFecha[0]);
    $anio = intval($arrFecha[0]);
    if (!checkdate($mes, $dia, $anio)) {
        return false;
    }
    $fecha1 = new DateTimeImmutable($fecha);
    $fechaActual = new DateTime();

    if ($fecha1 > $fechaActual) {
        return true;
    }
    return true;

}
?>