<?php

$decimales;
$numMonedas=0;
$valor = 46.00;
while ($valor >0.01) {
    switch ($valor) {
        if( $valor > 2){
            $numMonedas++;
            $valor -= 2;
            }
        if( $valor > 1){
            $numMonedas++;
            $valor -= 1;
            }
        if( $valor > 0.5){
            $valor -= 0.5;
            $numMonedas++;
            }
        if( $valor > 0.2){
            $valor -= 0.2;
            $numMonedas++;
            }
        if( $valor > 0.1){
            $valor -= 0.1;
            $numMonedas++;
            }
        if( $valor > 0.05){
            $valor -= 0.05;
            $numMonedas++;
            }
        if( $valor > 0.02){
            $valor -= 0.02;
            $numMonedas++;
            }
        if( $valor > 0.01){
            $valor -= 0.01;
            $numMonedas++;
            }
    }
}
echo $numMonedas;
?>