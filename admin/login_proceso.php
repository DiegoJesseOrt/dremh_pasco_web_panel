<?php
session_start();
require_once '../config/db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena_ingresada = $_POST['contrasena'];

    // CAMBIO: Ahora pedimos 'rol' y 'nombre_persona' en lugar de 'nombre_completo'
    $stmt = $conn->prepare("SELECT id, usuario, contrasena_hash, rol, nombre_persona, id_area_asignada FROM usuarios WHERE usuario = ? LIMIT 1");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {
        $fila_usuario = $resultado->fetch_assoc();
        
        if (password_verify($contrasena_ingresada, $fila_usuario['contrasena_hash'])) {
            
            // --- VARIABLES DE SESIÓN ACTUALIZADAS ---
            $_SESSION['usuario_id'] = $fila_usuario['id'];
            
            // 1. Nombre Real (Ej: Juan Pérez)
            // Si el campo está vacío, usamos el Usuario como respaldo
            $_SESSION['usuario_nombre'] = !empty($fila_usuario['nombre_persona']) ? $fila_usuario['nombre_persona'] : $fila_usuario['usuario'];
            
            // 2. Rol o Cargo (Ej: Jefe de Minería)
            $_SESSION['usuario_rol'] = $fila_usuario['rol'];
            
            $_SESSION['id_area_asignada'] = $fila_usuario['id_area_asignada'];
            
            $stmt->close();
            $conn->close();
            header("Location: dashboard.php");
            exit;
        } else {
            $error_mensaje = "Contraseña incorrecta.";
        }
    } else {
        $error_mensaje = "El usuario no existe.";
    }

    $_SESSION['error_login'] = $error_mensaje;
    $stmt->close();
    $conn->close();
    header("Location: index.php");
    exit;
}
?>