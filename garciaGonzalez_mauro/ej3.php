<?php
include_once "ej2.php";

//?var1=1r&var2=2&var3&var4=4&var5=5
//?var1=1r&var2=2&var3&var4=4&var5=5&especial1=6&especial2=7
$arr1 = [[], []];
$arr2 = [[], []];
$arrAleatorios = numAleatorios($arr1, 1, 50, 25, true);
$var1 = $_GET["var1"];
$var2 = $_GET["var2"];
$var3 = $_GET["var3"];
$var4 = $_GET["var4"];
$var5 = $_GET["var5"];

$especial1 = $_GET["especial1"];
$especial2 = $_GET["especial2"];
echo "<table border=1>";
$numTabla = 0;
$numNormalesAcertado = 0;
for ($i = 0; $i < 7; $i++) {
    echo "<tr>";
    for ($j = 0; $j < 7; $j++) {
        $numTabla++;
        if (in_array($numTabla, $arrAleatorios)) {
            
            if ($numTabla == $var1) {
                echo "<td bgcolor='green'>" . $numTabla . "</td>";
                $numNormalesAcertado++;
            } elseif ($numTabla == $var2) {
                echo "<td bgcolor='green'>" . $numTabla . "</td>";
                $numNormalesAcertado++;
            } elseif ($numTabla == $var3) {
                echo "<td bgcolor='green'>" . $numTabla . "</td>";
                $numNormalesAcertado++;
            } elseif ($numTabla == $var4) {
                echo "<td bgcolor='green'>" . $numTabla . "</td>";
                $numNormalesAcertado++;
            } elseif ($numTabla == $var5) {
                echo "<td bgcolor='green'>" . $numTabla . "</td>";
                $numNormalesAcertado++;
            } else {
                echo "<td>" . $numTabla . "</td>";
            }
        } else {
            echo "<td>" . $numTabla . "</td>";
        }
    }
}

echo "</tr>";
echo "</table>";

echo "<table border=1>";
$numEstrella = 0;
$numEspecialesAcertado = 0;

for ($i = 0; $i < 4; $i++) {
    echo "<tr>";
    for ($j = 0; $j < 3; $j++) {
        $numEstrella++;
        if (in_array($numEstrella, $arrAleatorios)) {

            if ($numEstrella == $especial1) {
                echo "<td bgcolor='green'>" . $numEstrella . "</td>";
                $numEspecialesAcertado++;
            } elseif ($numEstrella == $especial2) {
                echo "<td bgcolor='green'>" . $numEstrella . "</td>";
                $numEspecialesAcertado++;
            } else {
                echo "<td>" . $numEstrella . "</td>";
            }
        } else {
            echo "<td>" . $numEstrella . "</td>";
        }
    }
}


echo "</tr>";
echo "</table>";

echo "ha acertado " . $numNormalesAcertado . " normales " . $numEspecialesAcertado . " especiales ";
?>