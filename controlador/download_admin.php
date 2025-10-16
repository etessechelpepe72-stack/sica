<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['id']) && !empty($_GET['id'])) {
    require_once '../modelo/conexion.php';
    
    $id = $_GET['id'];
    // Se modifica la consulta para usar la tabla "certificados"
    $sql = "SELECT filepath FROM certificados_admin WHERE id = ?";
    
    if ($stmt = mysqli_prepare($conexion, $sql)) {
        // Vincula parámetros
        mysqli_stmt_bind_param($stmt, "i", $id);

        // Ejecuta la consulta
        mysqli_stmt_execute($stmt);

        // Vincula el resultado a una variable
        mysqli_stmt_bind_result($stmt, $filepath);

        // Obtén los resultados
        if (mysqli_stmt_fetch($stmt)) {
            // Se utiliza la carpeta "uploads admin"
            $filePath = $_SERVER['DOCUMENT_ROOT'] . '/uploads admin/' . $filepath;
            if (file_exists($filePath)) {
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
                header('Content-Length: ' . filesize($filePath));
                header('Pragma: public');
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
