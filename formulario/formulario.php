<?php

$destinatario = "dante.cammareri@davinci.edu.ar";
$asunto = "Un usuario ha compartido su opinión";


$nombre      = $_POST['nombre'] ?? '';
$email       = $_POST['email'] ?? '';
$calificacion = $_POST['calificacion'] ?? '';
$mensaje     = $_POST['mensaje'] ?? '';


if (empty($nombre) || empty($email) || empty($calificacion) || empty($mensaje)) {
    echo '<div class="container text-center mt-5">
            <div class="alert alert-danger" role="alert">
              ❌ Faltan campos obligatorios. Por favor, completa todos los datos.
            </div>
            <a href="../index.html" class="btn btn-secondary">Volver</a>
          </div>';
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo '<div class="container text-center mt-5">
            <div class="alert alert-danger" role="alert">
              ❌ El formato del email no es válido.
            </div>
            <a href="../index.html" class="btn btn-secondary">Volver</a>
          </div>';
    exit;
}


$cuerpo = "
    <h2>Nueva opinión recibida</h2>
    <p><strong>Nombre:</strong> $nombre</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Calificación:</strong> $calificacion</p>
    <p><strong>Mensaje:</strong></p>
    <p>$mensaje</p>
";


$headers  = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: $nombre <$email>" . "\r\n";


if (mail($destinatario, $asunto, $cuerpo, $headers)) {
    echo '<div class="container text-center mt-5">
            <div class="alert alert-success" role="alert">
              ✅ Tu mensaje fue enviado con éxito. ¡Gracias por tu opinión!
            </div>
            <a href="../index.html" class="btn btn-primary">Volver al sitio</a>
          </div>';
} else {
    echo '<div class="container text-center mt-5">
            <div class="alert alert-danger" role="alert">
              ❌ Ocurrió un error al enviar el mensaje. Intenta nuevamente más tarde.
            </div>
            <a href="../index.html" class="btn btn-secondary">Volver</a>
          </div>';
}
?>