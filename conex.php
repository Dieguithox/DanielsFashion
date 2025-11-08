<?php
#$host = "mysql.webcindario.com";  // Servidor de Webcindario
#$user = "danielfashions";         // Usuario de tu BD en Webcindario
#$pass = "1234";                  // Contraseña (cámbiala si es incorrecta)
#$dbname = "danielfashions";       // Nombre de tu BD

$host = "localhost";  // Servidor de Webcindario
$user = "root";         // Usuario de tu BD en Webcindario
$pass = "";                  // Contraseña (cámbiala si es incorrecta)
$dbname = "danielsfashion";       // Nombre de tu BD

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>