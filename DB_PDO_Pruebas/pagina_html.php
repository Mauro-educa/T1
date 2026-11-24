
<?php
include_once("insertar_imagen.php");
$imagenes = devolverImagen();

foreach ($imagenes as $img) {
    echo "<img src='data:image/png;base64," . base64_encode($img) . "'><br>";
}
?>

<html>
<head>

</head>

<body>

<form>

<label for=""></label>

<img src="">
</form>
</body>
</html>