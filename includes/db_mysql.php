<?php
// Configuración de conexión MySQL para XAMPP
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'biblioteca';

function conectar() {
    global $host, $user, $pass, $db;
    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        die('Error de conexión: ' . $conn->connect_error);
    }
    return $conn;
}
?>