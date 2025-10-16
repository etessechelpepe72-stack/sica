<?php
session_start();

if (empty($_SESSION["id"]) || $_SESSION["id_cargo"] != 2) {
    echo '<div class="alert alert-danger">No autorizado</div>';
    exit();
}

require_once "../modelo/conexion.php";
require_once "algoritmo_recomendaciones.php";

$sistema = new SistemaRecomendaciones($conexion);
$oportunidad_id = intval($_GET['id'] ?? 0);

if ($oportunidad_id <= 0) {
    echo '<div class="alert alert-danger">ID inválido</div>';
    exit();
}

// Obtener detalles de la oportunidad
$query = "SELECT * FROM oportunidades WHERE id = ?";
$stmt = mysqli_prepare($conexion, $query);
mysqli_stmt_bind_param($stmt, "i", $oportunidad_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$oportunidad = mysqli_fetch_assoc($result);

if (!$oportunidad) {
    echo '<div class="alert alert-danger">Oportunidad no encontrada</div>';
    exit();
}

// Incrementar contador de vistas
$sistema->incrementarVistas($oportunidad_id);

// Decodificar categorías secundarias
$categorias_sec = json_decode($oportunidad['categorias_secundarias'], true) ?? [];

// Determinar clase de badge según tipo
$badge_class = $oportunidad['tipo'] == 'beca' ? 'success' : 
               ($oportunidad['tipo'] == 'curso' ? 'info' : 'warning');
?>

<div class="modal-header">
    <h5 class="modal-title">
        <span class="badge badge-<?php echo $badge_class; ?>">
            <?php echo strtoupper($oportunidad['tipo']); ?>
        </span>
        <?php echo htmlspecialchars($oportunidad['nombre']); ?>
    </h5>
    <button type="button" class="close" data-dismiss="modal">
        <span>&times;</span>
    </button>
</div>

<div class="modal-body">
    <!-- Organizador -->
    <div class="mb-3">
        <h6><i class="fas fa-building"></i> Organizador</h6>
        <p><?php echo htmlspecialchars($oportunidad['organizador']); ?></p>
    </div>
    
    <!-- Descripción -->
    <div class="mb-3">
        <h6><i class="fas fa-align-left"></i> Descripción</h6>
        <p><?php echo nl2br(htmlspecialchars($oportunidad['descripcion'])); ?></p>
    </div>
    
    <!-- Información General -->
    <div class="row mb-3">
        <div class="col-md-6">
            <h6><i class="fas fa-info-circle"></i> Información General</h6>
            <ul class="list-unstyled">
                <li><strong>Modalidad:</strong> <?php echo ucfirst($oportunidad['modalidad']); ?></li>
                <li><strong>Nivel:</strong> <?php echo ucfirst($oportunidad['nivel_requerido']); ?></li>
                <?php if ($oportunidad['duracion']): ?>
                    <li><strong>Duración:</strong> <?php echo $oportunidad['duracion']; ?></li>
                <?php endif; ?>
                <li><strong>Costo:</strong> 
                    <?php if ($oportunidad['costo'] == 'gratuito'): ?>
                        <span class="badge badge-success">Gratuito</span>
                    <?php else: ?>
                        <span class="badge badge-warning">Pagado</span>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
        
        <div class="col-md-6">
            <h6><i class="fas fa-calendar-alt"></i> Fechas Importantes</h6>
            <ul class="list-unstyled">
                <?php if ($oportunidad['fecha_inicio']): ?>
                    <li><strong>Inicio:</strong> <?php echo date('d/m/Y', strtotime($oportunidad['fecha_inicio'])); ?></li>
                <?php endif; ?>
                <?php if ($oportunidad['fecha_cierre']): ?>
                    <li><strong>Cierre:</strong> <?php echo date('d/m/Y', strtotime($oportunidad['fecha_cierre'])); ?></li>
                    <?php
                    $dias_restantes = ceil((strtotime($oportunidad['fecha_cierre']) - time()) / (60*60*24));
                    if ($dias_restantes > 0 && $dias_restantes <= 30):
                    ?>
                        <li>
                            <span class="badge badge-danger">
                                <i class="fas fa-clock"></i> ¡Quedan <?php echo $dias_restantes; ?> días!
                            </span>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>
    
    <!-- Categorías -->
    <div class="mb-3">
        <h6><i class="fas fa-tags"></i> Categorías</h6>
        <span class="badge badge-primary"><?php echo $oportunidad['categoria_principal']; ?></span>
        <?php foreach ($categorias_sec as $cat): ?>
            <span class="badge badge-secondary"><?php echo $cat; ?></span>
        <?php endforeach; ?>
    </div>
    
    <!-- Requisitos -->
    <?php if ($oportunidad['requisitos']): ?>
        <div class="mb-3">
            <h6><i class="fas fa-clipboard-list"></i> Requisitos</h6>
            <p><?php echo nl2br(htmlspecialchars($oportunidad['requisitos'])); ?></p>
        </div>
    <?php endif; ?>
    
    <!-- Beneficios -->
    <?php if ($oportunidad['beneficios']): ?>
        <div class="mb-3">
            <h6><i class="fas fa-gift"></i> Beneficios</h6>
            <p><?php echo nl2br(htmlspecialchars($oportunidad['beneficios'])); ?></p>
        </div>
    <?php endif; ?>
    
    <!-- Estadísticas -->
    <div class="mb-3">
        <small class="text-muted">
            <i class="fas fa-eye"></i> <?php echo $oportunidad['vistas']; ?> visualizaciones
        </small>
    </div>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">
        <i class="fas fa-times"></i> Cerrar
    </button>
    <?php if ($oportunidad['url_externa']): ?>
        <a href="<?php echo htmlspecialchars($oportunidad['url_externa']); ?>" 
           target="_blank" class="btn btn-primary">
            <i class="fas fa-external-link-alt"></i> Ir al sitio oficial
        </a>
    <?php endif; ?>
</div>

<style>
    .modal-body h6 {
        color: #495057;
        font-weight: 600;
        margin-bottom: 0.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e9ecef;
    }
    
    .modal-body ul {
        padding-left: 0;
    }
    
    .modal-body li {
        padding: 0.25rem 0;
    }
</style>