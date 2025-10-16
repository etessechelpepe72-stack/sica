<?php

session_start();

if (!empty($_POST["btningresar"])) {
    if (!empty($_POST["usuario"]) && !empty($_POST["password"])) {
        $usuario = $_POST["usuario"];
        $password = $_POST["password"];
    

        // Aquí va la conexión a la base de datos
        $sql = $conexion->query("SELECT * FROM usuarios WHERE usuarios = '$usuario' AND contrasena = '$password'");

        if ($datos = $sql->fetch_object()) {
            // Almacenar los datos en las variables de sesión
            $_SESSION["id"] = $datos->nocontrol;
            $_SESSION["nombre"] = $datos->nombres;
            $_SESSION["nocontrol"] = $datos->nocontrol;
            $_SESSION["apellido"] = $datos->apellidos;
            $_SESSION["id_cargo"] = $datos->id_cargo;  // Aquí se obtiene el cargo del usuario
            var_dump($_SESSION); // Verifica los valores de la sesión

            // Verificar si el perfil académico está completo
            $verificarPerfil = $conexion->query("SELECT completado FROM perfil_academico WHERE nocontrol = '{$datos->nocontrol}'");
            if ($verificarPerfil->num_rows > 0) {
                $perfil = $verificarPerfil->fetch_assoc();
                if ($perfil['completado'] == 0 && $_SESSION["id_cargo"] == 2) {
                    header("Location: ../vistas/perfil_academico.php");
                    exit();
                }
            } else if ($_SESSION["id_cargo"] == 2) {
                header("Location: ../vistas/perfil_academico.php");
                exit();
            }
            session_write_close();

            // Redirigir dependiendo del cargo
            if ($_SESSION["id_cargo"] == '1') {
                header("Location: ../vistas/inicioadmin.php");  // Redirigir a la página de administrador
            } else {
                header("Location: ../vistas/inicio.php");  // Redirigir a la página de usuario
            }
        } else {
            echo "<div class='alert alert-danger'>Acceso denegado, verifica los datos</div>";
        }
    } else {
        echo "Campos vacíos";
    }
}
?>