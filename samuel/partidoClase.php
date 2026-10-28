<?php
class Partido
{

    private int $roja;
    private int $amarilla;
    private int $penaltis;

    public function __construct(int $roja, int $amarilla, int $penaltis)
    {
        $this->roja = $roja;
        $this->amarilla = $amarilla;
        $this->penaltis = $penaltis;

    }

    public static function constructVacio(int $roja, int $amarilla, int $penaltis): self{
        return new self($roja, $amarilla, $penaltis);
    }

}
?>