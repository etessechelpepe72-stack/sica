<?php
session_start();

include '../modelo/conexion.php';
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
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title>SICA</title>
	<link rel="stylesheet" href="../css/estilo.css">
	<link rel="stylesheet" href="../css/bootstrap.css">
	<style>
		.badge-secondary {
  white-space: pre-wrap;
  text-align: left;
  display: inline-block;
  max-width: 80%;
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
				<a class="nav-item nav-link text-justify ml-3 hover-primary" href="inicio.php">Inicio</a>
				<a class="nav-item nav-link ml-3" href="constancias.php">Certificaciones</a>
				<a class="nav-item nav-link text-justify ml-3 hover-primary" href="recomendaciones.php">
        <i class="fas fa-lightbulb"></i> Recursos y Oportunidades
				<a class="nav-item nav-link ml-3 active" href="asistenteai.php">Asistente IA</a>
				<a class="nav-item nav-link ml-3" href="../controlador/controlador_cerrar_sesion.php">Salir</a>
			</div>
			<a class="navbar-brand ml-3" href="inicio.php">
				<img src="../img/logo.png" alt="SICA" style="height: 40px;">
			</a>

		</div>
	</nav>
<div class="container mt-5 pt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">Asistente Inteligente de SICA 🤖</h4>
    </div>
    <div class="card-body" id="chat-box" style="height: 450px; overflow-y: auto; background-color: #f8f9fa;">
      <div class="text-muted text-center">Inicia la conversación con tu asistente...</div>
    </div>
    <div class="card-footer">
      <form id="chat-form" class="d-flex">
        <input type="text" id="user-input" class="form-control mr-2" placeholder="Escribe tu mensaje..." required>
        <button type="submit" class="btn btn-success">Enviar</button>
      </form>
    </div>
  </div>
</div>

<script>
const form = document.getElementById("chat-form");
const input = document.getElementById("user-input");
const chatBox = document.getElementById("chat-box");

form.addEventListener("submit", async (e) => {
  e.preventDefault();
  const message = input.value.trim();
  if (!message) return;

  // Mostrar mensaje del usuario
  chatBox.innerHTML += `<div class="text-right mb-2"><span class="badge badge-primary p-2">Tú: ${message}</span></div>`;
  chatBox.scrollTop = chatBox.scrollHeight;
  input.value = "";

  try {
    const response = await fetch("../controlador/controlador_asistenteia.php", {
      method: "POST",
      headers: {"Content-Type": "application/x-www-form-urlencoded"},
      body: "mensaje=" + encodeURIComponent(message)
    });

    const text = await response.text();
    let data;

    try {
      data = JSON.parse(text);
    } catch {
      data = {respuesta: text};
    }

   // Convertir saltos de línea a <br> para que se vean correctamente
const formattedResponse = data.respuesta.replace(/\n/g, "<br>");
chatBox.innerHTML += `<div class="text-left mb-2"><span class="badge badge-secondary p-2">Asistente:<br>${formattedResponse}</span></div>`;

    chatBox.scrollTop = chatBox.scrollHeight;

  } catch (error) {
    chatBox.innerHTML += `<div class="text-left text-danger"><strong>Error:</strong> No se pudo conectar con el asistente.</div>`;
  }
});
</script>


	<script src="../js/jquery-3.3.1.slim.min.js"></script>
	<script src="../js/popper.min.js"></script>
	<script src="../js/bootstrap.min.js"></script>
</body>

</html>