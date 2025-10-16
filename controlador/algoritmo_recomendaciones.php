<?php
/**
 * ALGORITMO DE RECOMENDACIÓN INTELIGENTE SICA
 * Calcula compatibilidad entre perfil del alumno y oportunidades disponibles
 */

class SistemaRecomendaciones {
    private $conexion;
    
    public function __construct($conexion) {
        $this->conexion = $conexion;
    }
    
    /**
     * Obtiene el perfil académico del alumno
     */
    public function obtenerPerfilAlumno($numero_control) {
        $query = "SELECT * FROM perfil_academico WHERE nocontrol = ? AND completado = 1";
        $stmt = mysqli_prepare($this->conexion, $query);
        mysqli_stmt_bind_param($stmt, "s", $numero_control);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($perfil = mysqli_fetch_assoc($result)) {
            // Decodificar JSON
            $perfil['areas_logro'] = json_decode($perfil['areas_logro'], true) ?? [];
            $perfil['intereses_profesionales'] = json_decode($perfil['intereses_profesionales'], true) ?? [];
            $perfil['metas_corto_plazo'] = json_decode($perfil['metas_corto_plazo'], true) ?? [];
            $perfil['metas_largo_plazo'] = json_decode($perfil['metas_largo_plazo'], true) ?? [];
            $perfil['necesidades_apoyo'] = json_decode($perfil['necesidades_apoyo'], true) ?? [];
            
            return $perfil;
        }
        
        return null;
    }
    
    /**
     * Obtiene certificados del alumno para análisis adicional
     */
    public function obtenerCertificadosAlumno($numero_control, $nombre_completo) {
        $certificados = [];
        
        // Certificados personales
        $query = "SELECT type FROM certificados_usuarios WHERE nombre_usuario = ?";
        $stmt = mysqli_prepare($this->conexion, $query);
        mysqli_stmt_bind_param($stmt, "s", $nombre_completo);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        while ($row = mysqli_fetch_assoc($result)) {
            $certificados[] = $row['type'];
        }
        
        return $certificados;
    }
    
    /**
     * Calcula el score de compatibilidad entre perfil y oportunidad
     */
    public function calcularScore($perfil, $oportunidad, $certificados = []) {
        $score = 0;
        $max_score = 100;
        
        // 1. COINCIDENCIA DIRECTA DE CATEGORÍA PRINCIPAL (40 puntos)
        if (in_array($oportunidad['categoria_principal'], $perfil['areas_logro'])) {
            $score += 40;
        }
        
        // 2. COINCIDENCIA CON CATEGORÍAS SECUNDARIAS (20 puntos)
        $categorias_sec = json_decode($oportunidad['categorias_secundarias'], true) ?? [];
        $coincidencias_sec = array_intersect($categorias_sec, $perfil['areas_logro']);
        $score += count($coincidencias_sec) * 5; // 5 puntos por cada coincidencia (max 20)
        $score = min($score, 60); // Cap a 60 para esta sección
        
        // 3. ALINEACIÓN CON INTERESES PROFESIONALES (20 puntos)
        $mapeo_intereses = [
            'Mejorar mi promedio' => ['Académico', 'Lógico-matemático'],
            'Participar en un proyecto de investigación' => ['Investigación y Desarrollo', 'Científico'],
            'Aprender un nuevo idioma' => ['Idiomas'],
            'Obtener una certificación' => ['Tecnología', 'Laboral y Profesional'],
            'Tomar un curso especializado' => ['Tecnología', 'Académico', 'Científico'],
            'Unirme a un club o grupo estudiantil' => ['Deportivo', 'Cultural y Artístico', 'Voluntariado y Servicio Social']
        ];
        
        foreach ($perfil['intereses_profesionales'] as $interes) {
            if (isset($mapeo_intereses[$interes])) {
                $categorias_relacionadas = $mapeo_intereses[$interes];
                if (in_array($oportunidad['categoria_principal'], $categorias_relacionadas)) {
                    $score += 10;
                }
                
                foreach ($categorias_sec as $cat_sec) {
                    if (in_array($cat_sec, $categorias_relacionadas)) {
                        $score += 5;
                        break;
                    }
                }
            }
        }
        $score = min($score, 80); // Cap a 80
        
        // 4. EXPERIENCIA PREVIA (CERTIFICADOS) (15 puntos)
        $coincidencias_cert = array_intersect($certificados, array_merge(
            [$oportunidad['categoria_principal']], 
            $categorias_sec
        ));
        $score += count($coincidencias_cert) * 5; // 5 puntos por certificado relacionado
        $score = min($score, 95); // Cap a 95
        
        // 5. PRIORIDAD DE LA OPORTUNIDAD (5 puntos bonus)
        if ($oportunidad['prioridad'] == 3) {
            $score += 5;
        } elseif ($oportunidad['prioridad'] == 2) {
            $score += 2;
        }
        
        // 6. BONUS POR TIPO DE OPORTUNIDAD según metas
        $metas_todas = array_merge(
            $perfil['metas_corto_plazo'], 
            $perfil['metas_largo_plazo']
        );
        
        if ($oportunidad['tipo'] == 'beca' && in_array('Obtener una beca', $metas_todas)) {
            $score += 5;
        }
        if ($oportunidad['tipo'] == 'curso' && in_array('Tomar un curso especializado', $perfil['intereses_profesionales'])) {
            $score += 3;
        }
        if ($oportunidad['tipo'] == 'concurso' && in_array('Competencias y Concursos', $perfil['areas_logro'])) {
            $score += 5;
        }
        
        // Normalizar score a máximo 100
        return min($score, $max_score);
    }
    
    /**
     * Obtiene recomendaciones personalizadas para un alumno
     */
    public function obtenerRecomendaciones($numero_control, $nombre_completo, $limite = 10, $tipo_filtro = null) {
        $perfil = $this->obtenerPerfilAlumno($numero_control);
        
        if (!$perfil) {
            return [
                'tiene_perfil' => false,
                'recomendaciones' => []
            ];
        }
        
        $certificados = $this->obtenerCertificadosAlumno($numero_control, $nombre_completo);
        
        // Obtener oportunidades activas y vigentes
        $query = "SELECT * FROM oportunidades 
                  WHERE activo = 1 
                  AND (fecha_cierre IS NULL OR fecha_cierre >= CURDATE())";
        
        if ($tipo_filtro && in_array($tipo_filtro, ['beca', 'curso', 'concurso'])) {
            $query .= " AND tipo = '$tipo_filtro'";
        }
        
        $result = mysqli_query($this->conexion, $query);
        
        $recomendaciones = [];
        
        while ($oportunidad = mysqli_fetch_assoc($result)) {
            $score = $this->calcularScore($perfil, $oportunidad, $certificados);
            
            // Solo recomendar si tiene al menos 30% de compatibilidad
            if ($score >= 30) {
                $oportunidad['score'] = round($score, 2);
                $oportunidad['nivel_compatibilidad'] = $this->getNivelCompatibilidad($score);
                $recomendaciones[] = $oportunidad;
            }
        }
        
        // Ordenar por score descendente
        usort($recomendaciones, function($a, $b) {
            return $b['score'] - $a['score'];
        });
        
        // Limitar resultados
        $recomendaciones = array_slice($recomendaciones, 0, $limite);
        
        return [
            'tiene_perfil' => true,
            'perfil' => $perfil,
            'recomendaciones' => $recomendaciones,
            'total' => count($recomendaciones)
        ];
    }
    
    /**
     * Determina el nivel de compatibilidad basado en el score
     */
    private function getNivelCompatibilidad($score) {
        if ($score >= 80) return 'Excelente';
        if ($score >= 60) return 'Muy buena';
        if ($score >= 40) return 'Buena';
        return 'Moderada';
    }
    
    /**
     * Guarda el historial de recomendaciones
     */
    public function guardarHistorial($numero_control, $oportunidad_id, $score) {
        $query = "INSERT INTO historial_recomendaciones (numero_control, oportunidad_id, score) 
                  VALUES (?, ?, ?)
                  ON DUPLICATE KEY UPDATE score = ?";
        $stmt = mysqli_prepare($this->conexion, $query);
        mysqli_stmt_bind_param($stmt, "sidd", $numero_control, $oportunidad_id, $score, $score);
        return mysqli_stmt_execute($stmt);
    }
    
    /**
     * Incrementa contador de vistas
     */
    public function incrementarVistas($oportunidad_id) {
        $query = "UPDATE oportunidades SET vistas = vistas + 1 WHERE id = ?";
        $stmt = mysqli_prepare($this->conexion, $query);
        mysqli_stmt_bind_param($stmt, "i", $oportunidad_id);
        return mysqli_stmt_execute($stmt);
    }
    
    /**
     * Gestión de favoritos
     */
    public function agregarFavorito($numero_control, $oportunidad_id) {
        $query = "INSERT IGNORE INTO favoritos_oportunidades (numero_control, oportunidad_id) VALUES (?, ?)";
        $stmt = mysqli_prepare($this->conexion, $query);
        mysqli_stmt_bind_param($stmt, "si", $numero_control, $oportunidad_id);
        return mysqli_stmt_execute($stmt);
    }
    
    public function eliminarFavorito($numero_control, $oportunidad_id) {
        $query = "DELETE FROM favoritos_oportunidades WHERE numero_control = ? AND oportunidad_id = ?";
        $stmt = mysqli_prepare($this->conexion, $query);
        mysqli_stmt_bind_param($stmt, "si", $numero_control, $oportunidad_id);
        return mysqli_stmt_execute($stmt);
    }
    
    public function esFavorito($numero_control, $oportunidad_id) {
        $query = "SELECT id FROM favoritos_oportunidades WHERE numero_control = ? AND oportunidad_id = ?";
        $stmt = mysqli_prepare($this->conexion, $query);
        mysqli_stmt_bind_param($stmt, "si", $numero_control, $oportunidad_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_num_rows($result) > 0;
    }
    
    public function obtenerFavoritos($numero_control) {
        $query = "SELECT o.* FROM oportunidades o
                  INNER JOIN favoritos_oportunidades f ON o.id = f.oportunidad_id
                  WHERE f.numero_control = ?
                  ORDER BY f.fecha_guardado DESC";
        $stmt = mysqli_prepare($this->conexion, $query);
        mysqli_stmt_bind_param($stmt, "s", $numero_control);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        $favoritos = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $favoritos[] = $row;
        }
        
        return $favoritos;
    }
}
?>