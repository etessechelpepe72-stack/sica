<?php
session_start();
header('Content-Type: application/json');

if (empty($_SESSION["id"]) || $_SESSION["id_cargo"] != 2) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

require_once "../modelo/conexion.php";
require_once "algoritmo_recomendaciones.php";

$sistema = new SistemaRecomendaciones($conexion);
$numero_control = $_SESSION["nocontrol"];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion'] ?? '';
    $oportunidad_id = intval($_POST['oportunidad_id'] ?? 0);
    
    if ($oportunidad_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID inválido']);
        exit();
    }
    
    $resultado = false;
    
    if ($accion == 'agregar') {
        $resultado = $sistema->agregarFavorito($numero_control, $oportunidad_id);
        $mensaje = 'Agregado a favoritos';
    } elseif ($accion == 'eliminar') {
        $resultado = $sistema->eliminarFavorito($numero_control, $oportunidad_id);
        $mensaje = 'Eliminado de favoritos';
    } else {
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
        exit();
    }
    
    echo json_encode([
        'success' => $resultado,
        'message' => $resultado ? $mensaje : 'Error al procesar solicitud'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}
?>