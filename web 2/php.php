<?php
// procesar.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $mensaje = $_POST['mensaje'];

    // Simulación de guardado o envío de correo
    if (!empty($nombre) && !empty($email)) {
        echo "<h1>¡Gracias, $nombre!</h1>";
        echo "<p>Hemos recibido tu mensaje y te escribiremos a $email pronto.</p>";
        echo "<br><a href='index.html'>Volver al sitio</a>";
    } else {
        echo "Por favor, completa todos los campos obligatorios.";
    }
}
?>