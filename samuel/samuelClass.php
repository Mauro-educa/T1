<?php

require "arrayAsocSamuel.php";
class Samuel
{

    private string $asignatura;
    private float $nota;


    function __construct(string $asignatura, int $nota)
    {
        $this->asignatura = $asignatura;
        $this->nota = $nota;
    }

    public static function construirDefecto(string $asignatura, int $nota):self
    {
        return new self($asignatura,$nota);
    }

    function setAsignatura($asi)
    {
        $this->asignatura = $asi;
    }

    function setNota($nota)
    {
        $this->asignatura = $nota;
    }

    function getAsignatura(): string
    {
        return $this->asignatura;
    }

    function getNota(): float
    {
        return $this->nota;
    }

    function restarNota()
    {

        $arrayAlumnos = ["samuel" => 5, "mauro" => 7, "alonso" => 0.2, "david" => 3, "javi" => 0];
        function restarSamuel(&$arrayAlumnos)
        {
            print_r($arrayAlumnos);
            echo "<br>";
            $cant = 0;
            foreach ($arrayAlumnos as $nombre => $nota) {
                if ($nombre != "samuel" && $nota > 0) {
                    if ($arrayAlumnos[$nombre] > 1) {
                        $arrayAlumnos[$nombre] = $nota - 1;
                        $cant = 1;
                    }
                    if ($arrayAlumnos[$nombre] < 1) {
                        $arrayAlumnos[$nombre] = 0;
                        $cant = $nota;
                    }
                    if ($arrayAlumnos["samuel"] < 10) {
                        $arrayAlumnos["samuel"] += $cant;
                        if ($arrayAlumnos["samuel"] > 10) {
                            $arrayAlumnos["samuel"] = 10;
                        }
                    }
                }
            }
            print_r($arrayAlumnos);
        }
        return $arrayAlumnos;
    }

}

?>