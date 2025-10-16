<?php
session_start();
if (empty($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

// Verificar si el usuario tiene el rol adecuado
if ($_SESSION["id_cargo"] != 2) { // 2 = Alumno
    header("Location: inicioadmin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>SICA - Certificaciones</title>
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

    /* Estilos para el botón de resumen */
    .btn-resumen {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }

    .btn-resumen:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
        color: white;
    }
    </style>
</head>

<body>
    <nav class="navbar navbar-dark bg-dark navbar-expand-md navbar-light bg-light fixed-top">
        <div class="text-white bg-primary p-2">
            <?php
            echo $_SESSION["nombre"] . " " . $_SESSION["apellido"];
            ?>
        </div>
        <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
            <div class="navbar-nav mr-auto">
                <a class="nav-item nav-link text-justify ml-3 hover-primary" href="inicio.php">Inicio</a>
                <a class="nav-item nav-link text-justify active ml-3 hover-primary"
                    href="constancias.php">Certificaciones</a>
                <a class="nav-item nav-link text-justify ml-3 hover-primary" href="recomendaciones.php">
        <i class=""></i> Recursos y Oportunidades
                <a class="nav-item nav-link ml-3" href="asistenteai.php">Asistente IA</a>
                <a class="nav-item nav-link text-justify ml-3 hover-primary"
                    href="../controlador/controlador_cerrar_sesion.php">Salir</a>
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
            <div class="alert alert-<?= $message['type'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show"
                role="alert">
                <?= htmlspecialchars($message['text']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
            <?php endif; ?>

            <div class="row">
                <!-- Formulario de agregar certificación -->
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">Agregar Certificación</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="file">Subir únicamente archivos en formato PDF (No exceder los 5MB)</label>
                            </div>
                            <form action="../controlador/upload.php" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="name">Nombre del Alumno:</label>
                                    <input type="text" class="form-control" name="name" id="name"
                                        value="<?php echo $_SESSION["nombre"] . ' ' . $_SESSION["apellido"]; ?>"
                                        readonly>
                                </div>
                                <div class="form-group">
                                    <label for="tipo_certificado">Tipo de Certificado:</label>
                                    <select class="form-control" name="tipo_certificado" id="tipo_certificado" required>
                                        <option value="" disabled selected>Selecciona una opción</option>
                                        <option value="Academico">Académico</option>
                                        <option value="Competencia">Competencias y Concursos</option>
                                        <option value="Matematicas">Lógico-matemático</option>
                                        <option value="Tecnologia">Tecnología</option>
                                        <option value="Idiomas">Idiomas</option>
                                        <option value="Cultural">Cultural y Artístico</option>
                                        <option value="Deportivo">Deportivo</option>
                                        <option value="Voluntariado">Voluntariado y Servicio Social</option>
                                        <option value="Laboral">Laboral y Profesional</option>
                                        <option value="Investigacion">Investigación y Desarrollo</option>
                                        <option value="Eventos">Eventos y Conferencias</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="file">Selecciona tu constancia:</label>
                                    <input type="file" class="form-control-file" name="file" id="file" accept=".pdf"
                                        required>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary mr-2">
                                        <i class="fas fa-upload"></i> Subir
                                    </button>
                                    <a href="../controlador/generar_resumen_pdf.php" class="btn btn-resumen">
                                        <i class="fas fa-file-pdf"></i> Descargar Resumen PDF
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tablas de certificaciones -->
            <div class="row">
                <!-- Tabla de Mis Certificaciones -->
                <div class="col-md-12">
                    <div class="table-container">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5>Mis Certificaciones</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Alumno</th>
                                                <th>Archivo</th>
                                                <th>Tipo de certificado</th>
                                                <th>Fecha</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            require_once "../modelo/conexion.php";
                                            $nombre_completo = $_SESSION["nombre"] . " " . $_SESSION["apellido"];
                                            $consulta = mysqli_query($conexion, "SELECT * FROM certificados_usuarios WHERE nombre_usuario LIKE '$nombre_completo' ORDER BY filepath ASC");
                                            while ($fila = mysqli_fetch_assoc($consulta)):
                                                ?>
                                            <tr>
                                                <td><?php echo $fila['nombre_usuario']; ?></td>
                                                <td><?php echo $fila['filename']; ?></td>
                                                <td><?php echo $fila['type']; ?></td>
                                                <td><?php echo $fila['fecha_subida']; ?></td>
                                                <td>
                                                    <div class="d-flex justify-content-center flex-wrap">
                                                        <a href="../controlador/download.php?id=<?php echo $fila['id']; ?>"
                                                            class="btn btn-primary m-1">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                        <a href="../controlador/eliminar.php?id=<?php echo $fila['id']; ?>"
                                                            class="btn btn-danger m-1"
                                                            onclick="return confirm('¿Estás seguro de que deseas eliminar este archivo?');">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                        <a href="../controlador/view.php?id=<?php echo $fila['id']; ?>"
                                                            target="_blank" class="btn btn-info m-1">
                                                            <i class="fas fa-eye"></i>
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

                <!-- Tabla de Certificaciones Institucionales -->
                <div class="col-md-12">
                    <div class="table-container">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h5>Certificaciones Institucionales</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Alumno</th>
                                                <th>Certificado</th>
                                                <th>Archivo</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            require_once "../modelo/conexion.php";
                                            $control = $_SESSION["nocontrol"];
                                            $consulta = mysqli_query($conexion, "SELECT * FROM certificados_admin WHERE numero_control LIKE '$control' ORDER BY fecha_subida DESC");
                                            while ($fila = mysqli_fetch_assoc($consulta)):
                                                ?>
                                            <tr>
                                                <td><?php echo $nombre_completo ?></td>
                                                <td><?php echo $fila['nombre_certificado']; ?></td>
                                                <td><?php echo $fila['filename']; ?></td>
                                                <td>
                                                    <a href="../controlador/download_admin.php?id=<?php echo $fila['id']; ?>"
                                                        class="btn btn-primary">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                    <a href="../controlador/view_admin.php?id=<?php echo $fila['id']; ?>"
                                                        target="_blank" class="btn btn-info m-1">
                                                        <i class="fas fa-eye"></i>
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
    </div>
    <script src="../js/fontawesome.js"></script>
    <script src="../js/main2.js"></script>
    <script src="../js/jquery-3.3.1.slim.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
</body>

</html>