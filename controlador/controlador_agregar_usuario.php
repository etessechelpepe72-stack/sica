<?php
require_once "../modelo/conexion.php";
session_start();

// Recibir datos del formulario
$nocontrol = $_POST['numero_control'];
$apellidos = $_POST['apellidos'];
$nombres = $_POST['nombres'];
$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];
$rol = 2; // Rol predeterminado para usuarios

// Verificar si el número de control ya existe
$verificar_control = $conexion->prepare("SELECT nocontrol FROM usuarios WHERE nocontrol = ?");
$verificar_control->bind_param("i", $nocontrol);
$verificar_control->execute();
$verificar_control->store_result();

if ($verificar_control->num_rows > 0) {
    $_SESSION['message'] = [
        'type' => 'danger',
        'text' => 'El número de control ya está registrado.'
    ];
    header("Location: ../vistas/usuarios.php");
    exit;
}

$verificar_control->close();

// Verificar si el nombre de usuario ya existe
$verificar_usuario = $conexion->prepare("SELECT usuarios FROM usuarios WHERE usuarios = ?");
$verificar_usuario->bind_param("s", $usuario);
$verificar_usuario->execute();
$verificar_usuario->store_result();

if ($verificar_usuario->num_rows > 0) {
    $_SESSION['message'] = [
        'type' => 'danger',
        'text' => 'El nombre de usuario ya está en uso.'
    ];
    header("Location: ../vistas/usuarios.php");
    exit;
}

$verificar_usuario->close();

// Insertar el usuario en la base de datos
$insertar = $conexion->prepare("INSERT INTO usuarios (nocontrol, apellidos, nombres, usuarios, contrasena, id_cargo) VALUES (?, ?, ?, ?, ?, ?)");
$insertar->bind_param("issssi", $nocontrol, $apellidos, $nombres, $usuario, $contrasena, $rol);

if ($insertar->execute()) {
    $_SESSION['message'] = [
        'type' => 'success',
        'text' => 'Usuario registrado exitosamente.'
    ];
} else {
    $_SESSION['message'] = [
        'type' => 'danger',
        'text' => 'Hubo un error al registrar el usuario.'
    ];
}

$insertar->close();
$conexion->close();

header("Location: ../vistas/usuarios.php");
exit;
?>