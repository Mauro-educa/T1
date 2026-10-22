

<?php

$decimales;
$numMonedas = 0;
$pagado = 100;
$pagado =number_format($pagado, 2);

$valor = 46.37;
$valor=number_format($valor, 2);
echo "valor ".$valor. " se paga:  ". $pagado ."<br>";
$cambio = $pagado - $valor;
while ($cambio > 0.01) {
    if ($cambio > 2) {
        $numMonedas++;
        $cambio -= 2;
    } elseif ($cambio > 1) {
        $numMonedas++;
        $cambio -= 1;
    } elseif ($cambio > 0.5) {
        $cambio -= 0.5;
        $numMonedas++;
    } elseif ($cambio > 0.2) {
        $cambio -= 0.2;
        $numMonedas++;
    } elseif ($cambio > 0.1) {
        $cambio -= 0.1;
        $numMonedas++;
    } elseif ($cambio > 0.05) {
        $cambio -= 0.05;
        $numMonedas++;
    } elseif ($cambio > 0.02) {
        $cambio -= 0.02;
        $numMonedas++;
    } elseif ($cambio > 0.01) {
        $cambio -= 0.01;
        $numMonedas++;
    }
    

}
echo "se necesitan ".$numMonedas." monedas";
?>