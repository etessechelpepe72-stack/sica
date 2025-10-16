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
    <title>Sistema de Recomendación de Becas</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/estilo.css">
	<link rel="stylesheet" href="css/bootstrap.css">
    <style>
        /* Estilo básico para centrar los formularios y elementos */
        .container {
            margin-top: 80px; /* Aumento del margen superior para dar más espacio */
        }

        /* Estilización mejorada del título */
        .section-title {
    margin-bottom: 50px; /* Más espacio debajo del título */
    font-size: 36px;
    font-weight: bold;
    text-align: center;
    color: #000; /* Cambiado a negro */
    text-shadow: none; /* Eliminado el sombreado */
    font-family: 'Arial', sans-serif;
}


        /* Card estilos */
        .card {
            margin-bottom: 30px; /* Espacio más grande entre las cards */
        }

        .card-header {
            font-size: 20px;
            font-weight: bold;
            background-color: #272944; /* Un verde más vibrante */
            color: white;
        }

        .card-body {
            font-size: 16px;
        }

        /* Estilo de los botones */
        .btn-primary {
            width: 100%;
            font-size: 16px;
        }

        .list-group-item {
            font-size: 16px;
            padding: 15px;
            border: 1px solid #ddd;
            margin-bottom: 10px;
        }

        .list-group-item:hover {
            background-color: #f1f1f1;
        }

        .list-group-item h5 {
            font-size: 18px;
            font-weight: bold;
        }

        .list-group-item p {
            font-size: 14px;
        }

        /* Estilo adicional para mejorar la visualización de la navbar */
        .navbar {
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
            <a class="nav-item nav-link ml-3" href="constancias.php">Certificados</a>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle active ml-3" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Educación
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                    <a class="dropdown-item active" href="sistemabecas.php">Becas</a>
                    <a class="dropdown-item" href="sitioconstruccion.php">Cursos</a>
                    <a class="dropdown-item" href="sitioconstruccion.php">Concursos</a>
                </div>
            </li>
            <a class="nav-item nav-link ml-3" href="controlador/controlador_cerrar_sesion.php">Salir</a>
        </div>
        <div class="text-center">
            <a class="btn btn-outline-primary" target="_blank" href="https://www.instagram.com/sica_cmx/">Contáctanos</a>
        </div>
    </div>
</nav>
<div class="container">
        <!-- Título -->
        <h2 class="section-title">Módulo de Recomendación de Becas - Versión Beta</h2>

        <!-- Recomendaciones de Becas -->
        <div class="card">
            <div class="card-header">
                Becas Recomendadas
            </div>
            <div class="card-body">
                <p>¡Estas son las becas disponibles que hemos encontrado para ti!</p>

                <!-- Lista de becas recomendadas -->
                <div class="list-group"><a href="https://www.gob.mx/becasbenitojuarez/articulos/becas-elisa-acuna" target="_blank" class="list-group-item list-group-item-action">
                    <h5 class="mb-1">Becas Elisa Acuña</h5>
                    <p class="mb-1">Becas dirigidas a estudiantes de Instituciones Públicas de Educación Superior (IPES) de todo el país.</p></a>
                    <a href="https://www.fundacionbbva.mx/becas-bbva-para-chavos-que-inspiran/" target="_blank" class="list-group-item list-group-item-action">
                        <h5 class="mb-1">Becas BBVA "Chavos que Inspiran"</h5>
                        <p class="mb-1">"Chavos que Inspiran" acompaña a jóvenes talentosos de escasos recursos para que concluyan la universidad y mejoren su nivel socioeconómico.</p>
                    </a>
                    
                </div>
            </div>
        </div>
    </div>
	<script src="js/jquery-3.3.1.slim.min.js"></script>
	<script src="js/popper.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
    
</body>

</html>


