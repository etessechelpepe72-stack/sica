<?php
session_start();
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sitio en Construcción</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/estilo.css">
    <link rel="stylesheet" href="../css/bootstrap.css">
    <style>
        /* Estilos exclusivos para la sección de construcción */
        .construction-container {
            text-align: center;
            margin-top: 100px;
            padding: 20px;
            background: linear-gradient(135deg, #f7f7f7, #e0e0e0);
            color: #333;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .construction-container h1 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 20px;
        }

        .construction-container p {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
<nav class="navbar navbar-dark bg-dark navbar-expand-md fixed-top">
		<div class="text-white bg-primary p-2">
			<?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?>
		</div>
		<div class="collapse navbar-collapse" id="navbarTogglerDemo01">
			<div class="navbar-nav mr-auto">
				<a class="nav-item nav-link text-justify ml-3 hover-primary" href="inicio.php">Inicio</a>
				<a class="nav-item nav-link ml-3" href="constancias.php">Certificaciones</a>
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle active  ml-3" href="#" id="navbarDropdownMenuLink" role="button"
						data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						Educación
					</a>
					<div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
						<a class="dropdown-item " href="sitioconstruccion.php">Becas</a>
						<a class="dropdown-item" href="sitioconstruccion.php">Cursos</a>
						<a class="dropdown-item" href="sitioconstruccion.php">Concursos</a>
					</div>
				</li>
                <a class="nav-item nav-link ml-3" href="asistenteai.php">Asistente IA</a>
				<a class="nav-item nav-link ml-3" href="../controlador/controlador_cerrar_sesion.php">Salir</a>
			</div>
			<a class="navbar-brand ml-3" href="inicio.php">
				<img src="../img/logo.png" alt="SICA" style="height: 40px;">
			</a>

		</div>
	</nav>
    <div class="construction-container">
        <h1>🚧 Sitio en Construcción 🚧</h1>
        <p>Estamos trabajando para brindarte los mejores recursos. ¡Vuelve pronto!</p>
        <img src="../img/13.png" alt="Sitio en construcción" width="300">
    </div>
    <script src="../js/jquery-3.3.1.slim.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
</body>

</html>
