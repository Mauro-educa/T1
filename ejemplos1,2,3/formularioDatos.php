<?php
$ISBN = "";
if (isset($_GET['ISBN'])) {
    $ISBN = strip_tags(trim($_GET['ISBN']));
}
$titulo = "";
if (isset($_GET['titulo'])) {
    $titulo = strip_tags(trim($_GET['titulo']));
}
$autor = "";
if (isset($_GET['autor'])) {
    $autor = strip_tags(trim($_GET['autor']));
}
$tematica = "";
if (isset($_GET['tematica'])) {
    $tematica = strip_tags(trim($_GET['tematica']));
}
$fecha = "";
if (isset($_GET['fecha'])) {
    $fecha = strip_tags(trim($_GET['fecha']));
}
$n_paginas = "";
if (isset($_GET['n_paginas'])) {
    $n_paginas = strip_tags(trim($_GET['n_paginas']));
}
$posicion = "";
if (isset($_GET['posicion'])) {
    $posicion = strip_tags(trim($_GET['posicion']));
}

$ejemplar = "";
if (isset($_GET['ejemplar'])) {
    $ejemplar = strip_tags(trim($_GET['ejemplar']));
}
$prestado = "";
if (isset($_GET['prestado'])) {
    $prestado = strip_tags(trim($_GET['prestado']));
}


$posicion = "";
if (isset($_GET['posicion'])) {
    $posicion = strip_tags(trim($_GET['posicion']));
}
$planta = "";
if (isset($_GET['planta'])) {
    $planta = strip_tags(trim($_GET['planta']));
}
$seccion = "";
if (isset($_GET['seccion'])) {
    $seccion = strip_tags(trim($_GET['seccion']));
}
$estanteria = "";
if (isset($_GET['estanteria'])) {
    $estanteria = strip_tags(trim($_GET['estanteria']));
}
$descripcion = "";
if (isset($_GET['descripcion'])) {
    $descripcion = strip_tags(trim($_GET['descripcion']));
}
$mensaje = "";
if (isset($_GET['mensaje'])) {
    $mensaje = strip_tags(trim($_GET['mensaje']));
}

?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <title>Solicitar Saldo</title>
    <style type="text/css">
        header {
            padding: 20px;
            font-size: 2em;
            font-weight: bold;
            background-color: red;
            color: white;
            margin-bottom: 15px;
        }

        section {
            width: 450px;
            margin: 0 auto;
        }
    </style>
</head>

<body>
    <header>
        Solicitar saldo
    </header>
    <section>
        <p style="color: red"><?= $mensaje ?></p>
        <form action="ejemplo01.php" method="post">
            <label for="ISBN">ISBN: </label><br>
            <input type="text" name="ISBN" size="24" maxlength="24" value="<?= $ISBN ?>" />
            <br /><br />
            <label for="titulo">titulo: </label><br>
            <input type="text" name="titulo" size="24" maxlength="24" value="<?= $titulo ?>" />
            <br /><br />
            <label for="autor">autor: </label><br>
            <input type="text" name="autor" size="24" maxlength="24" value="<?= $autor ?>" />
            <br /><br />
            <label for="tematica">tematica: </label><br>
            <input type="text" name="tematica" size="24" maxlength="24" value="<?= $tematica ?>" />
            <br /><br />
            <label for="fecha">fecha: </label><br>
            <input type="text" name="fecha" size="24" maxlength="24" value="<?= $fecha ?>" />
            <br /><br />
            <label for="n_paginas">n_paginas: </label><br>
            <input type="number" name="n_paginas" size="24" maxlength="24" value="<?= $n_paginas ?>" />
            <br /><br />
            <label for="posicion">posicion: </label><br>
            <input type="text" name="posicion" size="24" maxlength="24" value="<?= $posicion ?>" />
            <br /><br />
            <label for="ejemplar">ejemplar: </label><br>
            <input type="number" name="ejemplar" size="24" maxlength="24" value="<?= $ejemplar ?>" />
            <br /><br />
            <label for="prestado">prestado: </label><br>
            <input type="number" name="prestado" size="24" maxlength="24" value="<?= $prestado ?>" />
            <br /><br />
            <input type="submit" value="Añadir" />
        </form>
    </section>

        <section>
        <p style="color: red"><?= $mensaje ?></p>
        <form action="ejemplo01.php" method="post">
            <label for="posicion">posicion: </label><br>
            <input type="text" name="posicion" size="24" maxlength="24" value="<?= $posicion ?>" />
            <br /><br />
            <label for="planta">planta: </label><br>
            <input type="number" name="planta" size="24" maxlength="24" value="<?= $planta ?>" />
            <br /><br />
            <label for="seccion">seccion: </label><br>
            <input type="number" name="seccion" size="24" maxlength="24" value="<?= $autor ?>" />
            <br /><br />
            <label for="estanteria">estanteria: </label><br>
            <input type="number" name="estanteria" size="24" maxlength="24" value="<?= $estanteria ?>" />
            <br /><br />
            <label for="descripcion">descripcion: </label><br>
            <input type="text" name="descripcion" size="24" maxlength="24" value="<?= $descripcion ?>" />
            <br /><br />
          
            <input type="submit" value="Añadir" />
        </form>
    </section>
</body>

</html>