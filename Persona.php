<?php

class Persona
{

    public string $nombre;
    public string $apellido;

    public int $nacimiento;
    private const anio = 2026;

    public function __construct(string $nombre, string $apellido, int $nacimiento)
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->nacimiento = $nacimiento;

    }

    public function setNombre(string $nom)
    {
        $this->nombre = ucwords($nom);
    }
    public function setApellido(string $ape)
    {
        $this->apellido = ucwords($ape);
    }
    public function setNacimiento(int $naci)
    {

        if (18 <= self::anio -  $naci) {
            echo "mayor de edad";
        }else{
            echo "menor de edad";
        }
        $this->nacimiento = $naci;

    }


    public function getNombre()
    {

        return ucwords($this->nombre);
    }
    public function getApellido()
    {

        return ucwords($this->apellido);
    }

    public function getNacimiento()
    {
        if (18 <= self::anio - $this->nacimiento) {
            echo "mayor de edad";
        }
        else{
            echo "menor de edad";
        }
        return $this->nacimiento;
    }
    public function imprimirNombreCompleto()
    {
        echo "me llamo " . $this->nombre . "" . $this->apellido . "";
    }
    public function __toString()
    {
        return "me llamo " . $this->nombre . "" . $this->apellido . "" . $this->nacimiento . "";
    }

}

?>