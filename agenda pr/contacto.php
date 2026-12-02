<?php


class Contacto
{
    public string $nombre;
    public int $telefono;

    public function __construct(string $nombre, int $telefono)
    {
        $this->nombre = $nombre;
        $this->telefono = $telefono;


    }

    public function setNombre(string $nom)
    {
        $this->nombre = ucwords($nom);
    }

}



?>