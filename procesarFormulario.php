<?php
session_start();
include 'conex.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $mensaje = trim($_POST['mensaje']);

    // Validación simple
    if (empty($nombre) || empty($email) || empty($mensaje)) {
        $_SESSION['mensaje'] = ['texto' => 'Todos los campos obligatorios deben estar completos.', 'tipo' => 'danger'];
        header('Location: formulario.php');
        exit;
    }

    // Preparar la consulta
    $stmt = $conn->prepare("INSERT INTO mensajes (nombre, email, telefono, mensaje) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $email, $telefono, $mensaje);

    if ($stmt->execute()) {
        $_SESSION['mensaje'] = ['texto' => 'Mensaje enviado con éxito.', 'tipo' => 'success'];
    } else {
        $_SESSION['mensaje'] = ['texto' => 'Error al enviar el mensaje.', 'tipo' => 'danger'];
    }

    $stmt->close();
    $conn->close();

    // Redirigir al formulario para mostrar el mensaje
    header('Location: formulario.php');
    exit;
}
?>
