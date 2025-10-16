<?php
session_start();

include '../modelo/conexion.php';
if (empty($_SESSION["id"])) {
	header("Location: login.php");
	exit();
}

// Verificar si el usuario tiene el rol adecuado
if ($_SESSION["id_cargo"] != 2) { // 2 = Alumnno
	header("Location: inicioadmin.php"); // Redirigir a otra página
	exit();
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title>SICA</title>
	<link rel="stylesheet" href="../css/estilo.css">
	<link rel="stylesheet" href="../css/bootstrap.css">
</head>

<body>
	<div class="bd-example mb-0" style="height: 80vh">
		<div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel">
			<ol class="carousel-indicators">
				<li data-target="#carouselExampleCaptions" data-slide-to="0" class="active"></li>
				<li data-target="#carouselExampleCaptions" data-slide-to="1"></li>
				<li data-target="#carouselExampleCaptions" data-slide-to="2"></li>
			</ol>
			<div class="carousel-inner">
				<div class="carousel-item active" style="height: 80vh">
					<img src="../img/1.jpg" class="d-block w-100" alt="...">
					<div class="carousel-caption d-none d-md-block">
						<h5 class="display-4 mb-4 font-weight-bold">
							Práctico, con toda tu información académica en un solo lugar.</h5>
						<p>Práctico, Seguro, Fácil.</p>
					</div>
				</div>
				<div class="carousel-item" style="height: 80vh">
					<img src="../img/1.jpg" class="d-block w-100" alt="...">
					<div class="carousel-caption d-none d-md-block">
						<h5 class="display-4 mb-4 font-weight-bold">Seguro, gracias a tecnologías avanzadas de
							protección de datos.</h5>
						<p>Práctico, Seguro, Fácil.</p>
					</div>
				</div>
				<div class="carousel-item" style="height: 80vh">
					<img src="../img/1.jpg" class="d-block w-100" alt="...">
					<div class="carousel-caption d-none d-md-block">
						<h5 class="display-4 mb-4 font-weight-bold">Fácil, por su interfaz intuitiva que simplifica tu
							experiencia.</h5>
						<p>Práctico, Seguro, Fácil.</p>
					</div>
				</div>
			</div>
			<a class="carousel-control-prev" href="#carouselExampleCaptions" role="button" data-slide="prev">
				<span class="carousel-control-prev-icon" aria-hidden="true"></span>
				<span class="sr-only">Previous</span>
			</a>
			<a class="carousel-control-next" href="#carouselExampleCaptions" role="button" data-slide="next">
				<span class="carousel-control-next-icon" aria-hidden="true"></span>
				<span class="sr-only">Next</span>
			</a>
		</div>
	</div>

	<nav class="navbar navbar-dark bg-dark navbar-expand-md fixed-top">
		<div class="text-white bg-primary p-2">
			<?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?>
		</div>
		<div class="collapse navbar-collapse" id="navbarTogglerDemo01">
			<div class="navbar-nav mr-auto">
				<a class="nav-item nav-link text-justify active ml-3 hover-primary" href="inicio.php">Inicio</a>
				<a class="nav-item nav-link ml-3" href="constancias.php">Certificaciones</a>
				<a class="nav-item nav-link text-justify ml-3 hover-primary" href="recomendaciones.php">
        <i class="fas fa-lightbulb"></i> Recursos y Oportunidades
				<a class="nav-item nav-link ml-3" href="asistenteai.php">Asistente IA</a>
				<a class="nav-item nav-link ml-3" href="../controlador/controlador_cerrar_sesion.php">Salir</a>
			</div>
			<a class="navbar-brand ml-3" href="inicio.php">
				<img src="../img/logo.png" alt="SICA" style="height: 40px;">
			</a>

		</div>
	</nav>
	<div class="">
		<div class="jumbotron bg-dark text-light rounded-0">
			<h1 class="display-4">Sistema de información de currículum académico</h1>
			<p class="lead">¡Bienvenidos! Gracias por usar nuestra plataforma.</p>
			<hr class="my-4 bg-light">
			<div class="d-flex justify-content-between align-items-center flex-wrap">
				<p>"Cada desafío es una oportunidad para crecer, y cada esfuerzo te acerca a tus sueños."</p>

			</div>
		</div>
	</div>
	<script src="../js/jquery-3.3.1.slim.min.js"></script>
	<script src="../js/popper.min.js"></script>
	<script src="../js/bootstrap.min.js"></script>
</body>

</html>