<?php



if (isset($_COOKIE['galleta'])) {
	$galleta = $_COOKIE['galleta'];
	$galleta = intval($galleta);+
	$galleta++;
	setcookie("galleta", $galleta, time() + 60);
	
} else {
	$valor = 1;
	setcookie("galleta", $valor,time() + 60 );
}
?>



<!doctype html>
<html lang="es">

<head>
	<meta charset="utf-8" />
	<title>Panadería</title>
	<style type="text/css">
		body {
			font-family: verdana;
		}

		header {
			padding: 20px;
			font-size: 2em;
			font-weight: bold;
			background-color: red;
			color: white;
			margin-bottom: 15px;
		}

		article {
			width: 40%;
			margin: 0 auto;
		}

		table {
			border-collapse: collapse;
		}

		tr:nth-child(even) {
			background-color: #cacaca;
		}

		th {
			background-color: green;
			color: white;
		}

		th,
		td {
			padding: 10px;
		}

		.arriba {
			border-top: 1px solid black;
		}

		.enlaceboton {
			text-decoration: none;
			color: white;
			border: 1px solid black;
			padding: 5px;
			background-color: black;
		}

		.enlace {
			border: 3px solid black;
			margin-right: 5px;
		}

		#footer {
			position: fixed;
			left: 0px;
			bottom: 0px;
			height: 30px;
			width: 100%;
			background: #999;
			font-size: .8em;
			font-weight: bold;
			color: white;
		}

		.nada {
			font-size: .5em;
		}
	</style>
</head>

<body>
	<header>
		Panadería
	</header>
	<section>
		<p>
			<?php
				echo $_COOKIE["galleta"];
			?>
		</p>
		<article>

			<p>&nbsp;</p>
		</article>

		<section>
			<footer id="footer">
				Esta web utiliza cookies propias con fin didáctico, sin otro uso. Si continúa navegando se entiende que
				se aceptan. <a class="enlaceboton nada" href="politica.html" target="_blank">Política de cookies</a>
			</footer>
</body>

</html>