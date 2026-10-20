<!DOCTYPE html>
<html lang="es">

<head>
    <title>
        titulo
    </title>
    <meta charset="UTF-8" />
</head>

<body>
    <form  method="POST">
        <label for="anio">Introduce el número del año : </label><br>
        <input type="number" name="anio" id="anio"><br>

        <input type="submit" value="enviar">
    </form>
</body>
</html>

<?php

$anio=$_POST["anio"];

if($anio%4==0 || $anio%400==0 && $anio%100!=0){
    echo "es bisiesto";
}
else{
    echo "NO es bisiesto";
}
?>