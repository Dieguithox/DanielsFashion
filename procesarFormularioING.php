<?php
session_start();
include 'conex.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $mensaje = trim($_POST['mensaje']);

    // Simple validation
    if (empty($nombre) || empty($email) || empty($mensaje)) {
        $_SESSION['mensaje'] = ['texto' => 'All required fields must be completed.', 'tipo' => 'danger'];
        header('Location: formularioING.php');
        exit;
    }

    // Prepare the query
    $stmt = $conn->prepare("INSERT INTO mensajes (nombre, email, telefono, mensaje) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $email, $telefono, $mensaje);

    if ($stmt->execute()) {
        $_SESSION['mensaje'] = ['texto' => 'Message sent successfully.', 'tipo' => 'success'];
    } else {
        $_SESSION['mensaje'] = ['texto' => 'Error sending message.', 'tipo' => 'danger'];
    }

    $stmt->close();
    $conn->close();

    // Redirect to form to show message
    header('Location: formularioING.php');
    exit;
}
?>