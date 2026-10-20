<?php
class Persona
{

    public string $nombre;
    public string $apellido;
    public DateTime $fNacimiento;

    public int $edad;

    public function __construct(string $nombre, string $apellido, int $edad,DateTime $fNacimiento = new DateTime("2000-01-01"))
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->fNacimiento = $fNacimiento;
        $this->edad=$edad;

    }



    public function setNombre(string $nom)
    {
        $this->nombre = ucwords($nom);
    }
    public function setApellido(string $ape)
    {
        $this->apellido = ucwords($ape);
    }


    public function setEdad(int $eda)
    {
        $this->edad = $eda;
    }

    public function setFNacimiento($fNac)
    {

        $this->fNacimiento = $fNac;

    }


    public function getNombre(): string
    {

        return ucwords($this->nombre);
    }
    public function getApellido(): string
    {

        return ucwords($this->apellido);
    }

    public function getEdad(): int
    {

        return $this->edad;
    }



    public function getFNacimiento(): DateTime
    {


        return $this->fNacimiento;
    }


    public function getDatosCompleto(): string
    {
        return $this->nombre . " " . $this->apellido . " ". $this->edad;
    }
    public function imprimirNombreCompleto()
    {
        echo "me llamo " . $this->nombre . "" . $this->apellido . "";
    }

    public function __toString(): string
    {
        return "me llamo " . $this->nombre . "" . $this->apellido . "";
    }
    public function edad(): string
    {
        $fecha1 = new DateTime("now");

        $intervalo = $this->fNacimiento->diff($fecha1);
        return "tiene  " . $intervalo->y . " años";
    }


}

?>