<?php

// function insertar($agenda,$telefono,$nombre){
//     $telefono=trim($telefono);
//     if($telefono!="" ){
//         if($agenda!=null && array_key_exists($nombre,$agenda)){
//            $telefonoAnterior= array_slice($agenda, -1);
//             $agenda[$nombre]=$telefonoAnterior;
//                 return $agenda;

//         }
//         else{
//              $agenda[$nombre]=$telefono;
//              return $agenda;
//         }
//     }

// }

// function borrar($agenda,$telefono,$nombre){
//     $telefono=trim($telefono);
//     if($telefono=="" ){
        
//         if($agenda!=null && array_key_exists($nombre,$agenda)){
//                 $agenda[$nombre]="";
//                 return $agenda;
//         }
//     }
// }

function validarTelefono($telefono){

   if(preg_match("/^[6,9,7][0-9]{8}$/",$telefono) || $telefono="") {
            return true;
   }
    else{
        return false;
    }
}





?>