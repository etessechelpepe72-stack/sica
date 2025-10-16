<?php
session_start();
if (isset($_SESSION["id"])) {
    if ($_SESSION["id_cargo"] == 1) { //  1 es Administrador
        header("Location: vistas/inicioadmin.php");
    } else {
        header("Location: vistas/inicio.php"); // Página de alumnos
    }
    exit();
} else {
    header("Location: vistas/login.php");
    exit();
}
?>
