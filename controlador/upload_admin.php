<?php
session_start();
require_once '../modelo/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && 
    isset($_FILES['archivo']) && 
    isset($_POST['numero_control']) && 
    isset($_POST['nombre_certificado'])) {

    $numeroControl = trim($_POST['numero_control']);
    $nombreCertificado = trim($_POST['nombre_certificado']);
    $file = $_FILES['archivo'];

    // Validar que el número de control y el nombre del certificado no estén vacíos
    if (empty($numeroControl) || empty($nombreCertificado)) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'El número de control y el nombre del certificado son obligatorios.'];
        header("Location: ../vistas/certificados_admin.php");
        exit;
    }

    // Validar tamaño máximo y tipo permitido
    $maxFileSize = 5 * 1024 * 1024; // 5 MB
    $allowedMimeTypes = ['application/pdf'];

    if ($file['size'] > $maxFileSize) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'El archivo excede el tamaño máximo permitido de 5MB.'];
        header("Location: ../vistas/certificados_admin.php");
        exit;
    }
    if (!in_array($file['type'], $allowedMimeTypes)) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Solo se permiten archivos PDF.'];
        header("Location: ../vistas/certificados_admin.php");
        exit;
    }

    // Validar extensión
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($fileExtension !== 'pdf') {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'La extensión del archivo no es válida.'];
        header("Location: ../vistas/certificados_admin.php");
        exit;
    }

    // Crear la carpeta "uploads admin" si no existe
    $uploadDir = "../uploads admin/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Generar un nombre único y seguro para el archivo
    $safeFileName = uniqid() . "_" . preg_replace("/[^a-zA-Z0-9_\.-]/", "_", basename($file['name']));
    $filePath = $uploadDir . $safeFileName;

    // Mover el archivo a la carpeta destino
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        // Insertar la información en la base de datos (tabla "certificados")
        $stmt = $conexion->prepare("INSERT INTO certificados_admin (numero_control, nombre_certificado, filename, filepath) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            $_SESSION['message'] = ['type' => 'error', 'text' => 'Error en la base de datos: ' . $conexion->error];
            header("Location: ../vistas/certificados_admin.php");
            exit;
        }

        $stmt->bind_param("ssss", $numeroControl, $nombreCertificado, $safeFileName, $filePath);

        if ($stmt->execute()) {
            $_SESSION['message'] = ['type' => 'success', 'text' => 'El archivo se subió correctamente.'];
        } else {
            $_SESSION['message'] = ['type' => 'error', 'text' => 'Error al guardar en la base de datos.'];
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Error al mover el archivo al directorio de destino.'];
    }

    header("Location: ../vistas/certificados_admin.php");
    exit;
} else {
    $_SESSION['message'] = ['type' => 'error', 'text' => 'No se envió ningún archivo o faltan datos.'];
    header("Location: ../vistas/certificados_admin.php");
    exit;
}
?>
