<!DOCTYPE html> <!--tipo de documento a desplegar-->
<html lang="es">
	<head>
	<meta charset="UTF-8">
	<meta name="description" content="La mejor pagina para ver deportes">
	<meta name="author" content="Rodriges lopez Omar">
	<meta name="keyword" content="SportZne, Cetis58, ligas, jugadores">
	<link rel="icon" href="favicon"/>
	<link rel="stylesheet" type="text/css" href="Estilos/menuEstilo.css" />
	</head>
	<body>
	<h1> La Sport Zone </h1>
	<h2>Hola Bienvenido</h2>
	<h2>soy el men&uacute;</h2>
	
	<!--lista no ordenada-->
	<ul>
		<li><a href="./">Inicio</a></li>
		<li>PRACTICAS
			<ul>
				<li><a target="_blank" href="ejemploOmar.php"> Pr&aacute;ctica 1 </a></li>
				<li><a target="_blank" href="practica2.php">Pr&aacute;ctica 2</a></li>
				<li><a target="_blank" href="practica3.php">Pr&aacute;ctica 3</a></li>
			</ul>
		</li>
		
		<li>Entradas
			<ul>
				<li><a href="./?accion=verlistaEntrada"> Lista de Entradas</a></li>				
				<li><a href="./?accion=formRegistrarEntrada"> formulario para Registrar Entradas</a></li>
			</ul>
		</li>
		
		<li>Cambios
			<ul>
				<li><a href="./?accion2=verlistaSustitucion"> Tabla de Cambios</a></li>
				<li><a href="./?accion2=formRegistrarSustitucion"> formulario para Registrar Un Cambio</a></li>
			</ul>
		</li>

		<li>Sanciones
			<ul>
				<li><a href="./?accion3=verlistaSanciones"> Lista de Jugadores Sancionados</a></li>
				<li><a href="./?accion3=formRegistrarSancion"> formulario para Registrar una Sancion</a></li>
			</ul>
		</li>
		
		<li>Deportes
			<ul>
				<li><a href="./?accion4=verlistaDeporte"> Lista Deportes</a></li>
				<li><a href="./?accion4=formRegistrarDeporte"> formulario para Registrar un Deporte</a></li>
			</ul>
		</li>

		<li><a href="./?accion6=vergraficas">Gr&aacute;ficas</a></li>
		
		<li>Nuestra historia</li>
	</ul>

	<!-- =========================================================
	     BARRA DE BÚSQUEDA CON SELECTOR DE TABLA Y CRITERIO (ID / NOMBRE)
	     ========================================================= -->
	<?php
		$tablaSel    = isset($_GET['tabla']) ? $_GET['tabla'] : 'entrada';
		$criterioSel = isset($_GET['criterio']) ? $_GET['criterio'] : 'nombre';
	?>
	<form method="GET" action="./" class="menu-buscador-form">
		<input type="hidden" name="accion_buscar" value="1">
		
		<select name="tabla" class="menu-buscador-select">
			<option value="entrada"       <?php if ($tablaSel === 'entrada')       echo 'selected'; ?>>Entradas</option>
			<option value="sustituciones" <?php if ($tablaSel === 'sustituciones') echo 'selected'; ?>>Cambios (Sustituciones)</option>
			<option value="sanciones"     <?php if ($tablaSel === 'sanciones')     echo 'selected'; ?>>Sanciones</option>
			<option value="deportes"      <?php if ($tablaSel === 'deportes')      echo 'selected'; ?>>Deportes</option>
		</select>

		<select name="criterio" class="menu-buscador-select">
			<option value="nombre" <?php if ($criterioSel === 'nombre') echo 'selected'; ?>>Por Nombre</option>
			<option value="id"     <?php if ($criterioSel === 'id')     echo 'selected'; ?>>Por ID</option>
		</select>

		<input type="text"
		       name="q"
		       class="menu-buscador-input"
		       placeholder="Escribe el ID o Nombre..."
		       value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
		       required>
		<button type="submit" class="menu-buscador-btn">Buscar</button>
	</form>