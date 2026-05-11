<?php
$host = "localhost";
$user = "root"; // Usuario por defecto en XAMPP
$pass = "4126"; // Contraseña por defecto vacía en XAMPP
$db   = "gastrobase";

$conexion = new mysqli($host, $user, $pass, $db);

// Verificamos la conexión
if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

// Para evitar problemas con acentos y caracteres especiales (ñ)
$conexion->set_charset("utf8");
