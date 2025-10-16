<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mensaje'])) {
    $mensaje = trim($_POST['mensaje']);
    $webhook_url = 'https://hook.us2.make.com/egn16jm3qssh080b7dentu4559etc6if';

    $data = [
        'usuario' => $_SESSION["nombre"] . " " . $_SESSION["apellido"] ?? 'Invitado',
        'nocontrol' => $_SESSION["nocontrol"] ?? 'Desconocido',
        'mensaje' => $mensaje
    ];

    $ch = curl_init($webhook_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        echo json_encode(['respuesta' => 'Error al conectar con Make: ' . $error]);
    } else {
        // Evitar problemas si Make devuelve texto plano
        echo json_encode(['respuesta' => trim($respuesta)]);
    }
} else {
    echo json_encode(['respuesta' => 'Solicitud inválida']);
}
?>
