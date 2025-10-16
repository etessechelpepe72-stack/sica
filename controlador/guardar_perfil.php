<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../vistas/inicio.php");
    exit();
}

require_once "../modelo/conexion.php";

$nocontrol = $_POST["nocontrol"];
$especialidad = $_POST["especialidad"];
$semestre = $_POST["semestre"];

// Secciones múltiples
$areas_logro = isset($_POST["areas_logro"]) ? json_encode($_POST["areas_logro"], JSON_UNESCAPED_UNICODE) : json_encode([], JSON_UNESCAPED_UNICODE);
$metas_corto = isset($_POST["metas_corto"]) ? json_encode($_POST["metas_corto"], JSON_UNESCAPED_UNICODE) : json_encode([], JSON_UNESCAPED_UNICODE);
$metas_largo = isset($_POST["metas_largo"]) ? json_encode($_POST["metas_largo"], JSON_UNESCAPED_UNICODE) : json_encode([], JSON_UNESCAPED_UNICODE);
$necesidades = isset($_POST["necesidades_apoyo"]) ? json_encode($_POST["necesidades_apoyo"], JSON_UNESCAPED_UNICODE) : json_encode([], JSON_UNESCAPED_UNICODE);

$otro_necesidades = trim($_POST["otro_apoyo"]);

// Revisar si ya existe un perfil
$check = $conexion->prepare("SELECT id FROM perfil_academico WHERE nocontrol = ?");
$check->bind_param("s", $nocontrol);
$check->execute();
$resultado = $check->get_result();

if ($resultado->num_rows > 0) {
    // Actualizar si ya existe
    $stmt = $conexion->prepare("UPDATE perfil_academico SET especialidad=?, semestre=?, areas_logro=?, intereses_profesionales=?, metas_corto_plazo=?, otro_corto_plazo=?, metas_largo_plazo=?, otro_largo_plazo=?, necesidades_apoyo=?, otro_necesidades=?, completado=1 WHERE nocontrol=?");
    $stmt->bind_param("sssssssssss", $especialidad, $semestre, $areas_logro, $intereses, $metas_corto, $otro_corto, $metas_largo, $otro_largo, $necesidades, $otro_necesidades, $nocontrol);
} else {
    // Insertar si no existe
    $stmt = $conexion->prepare("INSERT INTO perfil_academico (nocontrol, especialidad, semestre, areas_logro, intereses_profesionales, metas_corto_plazo, otro_corto_plazo, metas_largo_plazo, otro_largo_plazo, necesidades_apoyo, otro_necesidades, completado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
    $stmt->bind_param("sssssssssss", $nocontrol, $especialidad, $semestre, $areas_logro, $intereses, $metas_corto, $otro_corto, $metas_largo, $otro_largo, $necesidades, $otro_necesidades);
}

if ($stmt->execute()) {
    $_SESSION["message"] = [
        "type" => "success",
        "text" => "Perfil académico guardado correctamente."
    ];
    header("Location: ../vistas/inicio.php");
    exit();
} else {
    $_SESSION["message"] = [
        "type" => "danger",
        "text" => "Hubo un error al guardar el perfil. Intenta de nuevo."
    ];
    header("Location: ../vistas/perfil_academico.php");
    exit();
}
?>
