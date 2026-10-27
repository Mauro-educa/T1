<?php


$tablaEquipos = [
    "Zamora" => [
        "Zamora" => ["resultado" => ["", ""], "rojas" => "", "amarillas" => "", "penaltis" => "", "puntos" => 0],
        "Salamanca" => ["resultado" => [3, 2], "rojas" => 1, "amarillas" => 0, "penaltis" => 0, "puntos" => 0],
        "Avila" => ["resultado" => [4, 1], "rojas" => 0, "amarillas" => 0, "penaltis" => 0, "puntos" => 0],
        "Valladolid" => ["resultado" => [1, 2], "rojas" => 1, "amarillas" => 1, "penaltis" => 1, "puntos" => 0]
    ],
    "Salamanca" => [
        "Zamora" => ["resultado" => [3, 2], "rojas" => 1, "amarillas" => 0, "penaltis" => 0, "puntos" => 0],
        "Salamanca" => ["resultado" => ["", ""], "rojas" => "", "amarillas" => "", "penaltis" => "", "puntos" => 0],
        "Avila" => ["resultado" => [4, 1], "rojas" => 0, "amarillas" => 0, "penaltis" => 0, "puntos" => 0],
        "Valladolid" => ["resultado" => [1, 3], "rojas" => 1, "amarillas" => 2, "penaltis" => 1, "puntos" => 0]
    ],
    "Avila" => [
        "Zamora" => ["resultado" => [3, 2], "rojas" => 1, "amarillas" => 0, "penaltis" => 2, "puntos" => 0],
        "Salamanca" => ["resultado" => [1, 3], "rojas" => 1, "amarillas" => 3, "penaltis" => 0, "puntos" => 0],
        "Avila" => ["resultado" => ["", ""], "rojas" => "", "amarillas" => "", "penaltis" => "", "puntos" => 0],
        "Valladolid" => ["resultado" => [1, 3], "rojas" => 1, "amarillas" => 0, "penaltis" => 1, "puntos" => 0]
    ],
    "Valladolid" => [
        "Zamora" => ["resultado" => [3, 2], "rojas" => 1, "amarillas" => 0, "penaltis" => 0, "puntos" => 0],
        "Salamanca" => ["resultado" => [3, 1], "rojas" => 0, "amarillas" => 0, "penaltis" => 0, "puntos" => 0],
        "Avila" => ["resultado" => [1, 2], "rojas" => 1, "amarillas" => 1, "penaltis" => 2, "puntos" => 0],
        "Valladolid" => ["resultado" => ["", ""], "rojas" => "", "amarillas" => "", "penaltis" => "", "puntos" => 0],
    ]
];

echo "<table border='1'>";
echo "<th>Equipos</th>";
foreach ($tablaEquipos as $nombre => $visitante) {
    echo "<th>" . $nombre . "</th>";
}

foreach ($tablaEquipos as $nombre => $visitante) {
    echo "<tr>";
    echo "<th>" . $nombre . "</th>";

    foreach ($visitante as $nombre => $valor) {
        echo "<td> ";
        echo "<table>";
        echo "<tr> ";

        echo "<td bgcolor='green'>" . $visitante[$nombre]["resultado"][0] . "-" . $visitante[$nombre]["resultado"][1] . "</td>";
        echo "</tr>";

        echo "<tr>";
        echo "<td bgcolor='red'>" . $visitante[$nombre]["rojas"] . "</td>";
        echo "<td bgcolor='yellow'>" . $visitante[$nombre]["amarillas"] . "</td>";
        echo "<td bgcolor='orange'>" . $visitante[$nombre]["penaltis"] . "</td>";
        echo "</tr>";

        echo "</table>";
        echo "</td> ";

    }
    echo "<tr>";

}

echo "</table>";
///////////////////////////////////////////////////////////////////////


$puntosEquipos = [];
$golesAFavor = [];
$golesEnContra = [];


foreach ($tablaEquipos as $nombreLoc => $visitante) {
    $puntosEquipos[$nombreLoc] = 0;
    $golesAFavor[$nombreLoc] = 0;
    $golesEnContra[$nombreLoc] = 0;
}
foreach ($tablaEquipos as $nombreLoc => $visitante) {


    foreach ($visitante as $nombreVis => $valor) {

        if ($nombreLoc != $nombreVis) {

            $golesLoc = $valor["resultado"][0];
            $golesVis = $valor["resultado"][1];

            if ($golesLoc > $golesVis) {
                $puntosEquipos[$nombreLoc] += 3;
            } elseif ($golesLoc < $golesVis) {
                $puntosEquipos[$nombreVis] += 3;
            } else {
                $puntosEquipos[$nombreLoc] += 1;
                $puntosEquipos[$nombreVis] += 1;
            }
            $golesAFavor[$nombreLoc] += $golesLoc;
            $golesAFavor[$nombreVis] += $golesVis;

            $golesEnContra[$nombreLoc] += $golesVis;
            $golesEnContra[$nombreVis] += $golesLoc;

        }
    }
}

echo "<table border='1'>";
echo "<th>Equipo</th><th>Puntos</th><th>favor</th><th>contra</th>";

foreach ($puntosEquipos as $nombre => $valor) {
    echo "<tr>";
    echo "<td>" . $nombre . "</td>";
    echo "<td>" . $puntosEquipos[$nombre] . "</td>";
    echo "<td>" . $golesAFavor[$nombre] . "</td>";
    echo "<td>" . $golesEnContra[$nombre] . "</td>";
    echo "</tr>";
}

echo "</table>";



?>