<?php
// Verifica si existen los datos y asigna lsa variables
if (isset($_POST['nombre']) && isset($_POST['correo']) && isset($_POST['mensaje'])) {
  $nombre = trim($_POST['nombre']);
  $correo = trim($_POST['correo']);
  $mensaje = trim($_POST['mensaje']);
  $error = '';
  
 // verifica que las variables no esten vacias
  if (!empty($nombre) && !empty($correo) && !empty($mensaje)) {
    
    header("Location: index.php?exito=" . htmlspecialchars("Correo enviado satisfactoriamente. Nombre: " . $nombre . ", Correo: " . $correo . ", Mensaje: " . $mensaje));    
    exit;  
}  // asigna el mensaje a la vsriable error para imprimirlo
    else {
    if (empty($nombre)) {
      $error .= 'Falta el nombre. ';
    }
    if (empty($correo)) {
      $error .= 'Falta el correo. ';
    }
    if (empty($mensaje)) {
      $error .= 'Falta el mensaje. ';
    }  
    // Redirige con mensaje de error
    header("Location: index.php?error=" . htmlspecialchars($error));
    exit;
  }
} else {}

