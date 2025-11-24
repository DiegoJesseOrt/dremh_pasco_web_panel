<?php
// (Este script se incluirá al inicio de TODAS las páginas protegidas)

// 1. Reanudar la sesión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Comprobar si la variable de sesión 'usuario_id' NO existe
if (!isset($_SESSION['usuario_id'])) {
    
    // 3. Si no existe, significa que el usuario NO está logueado.
    
    // Guardar un mensaje de error
    $_SESSION['error_login'] = "Acceso denegado. Por favor, inicia sesión.";
    
    // Redirigir al formulario de login (index.php)
    header("Location: index.php");
    exit; // Detener la ejecución del script
}

// Si el script llega hasta aquí, significa que el usuario SÍ está logueado.
// Guardamos su info en variables para usarla más fácil.
$id_usuario_logueado = $_SESSION['usuario_id'];
$nombre_usuario_logueado = $_SESSION['usuario_nombre'];

// --- LA LÍNEA QUE FALTABA ---
// Recuperamos el ID del área a la que pertenece el usuario.
// Será un número (ej: 1) o será NULL (si es Super-Admin).
$id_area_asignada_logueada = $_SESSION['id_area_asignada'];

?>