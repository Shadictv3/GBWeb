<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
    header("Location: ../login.php");
    exit();
}

include 'conexion.php';
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $cargo = $_POST['cargo'];
    $usuario = $_POST['usuario'];
    $pass = $_POST['pass'];
    
    $stmt = $conexion->prepare("INSERT INTO Administrativos (Nombre, Apellido, Cargo, Usuario, Credenciales) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nombre, $apellidos, $cargo, $usuario, $pass);
    
    if ($stmt->execute()) {
        $mensaje = "<div class='alert alert-success py-2 px-3 mb-4'>Administrativo registrado con éxito.</div>";
    } else {
        $mensaje = "<div class='alert alert-danger py-2 px-3 mb-4'>Error: " . $conexion->error . "</div>";
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="d-flex flex-grow-1 overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 overflow-auto bg-light">
        <div class="d-flex align-items-center mb-4 border-bottom pb-2">
            <a href="gestionar_administrativos.php" class="btn btn-outline-secondary me-3"><i class="fa-solid fa-angle-left"></i></a>
            <h2 class="fs-3 fw-bold text-dark mb-0">Registrar Nuevo Administrativo</h2>
        </div>
        
        <p class="text-muted mb-4 fs-6 ms-2">Completa la información requerida</p>
        
        <?php echo $mensaje; ?>

        <div class="card shadow-sm border-0 p-4 mx-auto" style="max-width: 600px;">
            <form action="" method="POST">
                <div class="mb-3 row align-items-center">
                    <label class="col-sm-3 col-form-label">Nombre:</label>
                    <div class="col-sm-9">
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3 row align-items-center">
                    <label class="col-sm-3 col-form-label">Apellidos:</label>
                    <div class="col-sm-9">
                        <input type="text" name="apellidos" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3 row align-items-center">
                    <label class="col-sm-3 col-form-label">Cargo:</label>
                    <div class="col-sm-9">
                        <input type="text" name="cargo" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3 row align-items-center">
                    <label class="col-sm-3 col-form-label">Usuario:</label>
                    <div class="col-sm-9">
                        <input type="text" name="usuario" class="form-control" required>
                    </div>
                </div>
                <div class="mb-4 row align-items-center">
                    <label class="col-sm-3 col-form-label">Contraseña:</label>
                    <div class="col-sm-9">
                        <input type="password" name="pass" class="form-control" required>
                    </div>
                </div>
                <div class="d-flex gap-3 justify-content-end">
                    <button type="reset" class="btn btn-outline-secondary">Resetear</button>
                    <button type="submit" class="btn btn-primary fw-bold">Registrar</button>
                </div>
            </form>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>