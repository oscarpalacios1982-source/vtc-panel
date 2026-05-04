<?php
// logout.php - Cerrar sesión

// Iniciamos la sesión para poder destruirla
session_start();

// Destruimos todas las variables de sesión
session_destroy();

// Redirigimos al usuario a la página de inicio
header('Location: index.php');
exit;
?>