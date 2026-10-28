<!DOCTYPE html>
<html lang="es">

<head>
    <title>
        titulo
    </title>
    <meta charset="UTF-8" />
</head>

<body>
    <?php
    ?>
    <form action="libreriaValidaciones.php" method="POST">
        <label for="nombre">Alfabético: </label>
        <input type="text" name="nombre" id="nombre" placeholder="Nombre">
        <?php if(!) ?>
     <br>

        <br>
        <label for="nombre2">Alfabético opcional: </label>
        <input type="text" name="nombre2" id="nombre2" placeholder="Nombre"><br>
        <br>
        <label for="apellido">Alfanumérico: </label>
        <input type="text" name="apellido" id="apellido" placeholder="Apellido"><br>
        <br>
        <label for="apellido2">Alfanumérico opcional: </label>
        <input type="text" name="apellido2" id="apellido2" placeholder="Apellido"><br>
        <br>
        <label for="fecha">Fecha:</label>
        <input type="date" name="fecha" id="fecha"><br>
        <br>
        <label for="fecha2">Fecha Opcional:</label>
        <input type="date" name="fecha2" id="fecha2"><br>
        <br>

        <label for="radio">Radio obligatorio</label><br>
        <input type="radio" id="opcion1" name="mygroup" value="opcion1">
        <label for="opcion1">Option 1</label>

        <input type="radio" id="opcion2" name="mygroup" value="opcion2">
        <label for="opcion2">Option 2</label>

        <input type="radio" id="opcion3" name="mygroup" value="opcion3">
        <label for="opcion3">Option 3</label>
        <br><br>
        <label for="opciones">Elige una opción:</label>
        <select name="combo_ejemplo" id="opciones">
            <option value="1" selected>Opción 1</option>
            <option value="2">Opción 2 </option>
            <option value="3">Opción 3</option>
        </select>
        <br>
        <br>
        <label for="opciones">Elige al menos 1 y máximo 3:</label><br>
        <form>
            <input type="checkbox" id="option1" name="mygroup" value="option1">
            <label for="option1">Option 1</label>

            <input type="checkbox" id="option2" name="mygroup" value="option2">
            <label for="option2">Option 2</label>

            <input type="checkbox" id="option3" name="mygroup" value="option3">
            <label for="option3">Option 3</label>

            <input type="checkbox" id="option1" name="mygroup" value="option1">
            <label for="option1">Option 1</label>

            <input type="checkbox" id="option2" name="mygroup" value="option2">
            <label for="option2">Option 2</label>

            <input type="checkbox" id="option3" name="mygroup" value="option3">
            <label for="option3">Option 3</label>
        </form>
        <br>
        <label for="telefono">telefono :</label>
        <input type="number" name="telefono" id="telefono" placeholder="600 000 000"><br>
        <br>
        <label for="email">Email:</label>
        <input type="text" name="email" id="telefono"><br>
        <br>
        <label for="contrasena">contraseña:</label>
        <input type="password" name="contrasena" id="contrasena"><br>
        <br>
        <label for="documento">Subir documento :</label>
        <input type="file" name="documento" id="documento"><br>

        <input type="submit" value="enviar">

    </form>
</body>

</html>