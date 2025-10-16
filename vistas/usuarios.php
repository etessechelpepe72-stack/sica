<?php
session_start();

if (empty($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

// Verificar si el usuario tiene el rol adecuado
if ($_SESSION["id_cargo"] != 1) { // 1 = Administrador
    header("Location: inicio.php"); // Redirigir a otra página
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>SICA - Crear Usuario</title>
    <link rel="stylesheet" href="../css/estilo.css">
    <link rel="stylesheet" href="../css/bootstrap.css">
    <style>
    /* Contenedor general con margen a los lados */
    .container-custom {
        padding: 20px;
        width: 100%;
        margin-left: auto;
        margin-right: auto;
    }

    /* Formulario y tabla del mismo tamaño */
    .form-container,
    .table-container {
        /* Igual que en constancias.php */
        width: 100%;
        margin-left: auto;
        margin-right: auto;
    }

    /* Mejor ajuste de las tablas */
    .table {
        font-size: 0.9rem;
        table-layout: fixed;
        width: 100%;
    }

    .table th,
    .table td {
        text-align: center;
        vertical-align: middle;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .boton-con-margen {
    margin-right: 10px; /* O el valor que prefieras */
}

    .card-header {
        font-size: 1.2rem;
        padding: 0.75rem;
    }

    .card-body {
        padding: 1.25rem;
    }

    /* Alineación de formularios */
    .form-row {
        display: flex;
        justify-content: space-between;
        /* Agrupar en dos */
    }

    .form-row .form-group {
        width: 48%;
        /* Reducir el ancho de cada input */
    }

    .table-responsive {
        max-height: 300px;
        /* Altura máxima */
        overflow-y: auto;
        /* Scroll vertical */
    }
    </style>
</head>

<body>
    <nav class="navbar navbar-dark bg-dark navbar-expand-md fixed-top">
        <div class="text-white bg-primary p-2">
            <?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?>
        </div>
        <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
            <div class="navbar-nav mr-auto">
                <a class="nav-item nav-link text-justify  ml-3 hover-primary" href="inicioadmin.php">Inicio</a>
                <a class="nav-item nav-link ml-3" href="certificados_admin.php">Alumnos</a>
                <a class="nav-item nav-link active ml-3" href="usuarios.php">Usuarios</a>
                <a class="nav-item nav-link ml-3" href="../controlador/controlador_cerrar_sesion.php">Salir</a>
            </div>
            <a class="navbar-brand ml-3" href="inicio.php">
                <img src="../img/logo.png" alt="SICA" style="height: 40px;">
            </a>
        </div>
    </nav>

    <div class="container-fluid mt-5 pt-5">
        <div class="container-custom">
            <!-- Mostrar mensaje si existe -->
            <?php if (isset($_SESSION['message'])): ?>
            <?php $message = $_SESSION['message']; ?>
            <div class="alert alert-<?= $message['type'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show text-center"
                role="alert">
                <?= htmlspecialchars($message['text']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
            <?php endif; ?>
            <div class="row">

                <!-- Formulario de agregar usuario -->
                <div class="col-md-12 form-container">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">Crear Nuevo Usuario</h5>
                        </div>
                        <div class="card-body">
                            <form action="../controlador/controlador_agregar_usuario.php" method="post">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="numero_control">Número de Control:</label>
                                        <input type="text" class="form-control" name="numero_control"
                                            id="numero_control" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="apellidos">Apellidos:</label>
                                        <input type="text" class="form-control" name="apellidos" id="apellidos"
                                            required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="nombres">Nombres:</label>
                                        <input type="text" class="form-control" name="nombres" id="nombres" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="usuario">Usuario:</label>
                                        <input type="text" class="form-control" name="usuario" id="usuario" required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="contrasena">Contraseña:</label>
                                        <input type="password" class="form-control" name="contrasena" id="contrasena"
                                            required>
                                    </div>
                                    <div class="form-group">
                                        <label for="rol">Rol:</label>
                                        <input type="text" class="form-control" name="rol" id="rol" value="2" readonly>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">Crear Usuario</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buscador por número de control -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="searchControl">Buscar por Número de Control:</label>
                        <input type="text" class="form-control" id="searchControl"
                            placeholder="Ingresa número de control" oninput="filterTable()">
                    </div>
                </div>
            </div>

            <!-- Tabla de usuarios -->
            <div class="row mt-4">
                <div class="col-md-12 table-container">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5>Lista de Usuarios</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Número de Control</th>
                                            <th>Apellidos</th>
                                            <th>Nombres</th>
                                            <th>Usuario</th>
                                            <th>contraseña</th>
                                            <th>Rol</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        require_once "../modelo/conexion.php";
                                        $consulta = mysqli_query($conexion, "SELECT * FROM usuarios ");
                                        while ($fila = mysqli_fetch_assoc($consulta)):
                                            ?>
                                        <tr>

                                            <td><?php echo $fila['nocontrol']; ?></td>
                                            <td><?php echo $fila['apellidos']; ?></td>
                                            <td><?php echo $fila['nombres']; ?></td>
                                            <td><?php echo $fila['usuarios']; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-warning"
                                                    onclick="verContrasena('<?php echo $fila['nocontrol']; ?>')">
                                        
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                
                                            </td>

                                            <td><?php echo $fila['id_cargo']; ?></td>
                                            <td>
                                                <a href="../controlador/controlador_eliminar_usuario.php?nocontrol=<?php echo $fila['nocontrol']; ?>"
                                                    class="btn btn-danger"
                                                    onclick="return confirm('¿Estás seguro de que deseas eliminar este usuario?');">
                                                    <i class="fas fa-trash"></i> 
                                        
                                                </a>
                                                
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
<div class="modal fade" id="modalVerContrasena" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmación de Administrador</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formVerContrasena">
                    <input type="hidden" name="nocontrol" id="nocontrolUsuario">
                    <div class="form-group">
                        <label>Introduce tu contraseña:</label>
                        <input type="password" id="input" class="form-control" name="adminPass" required>
                    </div>
                    <div class="md-3 mt-3 d-flex align-items-center gap-2">
                        <button type="submit" class="btn btn-primary boton-con-margen">Verificar contraseña</button>
                        <div class="view">
                            <i class="fas fa-eye verPassword" onclick="vista()" id="verPassword"></i>
                        </div>
                    </div>
                </form>
                <div id="resultadoContrasena" class="mt-3 text-center"></div>
            </div>
        </div>
    </div>
</div>


    <footer class="footer">

    </footer>
 <script src="../js/fontawesome.js"></script>
   <script src="../js/main2.js"></script>

    <script src="../js/jquery-3.3.1.slim.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>

    <!-- Script para filtrar la tabla -->
    <script>
    function filterTable() {
        const input = document.getElementById("searchControl");
        const filter = input.value.toUpperCase();
        const table = document.getElementById("dataTable");
        const tr = table.getElementsByTagName("tr");

        for (let i = 1; i < tr.length; i++) {
            const td = tr[i].getElementsByTagName("td")[0]; // Buscar en la primera columna (Número de control)
            if (td) {
                const txtValue = td.textContent || td.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }
    </script>

    <script>
    function verContrasena(nocontrol) {
        document.getElementById("nocontrolUsuario").value = nocontrol;
        document.getElementById("resultadoContrasena").innerHTML = "";
        var modal = new bootstrap.Modal(document.getElementById("modalVerContrasena"));
        modal.show();
    }

    document.getElementById("formVerContrasena").addEventListener("submit", function(e) {
        e.preventDefault();
        fetch("../controlador/controlador_ver_contrasena.php", {
                method: "POST",
                body: new FormData(this)
            })
            .then(res => res.text())
            .then(data => {
                document.getElementById("resultadoContrasena").innerHTML = "<b>Contraseña:</b> " + data;
            });
    });
    </script>

</body>

</html>