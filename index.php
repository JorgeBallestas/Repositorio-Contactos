<?php
require "./includes/database.php";



?>
<!-- Etiqueta form que envuelve todo el formulario -->
<form action="" method="POST">

<!-- Campo de entrada de texto -->
<label for="correo">correo:</label>
<input type="email" id="correo" name="correo" required>

<label for="contraseña">contraseña:</label>
<input type="text" id="contraseña" name="contraseña" required><br><br>

<!-- Botón de envío -->
<button type="submit">Enviar</button><br><br>
</form>
 
<form action="registro.php" method="POST">
<button type="submit">Registro</button><br><br>
</form>

</form>