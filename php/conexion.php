<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$db = "restaurante";

$conn = new mysqli($servidor, $usuario, $password, $db);

if ($conn->connect_error) {
    die("❌ Error al conectar con la base de datos: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
