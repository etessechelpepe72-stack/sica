<?php
session_start();
require_once "../modelo/conexion.php";

if (empty($_SESSION["id"]) || $_SESSION["id_cargo"] != 1) {
    exit("No autorizado");
}

$nocontrol = $_POST["nocontrol"] ?? "";
$adminPass = $_POST["adminPass"] ?? "";

// Verificar contraseña del admin
$adminId = $_SESSION["id"];
$queryAdmin = mysqli_query($conexion, "SELECT contrasena FROM usuarios WHERE nocontrol='$adminId' AND id_cargo=1 LIMIT 1");
$adminData = mysqli_fetch_assoc($queryAdmin);

if (!$adminData || $adminPass !== $adminData["contrasena"]) {
    exit("Contraseña incorrecta");
}

// Si es correcta, mostrar la contraseña del usuario
$queryUser = mysqli_query($conexion, "SELECT contrasena FROM usuarios WHERE nocontrol='$nocontrol' LIMIT 1");
$userData = mysqli_fetch_assoc($queryUser);

if ($userData) {
    echo $userData["contrasena"];
} else {
    echo "Usuario no encontrado";
}
?>
