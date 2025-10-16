<?php
session_start();
if (empty($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["id_cargo"] != 2) {
    header("Location: inicioadmin.php");
    exit();
}

require_once "../modelo/conexion.php";
require_once "../controlador/algoritmo_recomendaciones.php";

$sistema = new SistemaRecomendaciones($conexion);
$numero_control = $_SESSION["nocontrol"];
$nombre_completo = $_SESSION["nombre"] . " " . $_SESSION["apellido"];

// Obtener filtro si existe
$tipo_filtro = isset($_GET['tipo']) ? $_GET['tipo'] : null;
$vista_actual = isset($_GET['vista']) ? $_GET['vista'] : 'recomendaciones';

// Obtener recomendaciones o favoritos según la vista
if ($vista_actual == 'favoritos') {
    $favoritos = $sistema->obtenerFavoritos($numero_control);
} else {
    $datos = $sistema->obtenerRecomendaciones($numero_control, $nombre_completo, 20, $tipo_filtro);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SICA - Recomendaciones</title>
    <link rel="stylesheet" href="../css/estilo.css">
    <link rel="stylesheet" href="../css/bootstrap.css">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        
        .container-custom {
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Tarjetas de oportunidades */
        .oportunidad-card {
            transition: all 0.3s ease;
            border-left: 4px solid #007bff;
            height: 100%;
            font-family: inherit;
        }
        
        .oportunidad-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        }
        
        .oportunidad-card.beca { border-left-color: #28a745; }
        .oportunidad-card.curso { border-left-color: #007bff; }
        .oportunidad-card.concurso { border-left-color: #ffc107; }
        
        .badge-tipo {
            font-size: 0.75rem;
            padding: 0.4em 0.8em;
            font-weight: 600;
        }
        
        .score-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 0.9rem;
            padding: 0.4em 0.8em;
            border-radius: 20px;
            font-weight: 700;
        }
        
        .score-excelente { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; }
        .score-muy-buena { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .score-buena { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; }
        .score-moderada { background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%); color: white; }
        
        .categoria-tag {
            display: inline-block;
            background: #e9ecef;
            padding: 0.25rem 0.6rem;
            border-radius: 12px;
            font-size: 0.7rem;
            margin: 0.2rem;
            font-weight: 500;
        }
        
        .btn-favorito {
            position: absolute;
            top: 15px;
            left: 15px;
            background: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: all 0.3s;
            font-size: 1.2rem;
        }
        
        .btn-favorito:hover {
            transform: scale(1.1);
        }
        
        .btn-favorito.active {
            background: #dc3545;
            color: white;
        }
        
        .filtros-container {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
        }
        
        .stats-card h3 {
            font-size: 2.5rem;
            margin: 0;
            font-weight: 700;
        }
        
        .stats-card p {
            font-size: 0.95rem;
        }
        
        .sin-perfil-alert {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
        }
        
        .sin-perfil-alert h3 {
            font-weight: 700;
        }
        
        .modalidad-badge {
            font-size: 0.7rem;
            padding: 0.3em 0.6em;
            font-weight: 600;
        }
        
        .card-footer-custom {
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
            padding: 1rem;
        }
        
        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            line-height: 1.3;
        }
        
        .card-text {
            font-size: 0.9rem;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark navbar-expand-md fixed-top">
        <div class="text-white bg-primary p-2">
            <?php echo $nombre_completo; ?>
        </div>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav mr-auto">
                <a class="nav-link ml-3" href="inicio.php">Inicio</a>
                <a class="nav-link ml-3" href="constancias.php">Certificaciones</a>
                <a class="nav-link active ml-3" href="recomendaciones.php">Recursos y Oportunidades</a>
                <a class="nav-item nav-link ml-3" href="asistenteai.php">Asistente IA</a>
                <a class="nav-link ml-3" href="../controlador/controlador_cerrar_sesion.php">Salir</a>
            </div>
            <a class="navbar-brand" href="inicio.php">
                <img src="../img/logo.png" alt="SICA" style="height: 40px;">
            </a>
        </div>
    </nav>

    <div class="container-fluid mt-5 pt-5">
        <div class="container-custom">
            
            <?php if ($vista_actual == 'recomendaciones'): ?>
                <?php if (!$datos['tiene_perfil']): ?>
                    <!-- Alerta: Sin perfil completado -->
                    <div class="sin-perfil-alert">
                        <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                        <h3>¡Completa tu Perfil Académico!</h3>
                        <p class="mb-3">Para recibir recomendaciones personalizadas de becas, cursos y concursos, 
                           necesitas completar tu perfil académico.</p>
                        <a href="perfil_academico.php" class="btn btn-light btn-lg">
                            <i class="fas fa-user-edit"></i> Completar Perfil
                        </a>
                    </div>
                <?php else: ?>
                    
                    <!-- Header con estadísticas -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <h2><i class="fas fa-lightbulb"></i> Recomendaciones Personalizadas</h2>
                            <p class="text-muted">
                                Basadas en tu perfil: 
                                <strong><?php echo implode(', ', array_slice($datos['perfil']['areas_logro'], 0, 3)); ?></strong>
                                <?php if (count($datos['perfil']['areas_logro']) > 3): ?>
                                    y <?php echo count($datos['perfil']['areas_logro']) - 3; ?> más
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <div class="stats-card">
                                <h3><?php echo $datos['total']; ?></h3>
                                <p class="mb-0">Oportunidades para ti</p>
                            </div>
                        </div>
                    </div>

                    <!-- Filtros -->
                    <div class="filtros-container">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="btn-group" role="group">
                                    <a href="recomendaciones.php" 
                                       class="btn <?php echo !$tipo_filtro ? 'btn-primary' : 'btn-outline-primary'; ?>">
                                        <i class="fas fa-th"></i> Todas
                                    </a>
                                    <a href="recomendaciones.php?tipo=beca" 
                                       class="btn <?php echo $tipo_filtro == 'beca' ? 'btn-success' : 'btn-outline-success'; ?>">
                                        <i class="fas fa-graduation-cap"></i> Becas
                                    </a>
                                    <a href="recomendaciones.php?tipo=curso" 
                                       class="btn <?php echo $tipo_filtro == 'curso' ? 'btn-info' : 'btn-outline-info'; ?>">
                                        <i class="fas fa-book"></i> Cursos
                                    </a>
                                    <a href="recomendaciones.php?tipo=concurso" 
                                       class="btn <?php echo $tipo_filtro == 'concurso' ? 'btn-warning' : 'btn-outline-warning'; ?>">
                                        <i class="fas fa-trophy"></i> Concursos
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4 text-right">
                                <a href="recomendaciones.php?vista=favoritos" class="btn btn-outline-danger">
                                    <i class="fas fa-heart"></i> Mis Favoritos
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Grid de oportunidades -->
                    <?php if (empty($datos['recomendaciones'])): ?>
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle fa-2x mb-2"></i>
                            <h5>No hay recomendaciones disponibles con estos filtros</h5>
                            <p>Intenta cambiar los filtros o actualiza tu perfil académico.</p>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($datos['recomendaciones'] as $oportunidad): ?>
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="card oportunidad-card <?php echo $oportunidad['tipo']; ?> position-relative">
                                        
                                        <!-- Botón de favorito -->
                                        <button class="btn-favorito <?php echo $sistema->esFavorito($numero_control, $oportunidad['id']) ? 'active' : ''; ?>" 
                                                onclick="toggleFavorito(<?php echo $oportunidad['id']; ?>, this)">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                        
                                        <!-- Badge de score -->
                                        <span class="badge score-badge score-<?php echo strtolower(str_replace(' ', '-', $oportunidad['nivel_compatibilidad'])); ?>">
                                            <?php echo $oportunidad['score']; ?>% Match
                                        </span>
                                        
                                        <div class="card-body" style="padding-top: 3.5rem;">
                                            <!-- Tipo y modalidad -->
                                            <div class="mb-2">
                                                <span class="badge badge-tipo 
                                                    <?php 
                                                        echo $oportunidad['tipo'] == 'beca' ? 'badge-success' : 
                                                            ($oportunidad['tipo'] == 'curso' ? 'badge-info' : 'badge-warning'); 
                                                    ?>">
                                                    <?php echo strtoupper($oportunidad['tipo']); ?>
                                                </span>
                                                <span class="badge badge-secondary modalidad-badge ml-1">
                                                    <?php echo ucfirst($oportunidad['modalidad']); ?>
                                                </span>
                                                <?php if ($oportunidad['costo'] == 'gratuito'): ?>
                                                    <span class="badge badge-success modalidad-badge ml-1">
                                                        <i class="fas fa-gift"></i> Gratis
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <!-- Título -->
                                            <h5 class="card-title"><?php echo htmlspecialchars($oportunidad['nombre']); ?></h5>
                                            
                                            <!-- Organizador -->
                                            <p class="text-muted mb-2">
                                                <i class="fas fa-building"></i> 
                                                <small><?php echo htmlspecialchars($oportunidad['organizador']); ?></small>
                                            </p>
                                            
                                            <!-- Descripción -->
                                            <p class="card-text">
                                                <?php echo substr(htmlspecialchars($oportunidad['descripcion']), 0, 120); ?>...
                                            </p>
                                            
                                            <!-- Categorías -->
                                            <div class="mb-3">
                                                <span class="categoria-tag">
                                                    <i class="fas fa-tag"></i> <?php echo $oportunidad['categoria_principal']; ?>
                                                </span>
                                                <?php 
                                                $cats_sec = json_decode($oportunidad['categorias_secundarias'], true);
                                                if ($cats_sec && count($cats_sec) > 0):
                                                    foreach (array_slice($cats_sec, 0, 2) as $cat):
                                                ?>
                                                    <span class="categoria-tag"><?php echo $cat; ?></span>
                                                <?php 
                                                    endforeach;
                                                endif;
                                                ?>
                                            </div>
                                            
                                            <!-- Información adicional -->
                                            <div class="small text-muted mb-2">
                                                <?php if ($oportunidad['duracion']): ?>
                                                    <div><i class="fas fa-clock"></i> <?php echo $oportunidad['duracion']; ?></div>
                                                <?php endif; ?>
                                                <?php if ($oportunidad['fecha_cierre']): ?>
                                                    <div>
                                                        <i class="fas fa-calendar-alt"></i> 
                                                        Cierre: <?php echo date('d/m/Y', strtotime($oportunidad['fecha_cierre'])); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <!-- Footer con acciones -->
                                        <div class="card-footer-custom">
                                            <button class="btn btn-primary btn-block btn-sm" 
                                                    onclick="verDetalle(<?php echo $oportunidad['id']; ?>)">
                                                <i class="fas fa-info-circle"></i> Ver Detalles
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                <?php endif; ?>
            
            <?php else: ?>
                <!-- Vista de Favoritos -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h2><i class="fas fa-heart text-danger"></i> Mis Favoritos</h2>
                        <a href="recomendaciones.php" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left"></i> Volver a Recomendaciones
                        </a>
                    </div>
                </div>
                
                <?php if (empty($favoritos)): ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-heart-broken fa-3x mb-3"></i>
                        <h5>No tienes favoritos guardados</h5>
                        <p>Explora las recomendaciones y guarda las que te interesen.</p>
                        <a href="recomendaciones.php" class="btn btn-primary">Ver Recomendaciones</a>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($favoritos as $oportunidad): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card oportunidad-card <?php echo $oportunidad['tipo']; ?> position-relative">
                                    <button class="btn-favorito active" 
                                            onclick="toggleFavorito(<?php echo $oportunidad['id']; ?>, this)">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                    
                                    <div class="card-body" style="padding-top: 3.5rem;">
                                        <div class="mb-2">
                                            <span class="badge badge-tipo 
                                                <?php 
                                                    echo $oportunidad['tipo'] == 'beca' ? 'badge-success' : 
                                                        ($oportunidad['tipo'] == 'curso' ? 'badge-info' : 'badge-warning'); 
                                                ?>">
                                                <?php echo strtoupper($oportunidad['tipo']); ?>
                                            </span>
                                        </div>
                                        
                                        <h5 class="card-title"><?php echo htmlspecialchars($oportunidad['nombre']); ?></h5>
                                        <p class="text-muted mb-2">
                                            <small><?php echo htmlspecialchars($oportunidad['organizador']); ?></small>
                                        </p>
                                        <p class="card-text">
                                            <?php echo substr(htmlspecialchars($oportunidad['descripcion']), 0, 100); ?>...
                                        </p>
                                    </div>
                                    
                                    <div class="card-footer-custom">
                                        <button class="btn btn-primary btn-block btn-sm" 
                                                onclick="verDetalle(<?php echo $oportunidad['id']; ?>)">
                                            <i class="fas fa-info-circle"></i> Ver Detalles
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
        </div>
    </div>

    <!-- Modal de detalles -->
    <div class="modal fade" id="modalDetalle" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" id="contenidoModal">
                <!-- Se carga dinámicamente -->
            </div>
        </div>
    </div>

    <script src="../js/jquery-3.3.1.slim.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/fontawesome.js"></script>
    
    <script>
    function toggleFavorito(oportunidadId, btn) {
        const esActivo = btn.classList.contains('active');
        const accion = esActivo ? 'eliminar' : 'agregar';
        
        fetch('../controlador/gestionar_favoritos.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `accion=${accion}&oportunidad_id=${oportunidadId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                btn.classList.toggle('active');
                
                // Si estamos en vista de favoritos y se eliminó, recargar
                if (esActivo && window.location.search.includes('vista=favoritos')) {
                    location.reload();
                }
            } else {
                alert('Error al gestionar favorito');
            }
        })
        .catch(error => console.error('Error:', error));
    }
    
    function verDetalle(oportunidadId) {
        fetch(`../controlador/ver_detalle_oportunidad.php?id=${oportunidadId}`)
            .then(response => response.text())
            .then(html => {
                document.getElementById('contenidoModal').innerHTML = html;
                $('#modalDetalle').modal('show');
            })
            .catch(error => console.error('Error:', error));
    }
    </script>
</body>
</html>