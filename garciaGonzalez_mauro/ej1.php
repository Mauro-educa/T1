<?php
function br()
{
    echo "<br>";
}
br();

function h1($cadena)
{

    return "<h1>" . $cadena . "</h1>";

}
h1(" <h1> esto es una cadena </h1>");

function p($cadena)
{

    return "<p>" . $cadena . "</p>";

}

function letraDni($cadena):string
{
    if (preg_match("/{a-z}i/", substr($cadena,-1))) {
        return substr($cadena,-1);
    }
    else {
        return "no se ha añadido letra".substr($cadena,-1);
    }
}

?>