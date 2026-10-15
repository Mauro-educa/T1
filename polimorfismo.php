<?php


class Producto
{
    public $codigo;
    public $nombre;
    public $NombreCorto;
    public $PVP;

    public function mostrarResumen()
    {
        echo $this->codigo;
    }

}

class Tv extends Producto
{
    public $pulgadas;
    public $tecnologia;
}

$t = new Tv();
$t->codigo = 33;
if ($t instanceof Producto) {
    echo $t->mostrarResumen();
}

$padre = get_parent_class($t);

echo "<br>la clase padre es: " . $padre;
$objetoPadre=new $padre();
echo $objetoPadre->mostrarResumen();
if (is_subclass_of($t, "producto")) {
    echo "<br> soy un hijo de producto";
}
?>