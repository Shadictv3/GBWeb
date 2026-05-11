<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GastroBase - Recuperar Contraseña</title>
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
        
        /* Panel derecho claro centrado */
        .right-panel { 
            width: 60%; 
            padding: 40px 60px; 
            background-color: #f2f2f2; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            align-items: center; 
        }
        
        /* Contenedor del mensaje */
        .message-wrapper { width: 100%; max-width: 500px; text-align: center; }
        
        h2 { font-size: 28px; color: #000; margin-bottom: 30px; }
        
        .message-box { 
            border: 1px solid #ccc; 
            padding: 40px 30px; 
            margin-bottom: 35px; 
            background-color: #fff; 
            border-radius: 4px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }
        
        .message-box p { font-size: 18px; color: #333; line-height: 1.6; }
        
        .btn-submit { 
            display: inline-block;
            width: 100%; 
            max-width: 250px;
            background-color: var(--color-oscuro); 
            color: #ffffff; 
            border: none; 
            padding: 12px; 
            font-size: 16px; 
            font-weight: bold; 
            cursor: pointer; 
            text-decoration: none;
            border-radius: 2px;
            transition: background-color 0.3s ease; 
        }
        
        .btn-submit:hover { background-color: rgb(25, 35, 60); }
        
        /* PIE DE PÁGINA CORREGIDO */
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
            <div class="message-wrapper">
                <h2>Recuperar Contraseña</h2>
                
                <div class="message-box">
                    <p>Para recuperar tu clave de acceso acude al <strong>Departamento de Control Escolar</strong>.</p>
                </div>

                <a href="login.php" class="btn-submit">Regresar</a>
            </div>
        </div>

    </div>

    <div class="footer-text">© 2026 Gastrobase (By Órbita)</div>

</body>
</html>