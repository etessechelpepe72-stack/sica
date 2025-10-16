<?php
session_start();
require_once "../modelo/conexion.php";

if (!isset($_SESSION["id"]) || $_SESSION["id_cargo"] != 1) {
    $_SESSION["message"] = ["text" => "Acceso no autorizado.", "type" => "danger"];
    header("Location: ../vistas/usuarios.php");
    exit();
}

if (isset($_GET["nocontrol"])) {
    $nocontrol = $_GET["nocontrol"];

    $query = "DELETE FROM usuarios WHERE nocontrol = ?";
    $stmt = mysqli_prepare($conexion, $query);
    mysqli_stmt_bind_param($stmt, "s", $nocontrol);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION["message"] = ["text" => "Usuario eliminado correctamente.", "type" => "success"];
    } else {
        $_SESSION["message"] = ["text" => "Error al eliminar el usuario.", "type" => "danger"];
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);

    header("Location: ../vistas/usuarios.php");
    exit();
} else {
    $_SESSION["message"] = ["text" => "Parámetro inválido.", "type" => "danger"];
    header("Location: ../vistas/usuarios.php");
    exit();
}
