<?php
if (isset($_SESSION["id"])) {
    if ($_SESSION["id_cargo"] == 1) { // Suponiendo que 1 es Administrador
        header("Location: certificados_admin.php");
    } else {
        header("Location: inicio.php"); // Página de alumnos
    }
    exit();
} else {
    header("Location: login.php");
    exit();
}

if(empty($_SESSION["id"])){
	header("Location: login.php");
}
?>

<?php
if(empty($_SESSION["id"])){
	header("Location: login.php");
}
?>

<?php


if(empty($_SESSION["id"])){
	header("Location: login.php");
}
if ($_SESSION["id_cargo"] == 1) { // Suponiendo que 1 es Administrador
    header("Location: certificados_admin.php");
} else {
    header("Location: inicio.php"); // Página de alumnos
}
exit();

?>