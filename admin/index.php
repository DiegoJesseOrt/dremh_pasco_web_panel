<?php
// Iniciar sesión. Es necesario para manejar los mensajes de error.
session_start();

// Si el usuario YA tiene una sesión activa, no debe estar aquí.
// Lo mandamos directo al dashboard.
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

    <style>
        /* Fuentes y reseteo básico */
        body, html {
            height: 100%;
            margin: 0;
            /* 2. APLICAR NUEVA FUENTE */
            font-family: 'Poppins', sans-serif;
            overflow: hidden; /* Por defecto en PC sin scroll */
        }

        /* Contenedor principal con la imagen de fondo */
        .login-background {
            /* 3. FONDO OSCURECIDO */
            /* Se aplica un gradiente oscuro sobre la imagen */
            background-image: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('../assets/img/mina2.jpg');
            background-size: cover;
            background-position: center;
            
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            width: 100%;
        }

        /* Caja de login (el cuadro blanco) */
        .login-box {
            background: #ffffff;
            /* 4. ESPACIADO AJUSTADO */
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.9);
            width: 400px;
            max-width: 90%; /* Cambio clave: asegura que no se salga en pantallas pequeñas */
            box-sizing: border-box;
            /* Aplicar la fuente a todo el contenido de la caja */
            font-family: 'Poppins', sans-serif;
        }

        /* Cabecera dentro de la caja */
        .login-header {
            display: flex;
            align-items: center;
            /* 4. ESPACIADO AJUSTADO */
            margin-bottom: 10px;
            justify-content: center;
        }

        .login-header img {
            height: 90px;
            margin-right: 12px;
        }

        .login-header .title-group {
            text-align: left;
        }

        .login-header .title-group h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            /* 3. COLOR OSCURO */
            color: #222;
        }

        .login-header .title-group p {
            margin: 0;
            font-size: 14px;
            /* 3. COLOR OSCURO */
            color: #666;
        }

        /* Título "Iniciar sesión" */
        .login-box h2 {
            font-size: 24px;
            font-weight: 600;
            /* 3. COLOR OSCURO (NEGRO) */
            color: #000;
            text-align: center;
            margin-top: 0;
            /* 4. ESPACIADO AJUSTADO */
            margin-bottom: 10px;
        }

        /* Estilos del formulario */
        form label {
            display: block;
            text-align: left;
            font-size: 14px;
            font-weight: 600;
            /* 3. COLOR OSCURO */
            color: #000;
            /* 4. ESPACIADO AJUSTADO */
            margin-bottom: 6px;
        }

        form input[type="text"],
        form input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            /* 4. ESPACIADO AJUSTADO */
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
            font-family: 'Poppins', sans-serif; /* Asegurar que el input herede la fuente */
        }

        .password-container {
            position: relative;
        }

        #togglePassword {
            position: absolute;
            right: 15px;
            top: 12px;
            color: #0056b3;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        form button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            background: linear-gradient(90deg, #d32f2f, #f57c00 60%, #fbc02d);
            /* 4. ESPACIADO AJUSTADO */
            margin-top: 10px;
            transition: opacity 0.3s ease;
            font-family: 'Poppins', sans-serif; /* Asegurar que el botón herede la fuente */
        }

        form button:hover {
            opacity: 0.9;
        }

        .login-footer {
            /* 4. ESPACIADO AJUSTADO */
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #999;
        }

        .error {
            color: #D8000C;
            background: #FFD2D2;
            border: 1px solid #D8000C;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: left;
            font-size: 14px;
        }

        /* --- ESTILOS RESPONSIVE (MÓVIL) --- */
        @media (max-width: 480px) {
            /* Permitir scroll en móvil por si el teclado tapa los campos */
            body, html {
                overflow: auto;
            }

            .login-background {
                padding: 20px; /* Dar un poco de aire a los lados */
                box-sizing: border-box;
                height: auto;
                min-height: 100vh; /* Asegura que cubra la pantalla pero crezca si es necesario */
            }

            .login-box {
                width: 100%;
                padding: 25px 20px;
            }

            .login-header img {
                height: 60px; /* Reducir logo en móvil */
            }

            .login-header .title-group h3 {
                font-size: 16px;
            }

            .login-box h2 {
                font-size: 20px;
            }
        }
    </style>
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
            // Mostrar mensaje de error si existe (viene de 'login_proceso.php')
            if (isset($_SESSION['error_login'])) {
                echo '<p class="error">' . $_SESSION['error_login'] . '</p>';
                
                // Limpiar el error para no mostrarlo de nuevo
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

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('contrasena');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? 'Mostrar' : 'Ocultar';
        });
    </script>

</body>
</html>