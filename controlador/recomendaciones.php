<?php
session_start();
if (empty($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["id_cargo"] != 2) {
    header("Location: inicioadmin.php");
    exit();
}

require_once "../modelo/conexion.php";
require_once "../controlador/algoritmo_recomendaciones.php";

$sistema = new SistemaRecomendaciones($conexion);
$numero_control = $_SESSION["nocontrol"];
$nombre_completo = $_SESSION["nombre"] . " " . $_SESSION["apellido"];

// Obtener filtro si existe
$tipo_filtro = isset($_GET['tipo']) ? $_GET['tipo'] : null;
$vista_actual = isset($_GET['vista']) ? $_GET['vista'] : 'recomendaciones';

// Obtener recomendaciones o favoritos según la vista
if ($vista_actual == 'favoritos') {
    $favoritos = $sistema->obtenerFavoritos($numero_control);
} else {
    $datos = $sistema->obtenerRecomendaciones($numero_control, $nombre_completo, 20, $tipo_filtro);
}