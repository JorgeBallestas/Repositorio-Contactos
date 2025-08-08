<?php
session_start();
require "./includes/database.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];
    $_SESSION['nombre'] =$nombre;
    $_SESSION['correo'] =$correo;
    $_SESSION['contraseña'] =$contraseña;
}
$f = date('Y-m-d H:i:s');
$conexion=new mysqli ($servidor, $usuario, $password, $base_datos);
$sql = "INSERT INTO usuarios (nombre, email, password, fecha_creación)
VALUES (
'" . $_SESSION['nombre'] . "','" . $_SESSION['correo'] . "','" . $_SESSION['contraseña'] . "','" . $f . "')";




if ($conexion->query($sql) === TRUE){
    echo"Nuevo registro creado corectamente";
}else {
    echo "Error: " . $sql . "<br>" . $conexion->error;
}
?>

<form action="index.php"><br><br>
    <button type="submit">Volver al inicio</button>
</form>