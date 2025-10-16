<?php 
session_start();

if (empty($_SESSION["id"])) {
    header("Location: vistas/login.php");
    exit();
}

require_once "../modelo/conexion.php";

// Verificar que se haya enviado el ID por GET
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Obtener la información del archivo desde la tabla "certificados"
    $consulta = mysqli_query($conexion, "SELECT * FROM certificados_admin WHERE id = '$id'");
    $archivo = mysqli_fetch_assoc($consulta);

    if ($archivo) {
        // Se obtiene la ruta del archivo (se asume que se almacenó con la ruta completa relativa, e.j.: "../uploads admin/archivo.pdf")
        $filepath = $archivo['filepath'];

        // Eliminar el archivo físicamente del servidor
        if (file_exists($filepath)) {
            unlink($filepath); // Elimina el archivo
        }

        // Eliminar el registro de la base de datos
        $eliminar = mysqli_query($conexion, "DELETE FROM certificados_admin WHERE id = '$id'");

        if ($eliminar) {
            $_SESSION['message'] = [
                'type' => 'success',
                'text' => 'El archivo ha sido eliminado correctamente.'
            ];
        } else {
            $_SESSION['message'] = [
                'type' => 'danger',
                'text' => 'Hubo un problema al eliminar el archivo de la base de datos.'
            ];
        }
    } else {
        $_SESSION['message'] = [
            'type' => 'danger',
            'text' => 'No se encontró el archivo en la base de datos.'
        ];
    }
} else {
    $_SESSION['message'] = [
        'type' => 'danger',
        'text' => 'ID de archivo no válido.'
    ];
}

header("Location: ../vistas/certificados_admin.php");
exit();
?>
