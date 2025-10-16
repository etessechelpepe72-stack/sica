<?php
session_start();
require_once "../modelo/conexion.php";

// Verificar sesión
if (empty($_SESSION["id"])) {
    header("Location: ../vistas/login.php");
    exit();
}

// Verificar rol de alumno
if ($_SESSION["id_cargo"] != 2) {
    header("Location: ../vistas/inicioadmin.php");
    exit();
}

// Obtener datos del usuario
$nombre_completo = $_SESSION["nombre"] . " " . $_SESSION["apellido"];
$numero_control = $_SESSION["nocontrol"];

// Consultar certificados del alumno
$query_usuario = "SELECT * FROM certificados_usuarios WHERE nombre_usuario = ? ORDER BY fecha_subida DESC";
$stmt1 = mysqli_prepare($conexion, $query_usuario);
mysqli_stmt_bind_param($stmt1, "s", $nombre_completo);
mysqli_stmt_execute($stmt1);
$result_usuario = mysqli_stmt_get_result($stmt1);

// Consultar certificados institucionales
$query_admin = "SELECT * FROM certificados_admin WHERE numero_control = ? ORDER BY fecha_subida DESC";
$stmt2 = mysqli_prepare($conexion, $query_admin);
mysqli_stmt_bind_param($stmt2, "s", $numero_control);
mysqli_stmt_execute($stmt2);
$result_admin = mysqli_stmt_get_result($stmt2);

// Incluir librería TCPDF (necesitas instalarla)
require_once('../libs/tcpdf/tcpdf.php');

// Crear instancia de TCPDF
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Configurar información del documento
$pdf->SetCreator('SICA - Sistema Integral de Control Académico');
$pdf->SetAuthor($nombre_completo);
$pdf->SetTitle('Resumen de Certificaciones - ' . $nombre_completo);
$pdf->SetSubject('Resumen Académico');

// Configurar márgenes
$pdf->SetMargins(15, 20, 15);
$pdf->SetHeaderMargin(10);
$pdf->SetFooterMargin(10);

// Quitar header y footer predeterminados
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

// Agregar página
$pdf->AddPage();

// Logo (opcional - ajusta la ruta si tienes un logo)
// $pdf->Image('../img/logo.png', 15, 10, 30, 0, 'PNG');

// Título principal
$pdf->SetFont('helvetica', 'B', 18);
$pdf->SetTextColor(0, 51, 102);
$pdf->Cell(0, 10, 'RESUMEN DE CERTIFICACIONES', 0, 1, 'C');
$pdf->Ln(5);

// Información del alumno
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, 'Información del Alumno', 0, 1, 'L');
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(45, 6, 'Nombre:', 0, 0, 'L');
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(0, 6, $nombre_completo, 0, 1, 'L');
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(45, 6, 'Número de Control:', 0, 0, 'L');
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(0, 6, $numero_control, 0, 1, 'L');
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(45, 6, 'Fecha de generación:', 0, 0, 'L');
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(0, 6, date('d/m/Y H:i:s'), 0, 1, 'L');
$pdf->Ln(8);

// Sección 1: Certificaciones Personales
$pdf->SetFont('helvetica', 'B', 14);
$pdf->SetFillColor(0, 123, 255);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(0, 8, 'Certificaciones Personales', 0, 1, 'L', true);
$pdf->Ln(3);

$contador_personales = 0;
if (mysqli_num_rows($result_usuario) > 0) {
    $pdf->SetFont('helvetica', '', 9);
    $pdf->SetTextColor(0, 0, 0);
    
    // Encabezado de tabla
    $pdf->SetFillColor(220, 220, 220);
    $pdf->Cell(10, 7, '#', 1, 0, 'C', true);
    $pdf->Cell(60, 7, 'Tipo de Certificado', 1, 0, 'C', true);
    $pdf->Cell(75, 7, 'Nombre del Archivo', 1, 0, 'C', true);
    $pdf->Cell(35, 7, 'Fecha de Subida', 1, 1, 'C', true);
    
    // Contenido de la tabla
    $pdf->SetFillColor(245, 245, 245);
    while ($row = mysqli_fetch_assoc($result_usuario)) {
        $contador_personales++;
        $fill = ($contador_personales % 2 == 0);
        
        $pdf->Cell(10, 6, $contador_personales, 1, 0, 'C', $fill);
        $pdf->Cell(60, 6, $row['type'], 1, 0, 'L', $fill);
        $pdf->Cell(75, 6, substr($row['filename'], 0, 35) . '...', 1, 0, 'L', $fill);
        $pdf->Cell(35, 6, date('d/m/Y', strtotime($row['fecha_subida'])), 1, 1, 'C', $fill);
    }
    
    $pdf->Ln(3);
    $pdf->SetFont('helvetica', 'B', 10);
    $pdf->Cell(0, 6, 'Total de certificaciones personales: ' . $contador_personales, 0, 1, 'R');
} else {
    $pdf->SetFont('helvetica', 'I', 10);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->Cell(0, 6, 'No hay certificaciones personales registradas.', 0, 1, 'L');
}

$pdf->Ln(8);

// Sección 2: Certificaciones Institucionales
$pdf->SetFont('helvetica', 'B', 14);
$pdf->SetFillColor(40, 167, 69);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(0, 8, 'Certificaciones Institucionales', 0, 1, 'L', true);
$pdf->Ln(3);

$contador_institucionales = 0;
if (mysqli_num_rows($result_admin) > 0) {
    $pdf->SetFont('helvetica', '', 9);
    $pdf->SetTextColor(0, 0, 0);
    
    // Encabezado de tabla
    $pdf->SetFillColor(220, 220, 220);
    $pdf->Cell(10, 7, '#', 1, 0, 'C', true);
    $pdf->Cell(75, 7, 'Nombre del Certificado', 1, 0, 'C', true);
    $pdf->Cell(70, 7, 'Nombre del Archivo', 1, 0, 'C', true);
    $pdf->Cell(25, 7, 'Fecha', 1, 1, 'C', true);
    
    // Contenido de la tabla
    $pdf->SetFillColor(245, 245, 245);
    while ($row = mysqli_fetch_assoc($result_admin)) {
        $contador_institucionales++;
        $fill = ($contador_institucionales % 2 == 0);
        
        $pdf->Cell(10, 6, $contador_institucionales, 1, 0, 'C', $fill);
        $pdf->Cell(75, 6, substr($row['nombre_certificado'], 0, 30), 1, 0, 'L', $fill);
        $pdf->Cell(70, 6, substr($row['filename'], 0, 30) . '...', 1, 0, 'L', $fill);
        
        // Verificar si existe fecha_subida
        $fecha = isset($row['fecha_subida']) ? date('d/m/Y', strtotime($row['fecha_subida'])) : 'N/A';
        $pdf->Cell(25, 6, $fecha, 1, 1, 'C', $fill);
    }
    
    $pdf->Ln(3);
    $pdf->SetFont('helvetica', 'B', 10);
    $pdf->Cell(0, 6, 'Total de certificaciones institucionales: ' . $contador_institucionales, 0, 1, 'R');
} else {
    $pdf->SetFont('helvetica', 'I', 10);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->Cell(0, 6, 'No hay certificaciones institucionales registradas.', 0, 1, 'L');
}

$pdf->Ln(10);

// Resumen final
$total_certificaciones = $contador_personales + $contador_institucionales;
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetFillColor(255, 193, 7);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 10, 'TOTAL DE CERTIFICACIONES: ' . $total_certificaciones, 1, 1, 'C', true);

// Pie de página
$pdf->Ln(15);
$pdf->SetFont('helvetica', 'I', 8);
$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(0, 5, 'Este documento fue generado automáticamente por SICA', 0, 1, 'C');
$pdf->Cell(0, 5, 'Sistema de Información de Curricculum Académico', 0, 1, 'C');

// Cerrar conexiones
mysqli_stmt_close($stmt1);
mysqli_stmt_close($stmt2);
mysqli_close($conexion);

// Generar PDF
$pdf->Output('Resumen_Certificaciones_' . $numero_control . '.pdf', 'D');
?>