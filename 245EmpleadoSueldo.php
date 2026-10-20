<?php
class Empleado
{

    public string $nombre;
    public string $apellido;

    public int $sueldo;
    public $telefonos = [];

    public $fNacimiento = Date();

    public static int $sueldo_tope = 1200;
    public function __construct(string $nombre, string $apellido, int $sueldo = 1000, $fNacimiento)
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->sueldo = $sueldo;
        $this->fNacimiento = $fNacimiento;

    }



    public function setNombre(string $nom)
    {
        $this->nombre = ucwords($nom);
    }
    public function setApellido(string $ape)
    {
        $this->apellido = ucwords($ape);
    }
    public function setSueldo(int $suel)
    {
        $sueldo_tope = $suel / 2;
        if ($sueldo_tope > 500) {
            echo "debe pagar impuestos";
        }
        $this->sueldo = $suel;

    }


    public function getNombre()
    {

        return ucwords($this->nombre);
    }
    public function getApellido()
    {

        return ucwords($this->apellido);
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
        return $this->nombre . " " . $this->apellido . " " . $this->sueldo . "";
    }
    public function imprimirNombreCompleto()
    {
        echo "me llamo " . $this->nombre . "" . $this->apellido . "";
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
    public function __toString()
    {
        return "me llamo " . $this->nombre . "" . $this->apellido . "" . $this->sueldo . "";
    }
    public function edad()
    {
        $fecha1 = new DateTime('2011-01-01');
        $fecha2 = new DateTime('2011-05-03');
        $intervalo = $fecha1->diff($fecha2);
        return "me llamo " . $this->nombre . "" . $this->apellido . "" . $this->sueldo . "";
    }
}

?>