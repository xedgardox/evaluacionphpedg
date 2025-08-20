<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Formulario Básico</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <!-- formulario html -->
  <div class="formulario-container">
    <h2>Contáctanos</h2>

    <form action="procesar.php" method="POST">
      <label for="nombre">Nombre:</label>
      <input type="text" name="nombre" id="nombre">

      <label for="correo">Correo:</label>
      <input type="email" name="correo" id="correo">

      <label for="mensaje">Mensaje:</label>
      <textarea name="mensaje" id="mensaje"></textarea>

      <button type="submit">Enviar</button>
    </form>

    <!-- Mostrar mensajes -->
    <?php
    if (isset($_GET['exito'])) {
      echo '<div class="respuesta-exito">Correo enviado correctamente.</div>';
    }

    if (isset($_GET['error'])) {
      echo '<div class="respuesta-error">';
      echo htmlspecialchars($_GET['error']);
      echo '</div>';
    }
    ?>
  </div>
</body>
</html>
