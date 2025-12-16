<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - DREMH Pasco</title>
    <link rel="icon" href="../assets/img/dremhlogoicon.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        /* --- ESTILOS BASE --- */
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            overflow: hidden; /* En PC evitamos scroll innecesario */
        }

        .login-background {
            background-image: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('../assets/img/mina2.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            width: 100%;
        }

        .login-box {
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.9);
            width: 400px;
            max-width: 90%; /* Adaptable */
            box-sizing: border-box;
            text-align: center;
        }

        h2 {
            font-size: 24px;
            font-weight: 600;
            color: #000;
            margin-top: 0;
            margin-bottom: 10px;
        }

        p {
            font-size: 14px;
            color: #666;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            background: linear-gradient(90deg, #d32f2f, #f57c00 60%, #fbc02d);
            transition: opacity 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        button:hover { opacity: 0.9; }

        .back-link {
            display: block;
            margin-top: 20px;
            font-size: 13px;
            text-decoration: none;
            color: #999;
            transition: 0.3s;
        }
        .back-link:hover { color: #0056b3; text-decoration: underline; }

        /* --- RESPONSIVE (MÓVIL) --- */
        @media (max-width: 480px) {
            body, html {
                overflow: auto; /* Permitir scroll en móviles pequeños */
            }

            .login-background {
                padding: 20px; /* Margen externo para que no pegue a los bordes */
                box-sizing: border-box;
                height: auto;
                min-height: 100vh; /* Asegura fondo completo */
                align-items: center;
            }

            .login-box {
                width: 100%;
                max-width: 100%;
                padding: 30px 20px; /* Menos padding interno */
            }

            h2 { font-size: 22px; } /* Título un poco más pequeño */
        }
    </style>
</head>
<body>

    <div class="login-background">
        <div class="login-box">
            <h2>Recuperar Cuenta</h2>
            <p>Ingresa tu usuario (correo electrónico) y te enviaremos un código PIN para crear una nueva contraseña.</p>
            
            <form action="recuperar_proceso.php" method="POST">
                <input type="text" name="usuario" placeholder="Ej: adminp@dremh.gob.pe" required>
                <button type="submit">ENVIAR CÓDIGO</button>
            </form>
            
            <a href="index.php" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Volver al inicio de sesión
            </a>
        </div>
    </div>

</body>
</html>