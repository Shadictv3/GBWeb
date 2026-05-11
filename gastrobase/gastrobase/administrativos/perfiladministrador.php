<?php
session_start();

// Validar que el usuario haya iniciado sesión como admin
if (!isset($_SESSION['id_admin'])) {
    header("Location: ../login.php"); // Expulsarlo si no hay sesión
    exit();
}

include 'conexion.php';

// Ahora toma el ID real de la sesión que se creó en login.php
$id_admin_logueado = $_SESSION['id_admin']; 
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_actualizar'])) {
    $nuevo_usuario = $_POST['usuario'];
    $nueva_pass = $_POST['pass'];
    
    $stmt = $conexion->prepare("UPDATE Administrativos SET Usuario = ?, Credenciales = ? WHERE ID_Admin = ?");
    $stmt->bind_param("ssi", $nuevo_usuario, $nueva_pass, $id_admin_logueado);
    
    if ($stmt->execute()) {
        $mensaje = "<div class='alert alert-success py-2 px-3 mb-4'>¡Tus credenciales se han actualizado correctamente!</div>";
    } else {
        $mensaje = "<div class='alert alert-danger py-2 px-3 mb-4'>Error al actualizar: " . $conexion->error . "</div>";
    }
    $stmt->close();
}

$query = "SELECT * FROM Administrativos WHERE ID_Admin = $id_admin_logueado";
$admin = $conexion->query($query)->fetch_assoc();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="d-flex flex-grow-1 overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 overflow-auto bg-light">
        <div class="mb-4 border-bottom pb-2">
            <h2 class="fs-3 fw-bold text-dark mb-1">Mi perfil:</h2>
            <p class="text-muted mb-0 fs-6">ID: <?php echo $admin['ID_Admin']; ?></p>
        </div>
        
        <?php echo $mensaje; ?>

        <div class="card shadow-sm border-0 mb-4 p-4 mx-auto" style="max-width: 700px;">
            <h5 class="card-title text-muted mb-3 fs-6 text-uppercase fw-bold border-bottom pb-2">Información personal (No editable)</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label text-dark fw-semibold mb-1">Nombre:</label>
                    <input type="text" class="form-control bg-secondary bg-opacity-10 text-muted" value="<?php echo $admin['Nombre']; ?>" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-dark fw-semibold mb-1">Apellidos:</label>
                    <input type="text" class="form-control bg-secondary bg-opacity-10 text-muted" value="<?php echo $admin['Apellido']; ?>" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-dark fw-semibold mb-1">Cargo:</label>
                    <input type="text" class="form-control bg-secondary bg-opacity-10 text-muted" value="<?php echo $admin['Cargo']; ?>" readonly>
                </div>
            </div>

            <form action="" method="POST">
                <h5 class="card-title text-muted mb-3 fs-6 text-uppercase fw-bold border-bottom pb-2">Credenciales de acceso (Editables)</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label text-dark fw-semibold mb-1">Usuario:</label>
                        <input type="text" name="usuario" class="form-control" value="<?php echo $admin['Usuario']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-dark fw-semibold mb-1">Contraseña:</label>
                        <input type="password" name="pass" class="form-control" value="<?php echo $admin['Credenciales']; ?>" required>
                    </div>
                </div>
                
                <div class="text-end">
                    <button type="submit" name="btn_actualizar" class="btn btn-primary fw-bold px-4">Actualizar</button>
                </div>
            </form>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>