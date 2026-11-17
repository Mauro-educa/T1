<!doctype html>
<html lang="es">

<head>
	<meta charset="utf-8" />
	<title>Ejemplo 01</title>
	<style type="text/css">
		header {
			padding: 20px;
			font-size: 2em;
			font-weight: bold;
			background-color: red;
			color: white;
			margin-bottom: 15px;
		}
	</style>
</head>

<body>
	<header>
		Ejemplo 1
	</header>
	<section>
		<?php
		$ISBN = "";
		if (isset($_POST['ISBN'])) {
			$ISBN = strip_tags(trim($_POST['ISBN']));
		}
		$titulo = "";
		if (isset($_POST['titulo'])) {
			$titulo = strip_tags(trim($_POST['titulo']));
		}
		$autor = "";
		if (isset($_POST['autor'])) {
			$autor = strip_tags(trim($_POST['autor']));
		}
		$tematica = "";
		if (isset($_POST['tematica'])) {
			$tematica = strip_tags(trim($_POST['tematica']));
		}
		$fecha = "";
		if (isset($_POST['fecha'])) {
			$fecha = strip_tags(trim($_POST['fecha']));
		}
		if(validarFecha($fecha)){
			exit;
		}
		$n_paginas = "";
		if (isset($_POST['n_paginas'])) {
			$n_paginas = strip_tags(trim($_POST['n_paginas']));
		}
		$posicion = "";
		if (isset($_POST['posicion'])) {
			$posicion = strip_tags(trim($_POST['posicion']));
		}

		$ejemplar = "";
		if (isset($_POST['ejemplar'])) {
			$ejemplar = strip_tags(trim($_POST['ejemplar']));
		}
		$prestado = "";
		if (isset($_POST['prestado'])) {
			$prestado = strip_tags(trim($_POST['prestado']));
		}



		$posicion = "";
		if (isset($_POST['posicion'])) {
			$posicion = strip_tags(trim($_POST['posicion']));
		}
		$planta = "";
		if (isset($_POST['planta'])) {
			$planta = strip_tags(trim($_POST['planta']));
		}
		$seccion = "";
		if (isset($_POST['seccion'])) {
			$seccion = strip_tags(trim($_POST['seccion']));
		}
		$estanteria = "";
		if (isset($_POST['estanteria'])) {
			$estanteria = strip_tags(trim($_POST['estanteria']));
		}
		$descripcion = "";
		if (isset($_POST['descripcion'])) {
			$descripcion = strip_tags(trim($_POST['descripcion']));
		}
		$mensaje = "";
		if (isset($_POST['mensaje'])) {
			$mensaje = strip_tags(trim($_POST['mensaje']));
		}


		define("IPb", "127.0.0.1");
		define("USUARIOb", "biblioteca");
		define("CLAVEb", "biblioteca");
		define("BDb", "biblioteca");
		//Si pongo @ no muestra errores por pantalla
		$canal = @mysqli_connect(IPb, USUARIOb, CLAVEb, BDb);
		if (!$canal) {
			echo "Ha ocurrido el error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "<br />";
			exit;
		}
		mysqli_set_charset($canal, "utf8");
		echo "<p>Conexión establecida</p>";
		mysqli_close($canal);


		// $canal = @mysqli_connect(IPb, USUARIOb, CLAVEb, BDb);
		// $sql = "SELECT    ISBN,titulo ,autor ,tematica ,  fecha,  n_paginas,  posicion , ejemplar ,prestado FROM libros where  tematica='Humanidades'";
		// $consulta = mysqli_prepare($canal, $sql);
		
		// if (!$consulta) {
		// 	echo "Ha ocurrido el error: " . mysqli_errno($canal) . " " . mysqli_error($canal) . "<br />";
		// 	exit;
		// }
		// mysqli_stmt_execute($consulta);
		// mysqli_stmt_store_result($consulta);
		// echo "<br>Número de resultados: " . mysqli_stmt_num_rows($consulta);
		
		// mysqli_stmt_bind_result($consulta, $ISBN, $titulo, $autor, $tematica, $fecha, $n_paginas, $posicion, $ejemplar, $prestado);
		

		// //imprimir tabla===================================
		// echo "<table border=1>";
		// while (mysqli_stmt_fetch($consulta)) {
		
		// 	echo "<tr><td>$ISBN</td><td>$titulo</td><td>$autor</td></tr>";
		// }
		// echo "</table>";
		// mysqli_stmt_close($consulta);
		

		// ////-------------------------
		// $sql2 = "SELECT    titulo , n_paginas FROM libros where  n_paginas BETWEEN 200 AND 500";
		// $consulta = mysqli_prepare($canal, $sql2);
		
		// if (!$consulta) {
		// 	echo "Ha ocurrido el error: " . mysqli_errno($canal) . " " . mysqli_error($canal) . "<br />";
		// 	exit;
		// }
		// mysqli_stmt_execute($consulta);
		
		// mysqli_stmt_bind_result($consulta, $titulo, $n_paginas);
		
		// //imprimir tabla===================================
		// echo "<table border=1>";
		// while (mysqli_stmt_fetch($consulta)) {
		
		// 	echo "<tr><td>$titulo</td><td>$n_paginas</td></tr>";
		// }
		// echo "</table>";
		// mysqli_stmt_close($consulta);
		// ///__________________----------------------------------------
		

		////-------------------------
		

		// $sql2 = "SELECT    titulo , posicion FROM libros where  tematica='ciencias' ";
		// $consulta = mysqli_prepare($canal, $sql2);
		
		// if (!$consulta) {
		// 	echo "Ha ocurrido el error: " . mysqli_errno($canal) . " " . mysqli_error($canal) . "<br />";
		// 	exit;
		// }
		// mysqli_stmt_execute($consulta);
		
		// mysqli_stmt_bind_result($consulta, $titulo, $tematica);
		
		// //imprimir tabla===================================
		// echo "<table border=1>";
		// while (mysqli_stmt_fetch($consulta)) {
		// 	echo "<tr><td>$titulo</td><td>$tematica</td></tr>";
		// }
		// echo "</table>";
		// mysqli_stmt_close($consulta);
		
		// ///__________________----------------------------------------
		


		// ////-------------------------
		

		// $sql2 = "SELECT    titulo , autor FROM libros where  autor= 'Eva Muela' or autor= 'Pedro Crespo'";
		// $consulta = mysqli_prepare($canal, $sql2);
		
		// if (!$consulta) {
		// 	echo "Ha ocurrido el error: " . mysqli_errno($canal) . " " . mysqli_error($canal) . "<br />";
		// 	exit;
		// }
		// mysqli_stmt_execute($consulta);
		
		// mysqli_stmt_bind_result($consulta, $titulo, $autor);
		
		// //imprimir tabla===================================
		// echo "<table border=1>";
		// while (mysqli_stmt_fetch($consulta)) {
		
		// 	echo "<tr><td>$titulo</td><td>$autor</td></tr>";
		// }
		// echo "</table>";
		// mysqli_stmt_close($consulta);
		
		// ///__________________----------------------------------------
		


		////-------------------------INSERTAR LIBROS------------------
		
		$canal = @mysqli_connect(IPb, USUARIOb, CLAVEb, BDb);
		$sql2 = "INSERT INTO libros (ISBN, titulo, autor, tematica, fecha, n_paginas, posicion, ejemplar, prestado) VALUES
				(?,?,?,?,?,?,?,?,?)";
		$consulta = mysqli_prepare($canal, $sql2);
		mysqli_stmt_bind_param($consulta, "sssssssss", $ISBN, $titulo, $autor, $tematica, $fecha, $n_paginas, $posicion,$ejemplar, $prestado);

		if (!$consulta) {
			echo "Ha ocurrido el error: " . mysqli_errno($canal) . " " . mysqli_error($canal) . "<br />";
			exit;
		}
		mysqli_stmt_execute($consulta);

		// mysqli_stmt_bind_result($consulta);
		

		mysqli_stmt_close($consulta);

		///__________________----------------------------------------
		$canal = @mysqli_connect(IPb, USUARIOb, CLAVEb, BDb);

		$sql2 = "INSERT INTO ordenacion 
         (posicion, planta, seccion, estanteria, descripcion) 
         VALUES (?, ?, ?, ?, ?)";

		$consulta = mysqli_prepare($canal, $sql2);

		mysqli_stmt_bind_param($consulta, "siiis", $posicion, $planta, $seccion, $estanteria, $descripcion);
		if (!$consulta) {
			echo "Ha ocurrido el error: " . mysqli_errno($canal) . " " . mysqli_error($canal) . "<br />";
			exit;
		}
		mysqli_stmt_execute($consulta);

		// mysqli_stmt_bind_result($consulta);
		

		mysqli_stmt_close($consulta);
		?>
		<section>
</body>

</html>