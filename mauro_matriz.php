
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
        <label for="filas">Introduce el número de filas : </label><br>
        <input type="number" name="filas" id="filas"><br>

        <input type="submit" value="enviar">
    </form>
</body>
</html>

<?php

$filas = $_POST["filas"];
$valor = 1;
$arrayMatriz = [[], []];

echo "<table border='1'>";
for ($i = 0; $i < $filas; $i++) {
echo "<tr>";
    for ($j = 0; $j < $filas; $j++) {
        if ($i > 0 && $j > 0) {
            $arrayMatriz[$i][$j] = $arrayMatriz[$i - 1][$j] + $arrayMatriz[$i][$j - 1];

        } else {
            $arrayMatriz[$i][$j] = 1;
        }
        echo "<td>".$arrayMatriz[$i][$j]."</td>";
    }
    echo "</tr>";

}
echo "</table>";
?>