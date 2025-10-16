<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['id']) && !empty($_GET['id'])) {
    require_once '../modelo/conexion.php';
    
    $id = $_GET['id'];
    $sql = "SELECT filepath FROM certificados_admin WHERE id = ?";
    if ($stmt = mysqli_prepare($conexion, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $filepath);

        if (mysqli_stmt_fetch($stmt)) {
            $filePath = $_SERVER['DOCUMENT_ROOT'] . '/uploads/' . $filepath;
            if (file_exists($filePath)) {
                // Lo cambiamos para mostrar inline
                header('Content-Type: application/pdf');
                header('Content-Disposition: inline; filename="' . basename($filePath) . '"');
                header('Content-Length: ' . filesize($filePath));
                ob_clean();
                flush();
                readfile($filePath);
                exit;
            } else {
                echo "El archivo no existe.";
            }
        } else {
            echo "No se encontró el archivo en la base de datos.";
        }
    } else {
        echo "Error al preparar la consulta.";
    }
} else {
    echo "No se proporcionó un ID válido.";
}
?>
