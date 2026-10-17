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

        $this->sueldo = $suel;

    }
    public function setFNacimiento($fNac)
    {

        $this->fNacimiento = $fNac;

    }



    public function getSueldo()
    {
        return $this->sueldo;
    }

    public function pagarImpuestos()
    {
        if ($this->sueldo_tope < $this->sueldo && $this->edad > 21) {
            echo "debe pagar impuestos";
            return true;
        } else {
            echo " NO debe pagar impuestos";
            return false;
        }

    }




    public function getDatosCompleto(): string
    {
        return " " . $this->sueldo . "";
    }

    public function debePagarImpuestos(): bool
    {
        if ($this->sueldo > 1500) {
            echo "si paga impuestos <br>";
            return true;
        } else {
            echo "no paga impuestos <br>";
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

    public function __toString(): string
    {
        return parent::__toString() ." sueldo  " . $this->sueldo;
    }

}


$pepe = new Empleado("pepe", "garcia", 23, 1300);
echo "<br>".$pepe->getNombre();
$pepe->debePagarImpuestos();
$pepe->imprimirNombreCompleto();

echo "<br>".$pepe->getSueldo() ."<br>";
echo    $pepe->__toString();
?>