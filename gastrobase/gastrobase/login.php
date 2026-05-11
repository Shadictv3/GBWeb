<?php
require_once 'controllers/AuthController.php';

session_start();

// Validar si ya hay una sesión activa para redirigirlo automáticamente
if (isset($_SESSION['id_admin'])) {
    header("Location: administrativos/panelprincipal.php");
    exit();
} else if (isset($_SESSION['id_alumno'])) {
    header("Location: estudiante/index.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    $authController = new AuthController();
    $result = $authController->login($usuario, $contrasena);

    if ($result['success']) {
        if ($result['rol'] == 'admin') {
            header("Location: administrativos/panelprincipal.php");
            exit();
        } else {
            header("Location: estudiante/index.php");
            exit();
        }
    } else {
        $error = $result['error'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GastroBase - Inicio de Sesión</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
</head>

<body class="d-flex flex-column align-items-center vh-100 bg-light">

    <header class="w-100 bg-white mb-4 shadow-sm text-center overflow-hidden">
        <img src="https://i.postimg.cc/NjRg7MLd/Screenshot-2026-03-09-16-39-45-07-a1b1bbe5f63d5b96c1a0f87c197ebfae.jpg"
            alt="Cabecera Tecnológico" class="img-fluid" style="max-height: 150px; object-fit: cover; width: 100%;">
    </header>

    <h2 class="text-dark fs-4 mb-4 text-center">GastroBase (By Órbita)</h2>

    <main class="card shadow-sm p-4 w-100" style="max-width: 400px; border-radius: 12px;">
        <div class="text-center mb-4">
            <svg class="text-dark" viewBox="0 0 24 24" fill="currentColor" width="90" height="90" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 6C13.93 6 15.5 7.57 15.5 9.5C15.5 11.43 13.93 13 12 13C10.07 13 8.5 11.43 8.5 9.5C8.5 7.57 10.07 6 12 6ZM12 20C9.97 20 7.57 19.18 5.86 17.12C7.55 15.8 9.68 15 12 15C14.32 15 16.45 15.8 18.14 17.12C16.43 19.18 14.03 20 12 20Z"></path>
            </svg>
        </div>

        <?php if ($error != "") {
            echo "<div class='alert alert-danger py-2 px-3 text-center fs-6 mb-3' role='alert'>$error</div>";
        } ?>

        <form method="POST" action="">
            <div class="row align-items-center mb-3">
                <label for="usuario" class="col-sm-4 col-form-label fw-bold text-dark fs-6">Usuario:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" id="usuario" name="usuario" required>
                </div>
            </div>

            <div class="row align-items-center mb-4">
                <label for="contrasena" class="col-sm-4 col-form-label fw-bold text-dark fs-6">Contraseña:</label>
                <div class="col-sm-8">
                    <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                </div>
            </div>

            <div class="d-grid mb-4 mt-2">
                <button type="submit" class="btn btn-custom-primary fw-bold">Iniciar Sesión</button>
            </div>

            <div class="text-center small">
                <div><a href="olvide.php" class="text-primary text-decoration-underline">Olvide mi contraseña</a></div>
                <div class="my-1 text-muted">o</div>
                <div><a href="registro.php" class="text-primary text-decoration-underline">Sign up</a></div>
            </div>
        </form>
    </main>

    <div class="mt-auto mb-4 small text-muted text-center">© 2026 Gastrobase (By Órbita)</div>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>