<?php
session_start();

if (empty($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

require_once "../modelo/conexion.php";

// Verificar que el ID se haya enviado
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Obtener el nombre del archivo y la ruta desde la base de datos
    $consulta = mysqli_query($conexion, "SELECT * FROM certificados_usuarios WHERE id = '$id'");
    $archivo = mysqli_fetch_assoc($consulta);

    if ($archivo) {
        // Obtener la ruta del archivo
        $filepath = $archivo['filepath'];

        // Eliminar el archivo físicamente del servidor
        if (file_exists($filepath)) {
            unlink($filepath); // Elimina el archivo
        }

        // Eliminar el registro de la base de datos
        $eliminar = mysqli_query($conexion, "DELETE FROM certificados_usuarios WHERE id = '$id'");

        if ($eliminar) {
            // Redirigir con un mensaje de éxito
            $_SESSION['message'] = [
                'type' => 'success',
                'text' => 'El archivo ha sido eliminado correctamente.'
            ];
        } else {
            // Redirigir con un mensaje de error
            $_SESSION['message'] = [
                'type' => 'danger',
                'text' => 'Hubo un problema al eliminar el archivo.'
            ];
        }
    }
} else {
    $_SESSION['message'] = [
        'type' => 'danger',
        'text' => 'ID de archivo no válido.'
    ];
}

header("Location: ../vistas/constancias.php"); // Redirige de vuelta a la página donde se listan los archivos
exit();
?>
