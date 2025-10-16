<?php
session_start();
require_once "../modelo/conexion.php";

if (!isset($_SESSION["id"]) || $_SESSION["id_cargo"] != 1) {
    $_SESSION["message"] = ["text" => "Acceso no autorizado.", "type" => "danger"];
    header("Location: ../vistas/usuarios.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nocontrol = $_POST["nocontrol"];
    $apellidos = $_POST["apellidos"];
    $nombres = $_POST["nombres"];
    $usuario = $_POST["usuario"];
    $contrasena = $_POST["contrasena"];
    $id_cargo = $_POST["id_cargo"];

    // Validar si el usuario o correo ya existen (pa evitar duplicados)
    $query_check = "SELECT * FROM usuarios WHERE (usuario = ? OR nocontrol = ?) AND nocontrol != ?";
    $stmt_check = mysqli_prepare($conexion, $query_check);
    mysqli_stmt_bind_param($stmt_check, "sss", $usuario, $nocontrol, $nocontrol);
    mysqli_stmt_execute($stmt_check);
    $resultado = mysqli_stmt_get_result($stmt_check);

    if (mysqli_num_rows($resultado) > 0) {
        $_SESSION["message"] = ["text" => "El usuario ya existe.", "type" => "danger"];
    } else {
        $query = "UPDATE usuarios SET apellidos=?, nombres=?, usuario=?, contrasena=?, id_cargo=? WHERE nocontrol=?";
        $stmt = mysqli_prepare($conexion, $query);
        mysqli_stmt_bind_param($stmt, "sssssi", $apellidos, $nombres, $usuario, $contrasena, $id_cargo, $nocontrol);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION["message"] = ["text" => "Usuario actualizado correctamente.", "type" => "success"];
        } else {
            $_SESSION["message"] = ["text" => "Error al actualizar el usuario.", "type" => "danger"];
        }

        mysqli_stmt_close($stmt);
    }

    mysqli_stmt_close($stmt_check);
    mysqli_close($conexion);

    header("Location: ../vistas/usuarios.php");
    exit();
}
?>
