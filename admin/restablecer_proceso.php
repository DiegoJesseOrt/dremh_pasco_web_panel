<?php
require_once '../config/db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $conn->real_escape_string($_POST['usuario']);
    $pin = $conn->real_escape_string($_POST['pin']);
    $pass = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // 1. Validaciones básicas
    if (empty($usuario) || empty($pin)) {
        echo "<script>alert('Datos incompletos.'); window.history.back();</script>";
        exit;
    }

    if ($pass !== $confirm) {
        echo "<script>alert('Las contraseñas no coinciden.'); window.history.back();</script>";
        exit;
    }

    if (strlen($pass) < 6) {
        echo "<script>alert('La contraseña es muy corta.'); window.history.back();</script>";
        exit;
    }

    // 2. Verificar PIN y Expiración en la Base de Datos
    // Buscamos un usuario que coincida en correo Y pin, y que la fecha de expiración sea mayor a AHORA
    $sql = "SELECT id FROM usuarios WHERE usuario = '$usuario' AND token_recuperacion = '$pin' AND token_expiracion > NOW()";
    $resultado = $conn->query($sql);

    if ($resultado->num_rows == 1) {
        $fila = $resultado->fetch_assoc();
        $id_usuario = $fila['id'];

        // 3. Hashear nueva contraseña
        $nuevo_hash = password_hash($pass, PASSWORD_DEFAULT);

        // 4. Actualizar contraseña y BORRAR el PIN para que no se reuse
        $sql_update = "UPDATE usuarios SET contrasena_hash = '$nuevo_hash', token_recuperacion = NULL, token_expiracion = NULL WHERE id = $id_usuario";

        if ($conn->query($sql_update)) {
            echo "<script>
                    alert('¡Contraseña actualizada con éxito! Ya puedes iniciar sesión.');
                    window.location = 'index.php';
                  </script>";
        } else {
            echo "Error al actualizar en BD.";
        }

    } else {
        // Si no hay resultados, el PIN es incorrecto o ya expiró
        echo "<script>
                alert('El código PIN es incorrecto o ha expirado. Por favor solicita uno nuevo.');
                window.history.back();
              </script>";
    }
}
?>