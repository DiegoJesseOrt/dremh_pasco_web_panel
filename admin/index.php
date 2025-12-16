<?php
session_start();

if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Panel DREMH Pasco</title>
    <link rel="icon" href="../assets/img/dremhlogoicon.png" type="image/png">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>

    <div class="login-background">
        <div class="login-box">

            <div class="login-header">
                <img src="../assets/img/logodremh.jpg" alt="Logo DREMH Pasco">
                <div class="title-group">
                    <h3>DREMH PASCO</h3>
                    <p>Panel de Administración</p>
                </div>
            </div>

            <h2>Iniciar sesión</h2>

            <?php
            if (isset($_SESSION['error_login'])) {
                echo '<p class="error">' . $_SESSION['error_login'] . '</p>';
                unset($_SESSION['error_login']);
            }
            ?>

            <form action="login_proceso.php" method="POST">
                
                <label for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" placeholder="Escribe tu usuario" required>
                
                <label for="contrasena">Contraseña</label>
                <div class="password-container">
                    <input type="password" id="contrasena" name="contrasena" placeholder="********" required>
                    <span id="togglePassword">Mostrar</span>
                </div>
                
                <button type="submit">INGRESAR</button>
                <div style="text-align: center; margin-top: 15px;">
                    <a href="recuperar.php" style="color: #0056b3; text-decoration: none; font-size: 13px; font-weight: 500;">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>
            </form>

            <div class="login-footer">
                <p>&copy; <?php echo date('Y'); ?> DREMH Pasco</p>
            </div>

        </div>
    </div>

    <script src="../assets/js/admin.js"></script>

</body>
</html>