<?php
session_start();

if (empty($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

// Verificar si el usuario tiene el rol adecuado
if ($_SESSION["id_cargo"] != 1) { // 1 = Administrador
    header("Location: inicio.php"); // Redirigir a otra página
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Inicio - Administrador SICA</title>
	<link rel="stylesheet" href="../css/estilo.css">
	<link rel="stylesheet" href="../css/bootstrap.css">
	<link rel="icon" type="image/png" sizes="32x32" href="../img/favicon-32x32.png">
</head>
<body>
	<nav class="navbar navbar-dark bg-dark navbar-expand-md fixed-top">
		<div class="text-white bg-primary p-2">
			<?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?>
		</div>
		<div class="collapse navbar-collapse" id="navbarTogglerDemo01">
			<div class="navbar-nav mr-auto">
				<a class="nav-item nav-link text-justify  active ml-3 hover-primary" href="inicioadmin.php">Inicio</a>
				<a class="nav-item nav-link  ml-3" href="certificados_admin.php">Alumnos</a>
				<a class="nav-item nav-link ml-3" href="usuarios.php">Usuarios</a>
				<a class="nav-item nav-link ml-3" href="../controlador/controlador_cerrar_sesion.php">Salir</a>
			</div>
			<a class="navbar-brand ml-3" href="inicio.php">
				<img src="../img/logo.png" alt="SICA" style="height: 40px;">
			</a>
		</div>
	</nav>

	<div class="container mt-5 pt-5">
		<h2 class="text-center my-4">Bienvenido, <?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?></h2>
		<p class="text-center">Panel de administración de SICA.</p>

		<div class="row">
			<div class="col-md-4">
				<div class="card shadow-sm">
					<div class="card-body">
						<h5 class="card-title">Usuarios Registrados</h5>
						<p class="card-text">XX usuarios registrados en la plataforma.</p>
						<a href="usuarios.php" class="btn btn-primary btn-block">Gestionar Usuarios</a>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="card shadow-sm">
					<div class="card-body">
						<h5 class="card-title">Gestión de Certificados</h5>
						<p class="card-text">Sube y administra certificados de los alumnos.</p>
						<a href="certificados_admin.php" class="btn btn-success btn-block">Gestionar Certificados</a>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="card shadow-sm">
					<div class="card-body">
						<h5 class="card-title">Solicitudes Pendientes</h5>
						<p class="card-text">XX certificados requieren revisión.</p>
						<a href="#" class="btn btn-warning btn-block">Revisar Solicitudes</a>
					</div>
				</div>
			</div>
		</div>

		<div class="text-center mt-4">
			<a href="usuarios.php" class="btn btn-outline-primary">Administrar Usuarios</a>
			<a href="certificados_admin.php" class="btn btn-outline-success">Gestionar Certificados</a>
		</div>
	</div>

	<script src="../js/jquery-3.3.1.slim.min.js"></script>
	<script src="../js/popper.min.js"></script>
	<script src="../js/bootstrap.min.js"></script>
</body>
</html>
