<?php
session_start();
if (empty($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

// Verificar si el usuario tiene el rol adecuado
if ($_SESSION["id_cargo"] != 2) { // 2 = Alumnno
    header("Location: inicioadmin.php"); // Redirigir a otra página
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil Académico Complementario - SICA</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <style>
        body {
            background-color: #f3f3f3;
        }

        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .card-header {
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
            font-weight: bold;
        }

        h2 {
            font-weight: bold;
            color: #101a5c;
        }

        .form-section {
            padding: 2rem;
        }

        .form-check {
            margin-bottom: 0.5rem;
        }

        .btn-primary, .btn-secondary {
            padding: 0.75rem 2rem;
            border-radius: 2rem;
        }

        /* Estilos para la cabecera con logo */
        .header-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }

        .header-container img {
            max-height: 230px;
            width: auto;
        }

        .header-text {
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container mt-5 pt-4">
    <div class="header-container mb-4">
        <img src="../img/xd.png" alt="Logo SICA">
        <div class="header-text">
            <h2>Perfil Académico Complementario</h2>
            <p></p>
            <p></p>
            <p class="text-muted">Completa tu perfil para impulsar tu desarrollo académico y profesional.</p>
        </div>
    </div>

    <form action="../controlador/guardar_perfil.php" method="post">
        <input type="hidden" name="nocontrol" value="<?= $_SESSION['nocontrol'] ?>">

        <!-- Sección I -->
        <div class="card">
            <div class="card-header bg-primary text-white">I. Información Académica Básica</div>
            <div class="form-section">
                <div class="mb-4">
                    <label for="especialidad" class="form-label">Especialidad</label>
                    <select class="form-select shadow-sm" name="especialidad" id="especialidad" required>
                        <option disabled selected value="">Selecciona tu especialidad</option>
                        <option value="Programación">💻 Programación</option>
                        <option value="Contabilidad">📊 Contabilidad</option>
                        <option value="Construcción">🏗️ Construcción</option>
                        <option value="Recursos Humanos">🧑‍💼 Recursos Humanos</option>
                        <option value="Mantenimiento Industrial">⚙️ Mantenimiento Industrial</option>
                        <option value="Electricidad">⚡ Electricidad</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="semestre" class="form-label">Semestre</label>
                    <select class="form-select shadow-sm" name="semestre" id="semestre" required>
                        <option disabled selected value=""> Selecciona tu semestre</option>
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                            <option value="<?= $i ?>">📘 Semestre <?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
        </div>

        <!-- Sección II -->
        <div class="card">
            <div class="card-header bg-info text-white">II. Áreas de Logro y Desarrollo</div>
            <div class="form-section">
                <p>Selecciona las áreas en las que te sientas identificado:</p>
                <div class="row">
                    <?php
                    $areas = ["Académico", "Competencias y Concursos", "Lógico-matemático", "Tecnología", "Idiomas", "Cultural y Artístico", "Deportivo", "Voluntariado y Servicio Social", "Laboral y Profesional", "Investigación y Desarrollo", "Eventos y Conferencias", "Científico"];
                    foreach ($areas as $area): ?>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="areas_logro[]" value="<?= $area ?>">
                                <label class="form-check-label"><?= $area ?></label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Sección III -->
        <div class="card">
            <div class="card-header bg-success text-white">III. Metas y Objetivos Profesionales</div>
            <div class="form-section">
                <div class="mb-3">
                    <label class="form-label">Intereses profesionales</label>
                    <textarea class="form-control" name="intereses_profesionales" rows="3" required></textarea>
                </div>

                <label class="form-label mt-3">Metas académicas a corto plazo</label>
                <?php
                $corto = ["Mejorar mi promedio", "Participar en un proyecto de investigación", "Aprender un nuevo idioma", "Obtener una certificación", "Tomar un curso especializado", "Unirme a un club o grupo estudiantil", "Otro"];
                foreach ($corto as $item): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="metas_corto[]" value="<?= $item ?>">
                        <label class="form-check-label"><?= $item ?></label>
                    </div>
                <?php endforeach; ?>
                <input type="text" class="form-control mt-2" name="otro_corto" placeholder="Otro (especifica)">

                <label class="form-label mt-4">Metas académicas a largo plazo</label>
                <?php
                $largo = ["Graduarme con honores", "Realizar estudios de posgrado", "Publicar un artículo científico", "Obtener un título profesional", "Trabajar en una empresa específica", "Emprender mi propio negocio", "Otro"];
                foreach ($largo as $item): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="metas_largo[]" value="<?= $item ?>">
                        <label class="form-check-label"><?= $item ?></label>
                    </div>
                <?php endforeach; ?>
                <input type="text" class="form-control mt-2" name="otro_largo" placeholder="Otro (especifica)">

                <label class="form-label mt-4">Necesidades de apoyo para el desarrollo profesional (opcional)</label>
                <?php
                $apoyo = ["Orientación vocacional", "Preparación para entrevistas", "Desarrollo de habilidades de networking", "Búsqueda de empleo/prácticas", "Mentoría", "Información sobre becas", "Otro"];
                foreach ($apoyo as $item): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="necesidades_apoyo[]" value="<?= $item ?>">
                        <label class="form-check-label"><?= $item ?></label>
                    </div>
                <?php endforeach; ?>
                <input type="text" class="form-control mt-2" name="otro_apoyo" placeholder="Otro (especifica)">
            </div>
        </div>

        <div class="text-center mb-5">
            <button type="submit" class="btn btn-primary">Guardar perfil</button>
            <a href="inicio.php" class="btn btn-outline-secondary">Omitir</a>
        </div>
    </form>
</div>
</body>
</html>
