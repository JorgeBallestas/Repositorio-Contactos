<!-- Etiqueta form que envuelve todo el formulario -->
<form action="procesar.php" method="POST">

<!-- Campo de entrada de texto -->
<label for="nombre">Nombre:</label>
<input type="text" id="nombre" name="nombre" required>

<label for="correo">correo:</label>
<input type="email" id="correo" name="correo" required>

<label for="contraseña">contraseña:</label>
<input type="text" id="contraseña" name="contraseña" required>
<br><br>

<!-- Botón de envío -->
<button type="submit">Registrarse</button>

</form>