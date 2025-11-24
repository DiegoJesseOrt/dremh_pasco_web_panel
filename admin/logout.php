<?php
// 1. Iniciar o reanudar la sesión
session_start();

// 2. Destruir todas las variables de sesión
$_SESSION = array();

// 3. Destruir la sesión
session_destroy();

// 4. Redirigir al formulario de login (index.php)
header("Location: index.php");
exit;
?>