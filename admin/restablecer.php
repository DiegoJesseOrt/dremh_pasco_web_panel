<?php
require_once '../config/db_config.php';
$usuario_pre = isset($_GET['u']) ? htmlspecialchars($_GET['u']) : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingresar PIN - DREMH Pasco</title>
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
            overflow: hidden;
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
            max-width: 90%;
            box-sizing: border-box;
            text-align: left;
        }

        h2 {
            font-size: 24px;
            font-weight: 600;
            color: #000;
            margin-top: 0;
            margin-bottom: 20px;
            text-align: center;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #000;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        /* Estilo destacado para el PIN */
        .input-pin { 
            text-align: center; 
            letter-spacing: 5px; 
            font-size: 22px !important; 
            font-weight: bold; 
            border: 2px solid #0056b3; 
            background-color: #f0f8ff;
            color: #333;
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
            margin-top: 10px;
            font-family: 'Poppins', sans-serif;
        }

        button:hover { opacity: 0.9; }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            text-decoration: none;
            color: #999;
        }
        .back-link:hover { color: #0056b3; }

        /* --- RESPONSIVE (MÓVIL) --- */
        @media (max-width: 480px) {
            body, html { overflow: auto; }

            .login-background {
                padding: 20px;
                height: auto;
                min-height: 100vh;
            }

            .login-box {
                padding: 30px 20px;
            }

            h2 { font-size: 20px; }
            
            .input-pin { font-size: 18px !important; letter-spacing: 3px; }
        }
    </style>
</head>
<body>

    <div class="login-background">
        <div class="login-box">
            <h2>Restablecer Contraseña</h2>
            
            <form action="restablecer_proceso.php" method="POST">
                <input type="hidden" name="usuario" value="<?php echo $usuario_pre; ?>">
                
                <label for="pin">Código PIN (6 dígitos)</label>
                <input type="tel" id="pin" name="pin" class="input-pin" maxlength="6" required placeholder="000000" autocomplete="off">
                
                <label for="password">Nueva Contraseña</label>
                <input type="password" id="password" name="password" required minlength="6" placeholder="Mínimo 6 caracteres">
                
                <label for="confirm_password">Confirmar Contraseña</label>
                <input type="password" id="confirm_password" name="confirm_password" required placeholder="Repite la contraseña">
                
                <button type="submit">CAMBIAR CONTRASEÑA</button>
            </form>

            <a href="recuperar.php" class="back-link">Solicitar nuevo código</a>
        </div>
    </div>

</body>
</html>