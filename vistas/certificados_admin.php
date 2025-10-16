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
    <title>SICA</title>
    <link rel="stylesheet" href="../css/estilo.css">
    <link rel="stylesheet" href="../css/bootstrap.css">
    <style>
        .container-custom {
            padding: 20px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .table-container {
            margin-top: 30px;
        }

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

        .card-header {
            font-size: 1.2rem;
            padding: 0.75rem;
        }

        .card-body {
            padding: 1.25rem;
        }

        .form-row {
            display: flex;
            justify-content: flex-start;
        }

        .table-responsive {
            max-height: 300px;
            overflow-y: auto;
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
                <a class="nav-item nav-link text-justify   ml-3 hover-primary" href="inicioadmin.php">Inicio</a>
                <a class="nav-item nav-link active ml-3" href="certificados_admin.php">Alumnos</a>
                <a class="nav-item nav-link ml-3" href="usuarios.php">Usuarios</a>
                <a class="nav-item nav-link ml-3" href="../controlador/controlador_cerrar_sesion.php">Salir</a>
            </div>
            <a class="navbar-brand ml-3" href="inicio.php">
				<img src="../img/logo.png" alt="SICA" style="height: 40px;">
			</a>
        </div>
    </nav>

    <div class="container-fluid mt-5 pt-5">
        <div class="container-custom">
            <?php if (isset($_SESSION['message'])): ?>
                <?php $message = $_SESSION['message']; ?>
                <div class="alert alert-<?= $message['type'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show"
                    role="alert">
                    <?= htmlspecialchars($message['text']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['message']); ?>
            <?php endif; ?>

            <div class="row">
                <!-- Formulario para administrar certificados -->
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">Agregar Certificación para Alumno</h5>
                        </div>
                        <div class="card-body">
                            <form action="../controlador/upload_admin.php" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="numero_control">Número de Control del Alumno:</label>
                                    <input type="text" class="form-control" name="numero_control" id="numero_control"
                                        required>
                                </div>
                                <div class="form-group">
                                    <label for="nombre_certificado">Nombre en el Certificado:</label>
                                    <input type="text" class="form-control" name="nombre_certificado"
                                        id="nombre_certificado" required>
                                </div>
                                <div class="form-group">
                                    <label for="archivo">Seleccionar Certificado (PDF):</label>
                                    <input type="file" class="form-control-file" name="archivo" id="archivo"
                                        accept=".pdf" required>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">Subir Certificado</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Tabla de Certificados -->
                <div class="col-md-12">
                    <div class="table-container">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h5>Certificaciones</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Número de Control</th>
                                                <th>Nombre del Certificado</th>
                                                <th>Archivo</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            require_once "../modelo/conexion.php";
                                            // Elimina el WHERE tipo = 'Institucional' 
                                            // porque en tu tabla no existe la columna 'tipo'
                                            $consulta = mysqli_query($conexion, "SELECT * FROM certificados_admin ORDER BY fecha_subida DESC");
                                            while ($fila = mysqli_fetch_assoc($consulta)):
                                                ?>
                                                <tr>
                                                    <!-- Ajusta las columnas al nombre real de cada campo en la BD -->
                                                    <td><?php echo $fila['numero_control']; ?></td>
                                                    <td><?php echo $fila['nombre_certificado']; ?></td>
                                                    <td><?php echo $fila['filename']; ?></td>
                                                    <td>
                                                    <div class="d-flex justify-content-center flex-wrap">
                                                      <a href="../controlador/download_admin.php?id=<?php echo $fila['id']; ?>"
                                                            class="btn btn-primary m-1">
                                                            <i class="fas fa-download"></i> 
                                                        </a>  
                                                        <a href="../controlador/view_admin.php?id=<?php echo $fila['id']; ?>"
                                                            target="_blank" class="btn btn-info m-1">
                                                            <i class="fas fa-eye"></i> 
                                                        </a>
                                                        <a href="../controlador/eliminar_admin.php?id=<?php echo $fila['id']; ?>"
                                                            class="btn btn-danger m-1"
                                                            onclick="return confirm('¿Estás seguro de que deseas eliminar este archivo?');">
                                                            <i class="fas fa-trash"></i> 
                                                        </a>
                                                        
                                                    </div>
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
<script src="../js/fontawesome.js"></script>
   <script src="../js/main2.js"></script>
                <script src="../js/jquery-3.3.1.slim.min.js"></script>
                <script src="../js/popper.min.js"></script>
                <script src="../js/bootstrap.min.js"></script>
</body>

</html>