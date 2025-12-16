<?php
require_once '../config/db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $conn->real_escape_string($_POST['usuario']);

    // 1. Verificar si el usuario existe
    $sql = "SELECT id, nombre_persona FROM usuarios WHERE usuario = '$usuario'";
    $resultado = $conn->query($sql);

    if ($resultado->num_rows > 0) {
        $fila = $resultado->fetch_assoc();
        
        // 2. Generar PIN de 6 dígitos
        $pin = rand(100000, 999999); 
        
        // 3. Configurar expiración estándar (30 minutos)
        // Usamos la zona horaria del servidor o configuramos una si es necesario
        $expiracion = date('Y-m-d H:i:s', strtotime('+30 minutes'));

        // 4. Guardar PIN en la base de datos
        $sql_update = "UPDATE usuarios SET token_recuperacion = '$pin', token_expiracion = '$expiracion' WHERE id = " . $fila['id'];
        
        if ($conn->query($sql_update)) {
            // --- SIMULACIÓN DE ENVÍO DE CORREO ---
            // Enviamos al usuario a la página de ingresar PIN
            // En producción, aquí enviarías el email y redirigirías sin mostrar el PIN.
            
            $enlace_ingreso = "restablecer.php?u=" . urlencode($usuario);
            $nombre_mostrar = !empty($fila['nombre_persona']) ? $fila['nombre_persona'] : 'Usuario';

            echo "<div style='font-family: Arial, sans-serif; max-width: 500px; margin: 50px auto; padding: 30px; border: 1px solid #ccc; border-radius: 8px; background: #f9fff9; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.1);'>";
            echo "<h2 style='color: #2e7d32; margin-top: 0;'>Código de Verificación</h2>";
            echo "<p style='color: #555;'>Hola <strong>" . htmlspecialchars($nombre_mostrar) . "</strong>,</p>";
            echo "<p>Usa el siguiente PIN para restablecer tu contraseña. Este código expira en 30 minutos.</p>";
            
            echo "<div style='font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #333; margin: 20px 0; background: #fff; padding: 15px; border: 2px dashed #ccc; display:inline-block;'>";
            echo $pin;
            echo "</div>";
            
            echo "<div style='margin-top: 20px;'>";
            echo "<a href='$enlace_ingreso' style='background: #0056b3; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Ingresar Código</a>";
            echo "</div>";
            echo "</div>";
            exit;
        } else {
            echo "Error al generar el PIN.";
        }
    } else {
        // Por seguridad, simulamos que se envió
        echo "<script>
                alert('Si el usuario es correcto, recibirás un código en tu correo.'); 
                window.location='index.php';
              </script>";
    }
}
?>