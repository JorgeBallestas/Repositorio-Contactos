<?php
$servidor = "localhost";
$base_datos = "contactos";
$usuario = "root";
$password = "1082";

try {
    $conexion = new PDO("mysql:host=$servidor;dbname=$base_datos", $usuario, $password);
    // Establecer el modo de error PDO a excepción
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conectado a la base de datos: '$base_datos'"; 
} catch(PDOException $e) {
    echo "Conexión fallida: " . $e->getMessage();
}
?>