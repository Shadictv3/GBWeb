<?php
require_once 'controllers/AuthController.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $authController = new AuthController();
    $result = $authController->register($_POST);

    if ($result['success']) {
        $mensaje = "<div style='color: #16a34a; background-color: #dcfce7; padding: 12px; border-radius: 4px; text-align: center; font-weight: bold; margin-bottom: 20px; border: 1px solid #bbf7d0;'>¡Cuenta creada con éxito! Ya puedes iniciar sesión.</div>";
    } else {
        $mensaje = "<div style='color: #dc2626; background-color: #fee2e2; padding: 12px; border-radius: 4px; text-align: center; font-weight: bold; margin-bottom: 20px; border: 1px solid #fecaca;'>" . $result['error'] . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GastroBase - Crear Cuenta</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        /* Definimos el color oscuro principal para reutilizarlo */
        :root {
            --color-oscuro: rgb(15, 23, 41);
        }

        body { 
            font-family: Arial, sans-serif; 
            background-color: #f2f2f2; 
            display: flex; 
            min-height: 100vh; 
            flex-direction: column; 
        }
        
        .container { display: flex; width: 100%; flex-grow: 1; }
        
        /* Panel izquierdo oscuro con el logo */
        .left-panel { 
            background-color: var(--color-oscuro); 
            width: 40%; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            position: relative; 
            overflow: hidden; 
        }
        .left-panel::before, .left-panel::after { content: ''; position: absolute; background-color: rgba(255, 255, 255, 0.05); border-radius: 50%; }
        .left-panel::before { width: 300px; height: 300px; top: -100px; left: -100px; }
        .left-panel::after { width: 400px; height: 400px; bottom: -150px; right: -100px; }
        .chef-icon { width: 250px; height: auto; z-index: 1; }
        
        /* Panel derecho claro */
        .right-panel { 
            width: 60%; 
            padding: 40px 60px; 
            background-color: #f2f2f2; 
            overflow-y: auto; 
        }

        h2 { font-size: 28px; color: #000; margin-bottom: 20px; }

        form { width: 100%; max-width: 600px; }

        fieldset {
            border: 1px solid #ccc;
            padding: 20px;
            margin-bottom: 25px;
            background-color: #fff; /* Fondo blanco para las cajas */
            border-radius: 4px;
        }

        legend {
            font-size: 15px;
            color: #000;
            padding: 0 8px;
            font-weight: bold;
        }

        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 13px; color: #000; margin-bottom: 5px; }
        
        .form-group input, 
        .form-group select {
            width: 100%;
            padding: 9px;
            border: 1px solid #ccc;
            border-radius: 3px;
            font-size: 14px;
            outline: none;
            background-color: #fff;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--color-oscuro);
        }

        .w-30 { width: 35% !important; }
        .w-100 { width: 100% !important; }

        .grid-2-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .btn-submit { 
            display: inline-block;
            width: 100%; 
            background-color: var(--color-oscuro); 
            color: #ffffff; 
            border: none; 
            padding: 14px; 
            font-size: 16px; 
            font-weight: bold; 
            cursor: pointer; 
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s ease; 
        }
        
        .btn-submit:hover { background-color: rgb(25, 35, 60); }
        
        /* PIE DE PÁGINA CORREGIDO - IGUAL QUE OLVIDE.PHP */
        .footer-text { 
            width: 100%; 
            padding: 15px; 
            font-size: 12px; 
            color: #ffffff; /* Texto en blanco para contraste */
            text-align: center; 
            background-color: var(--color-oscuro); /* Mismo color oscuro que la imagen */
        }
        
        @media (max-width: 768px) { 
            .container { flex-direction: column; } 
            .left-panel { width: 100%; padding: 40px; height: 250px; } 
            .right-panel { width: 100%; padding: 30px 20px; } 
            .w-30 { width: 100% !important; }
            .grid-2-col { grid-template-columns: 1fr; gap: 0; }
        }
    </style>
</head>
<body>

    <div class="container">
        
        <div class="left-panel">
            <svg class="chef-icon" viewBox="0 0 100 100" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M25 45 C10 45, 10 25, 25 25 C30 10, 50 10, 60 20 C70 10, 90 15, 85 35 C95 40, 90 55, 75 50" />
                <path d="M30 45 L30 55 L70 55 L70 45" />
                <path d="M40 45 L40 55 M50 45 L50 55 M60 45 L60 55" />
                <path d="M20 70 L80 70" />
                <path d="M25 70 L25 90 C25 95, 30 95, 30 95 L70 95 C70 95, 75 95, 75 90 L75 70" />
                <path d="M15 75 L25 75 M75 75 L85 75" />
                <path d="M45 65 C45 60, 55 60, 55 65" />
                <path d="M25 70 C35 60, 65 60, 75 70" />
                <path d="M75 55 L85 20 M85 20 L95 20 L85 55" />
                <path d="M75 55 C70 65, 80 75, 90 65 Z" />
            </svg>
        </div>

        <div class="right-panel">
            <h2>Crear Cuenta:</h2>
            
            <?php echo $mensaje; ?>

            <form method="POST" action="">
                
                <fieldset>
                    <legend>Datos personales:</legend>

                    <div class="form-group">
                        <label>Número de Control:</label>
                        <input type="number" name="num_control" class="w-30" required>
                    </div>

                    <div class="form-group">
                        <label>Nombre:</label>
                        <input type="text" name="nombre" class="w-100" required>
                    </div>

                    <div class="form-group">
                        <label>Apellido Paterno:</label>
                        <input type="text" name="ap_paterno" class="w-100" required>
                    </div>

                    <div class="form-group">
                        <label>Apellido Materno:</label>
                        <input type="text" name="ap_materno" class="w-100" required>
                    </div>

                    <div class="grid-2-col">
                        <div class="form-group">
                            <label>Semestre:</label>
                            <select name="semestre" required>
                                <option value="" disabled selected></option>
                                <?php for($i=1; $i<=9; $i++) echo "<option value='$i'>$i</option>"; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Grupo:</label>
                            <select name="grupo" required>
                                <option value="" disabled selected></option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                            </select>
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Datos de acceso:</legend>
                    
                    <div class="grid-2-col">
                        <div class="form-group">
                            <label>Usuario:</label>
                            <input type="text" name="nuevo_usuario" required>
                        </div>
                        <div class="form-group">
                            <label>Contraseña:</label>
                            <input type="password" name="nueva_contrasena" required>
                        </div>
                    </div>
                </fieldset>

                <button type="submit" class="btn-submit">Crear cuenta</button>

                <div style="text-align: center; margin-top: 15px;">
                    <a href="login.php" style="color: #666; font-size: 14px; text-decoration: underline;">Volver al inicio de sesión</a>
                </div>

            </form>
        </div>

    </div>

    <div class="footer-text">© 2026 Gastrobase (By Órbita)</div>

</body>
</html>