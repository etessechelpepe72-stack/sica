<?php
session_start();
require_once '../modelo/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file']) && isset($_POST['name']) && isset($_POST['tipo_certificado'])) {
    $userName = trim($_POST['name']);
    $file = $_FILES['file'];
    $tipoCertificado = trim($_POST['tipo_certificado']); // Nuevo campo

    // Validar que el nombre de usuario y el tipo de certificado no estén vacíos
    if (empty($userName) || empty($tipoCertificado)) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'El nombre del usuario y el tipo de certificado son obligatorios.'];
        header("Location: ../vistas/constancias.php");
        exit;
    }

    // Validar que el tipo de certificado sea uno de los permitidos
    $tiposPermitidos = [
        "Academico", "Competencia", "Matematicas","Tecnologia", "Idiomas", 
        "Cultural", "Deportivo", "Voluntariado", "Laboral", 
        "Investigacion", "Eventos"
    ];

    if (!in_array($tipoCertificado, $tiposPermitidos)) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'El tipo de certificado seleccionado no es válido.'];
        header("Location: ../vistas/constancias.php");
        exit;
    }

    // Validar tamaño máximo y tipo permitido
    $maxFileSize = 5 * 1024 * 1024; // 5 MB
    $allowedMimeTypes = ['application/pdf'];

    if ($file['size'] > $maxFileSize) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'El archivo excede el tamaño máximo permitido de 5MB.'];
        header("Location: ../vistas/constancias.php");
        exit;
    }
    if (!in_array($file['type'], $allowedMimeTypes)) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Solo se permiten archivos PDF.'];
        header("Location: ../vistas/constancias.php");
        exit;
    }

    // Validar extensión
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($fileExtension !== 'pdf') {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'La extensión del archivo no es válida.'];
        header("Location: ../vistas/constancias.php");
        exit;
    }

    // Crear carpeta si no existe
    $uploadDir = "../uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Generar nombre único y guardar archivo
    $safeFileName = uniqid() . "_" . preg_replace("/[^a-zA-Z0-9_\.-]/", "_", basename($file['name']));
    $filePath = $uploadDir . $safeFileName;

    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        // Modificación: Ahora la consulta incluye el campo tipo_certificado
        $stmt = $conexion->prepare("INSERT INTO certificados_usuarios (nombre_usuario, filename, filepath, type) VALUES (?, ?, ?, ?)");
        
        if (!$stmt) {
            $_SESSION['message'] = ['type' => 'error', 'text' => 'Error en la base de datos: ' . $conexion->error];
            header("Location: ../vistas/constancias.php");
            exit;
        }

        $stmt->bind_param("ssss", $userName, $safeFileName, $filePath, $tipoCertificado);

        if ($stmt->execute()) {
            $_SESSION['message'] = ['type' => 'success', 'text' => 'El archivo se subió correctamente.'];
        } else {
            $_SESSION['message'] = ['type' => 'error', 'text' => 'Error al guardar en la base de datos.'];
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Error al mover el archivo al directorio de destino.'];
    }

    header("Location: ../vistas/constancias.php");
    exit;
} else {
    $_SESSION['message'] = ['type' => 'error', 'text' => 'No se envió ningún archivo o faltan datos.'];
    header("Location: ../vistas/constancias.php");
    exit;
}
?>
