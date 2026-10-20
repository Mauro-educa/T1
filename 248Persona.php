<?php

include_once "personaClass.php";

class Empleado extends Persona  
{
 

    public int $sueldo;
    public $telefonos = [];
 
    public DateTime $fNacimiento;
 
    public static int $sueldo_tope = 1200;
    public function __construct(
        string $nombre,
        string $apellido,
        int $edad,
        int $sueldo = 1000,
        DateTime $fNacimiento = new DateTime("2000-01-01")
    ) {
        parent::__construct($nombre, $apellido, $edad, $fNacimiento);

        $this->sueldo = $sueldo;
        $this->edad = $edad;
    }
 
 
 
    public function setSueldo(int $suel)
    {
        $sueldo_tope = $suel / 2;
        if ($sueldo_tope > 500) {
            echo "debe pagar impuestos";
        }
        $this->sueldo = $suel;
 
    }
        public function setFNacimiento($fNac)
    {
       
        $this->fNacimiento = $fNac;
 
    }
 
 

    public function getSueldo()
    {
 
        $sueldo_tope = $this->sueldo / 2;
        if ($sueldo_tope > 500) {
            echo "debe pagar impuestos";
        }
        return $this->sueldo;
    }
 

 
 
    public function getDatosCompleto(): string
    {
        return " " . $this->sueldo . "";
    }

    public function debePagarImpuestos(): bool
    {
        if ($this->sueldo > 1500) {
            return true;
        } else {
            return false;
        }
    }
    public function anadirTelefono(int $telefono): void
    {
        array_push($this->telefonos, $telefono);
    }
    public function listarTelefonos(): string
    {
        return implode(",", $this->telefonos);
    }
 
    public function vaciarTelefonos(): void
    {
        $telefonos = [];
    }
    // public function __toString()
    // {
    //     return "me llamo " . $this->nombre . "" . $this->apellido . "" . $this->sueldo . "";
    // }

}


 
?>