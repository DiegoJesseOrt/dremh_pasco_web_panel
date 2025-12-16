<?php
// (Este script se incluirá al inicio de TODAS las páginas protegidas)

// 1. Reanudar la sesión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Comprobar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    $_SESSION['error_login'] = "Acceso denegado. Por favor, inicia sesión.";
    header("Location: index.php");
    exit;
}

// 3. Recuperar datos de sesión (Con protección "??")
// El operador "??" sirve para decir: "Si esta variable no existe, usa lo que está a la derecha"

$id_usuario_logueado = $_SESSION['usuario_id'];

// Si no hay nombre de persona, usamos 'Usuario' por defecto
$nombre_persona_logueada = $_SESSION['usuario_nombre'] ?? 'Usuario'; 

// Si no hay rol, ponemos 'Sin Cargo' para que no salga error
$rol_usuario_logueado = $_SESSION['usuario_rol'] ?? 'Funcionario';       

// Si no hay área asignada, asumimos NULL (Super Admin)
$id_area_asignada_logueada = $_SESSION['id_area_asignada'] ?? null;

?>