<?php
session_start();
require_once '../config/db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena_ingresada = $_POST['contrasena'];

    // Pedimos el nuevo campo 'id_area_asignada'
    $stmt = $conn->prepare("SELECT id, usuario, contrasena_hash, nombre_completo, id_area_asignada FROM usuarios WHERE usuario = ? LIMIT 1");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {
        $fila_usuario = $resultado->fetch_assoc();
        
        if (password_verify($contrasena_ingresada, $fila_usuario['contrasena_hash'])) {
            
            // ¡Éxito! Creamos las variables de sesión
            $_SESSION['usuario_id'] = $fila_usuario['id'];
            $_SESSION['usuario_nombre'] = $fila_usuario['nombre_completo'];
            
            // ¡LA NUEVA VARIABLE DE SESIÓN!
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