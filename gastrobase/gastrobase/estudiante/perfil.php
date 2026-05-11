<?php
session_start();
if (!isset($_SESSION['id_alumno'])) {
    header("Location: ../login.php");
    exit();
}
require_once '../administrativos/conexion.php';

$id_alumno = $_SESSION['id_alumno'];
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_actualizar'])) {
    $nombre = $_POST['nombre'];
    $apP = $_POST['apellidoP'];
    $apM = $_POST['apellidoM'];
    $semestre = (int)$_POST['semestre'];
    $grupo = $_POST['grupo'];
    $usuario = $_POST['usuario'];
    $pass = $_POST['contrasena'];

    $stmt = $conexion->prepare("UPDATE Alumnos SET Nombre=?, Apellido_Paterno=?, Apellido_Materno=?, Semestre=?, Grupo=?, Usuario=?, Credenciales=? WHERE ID_Alumno=?");
    $stmt->bind_param("sssisssi", $nombre, $apP, $apM, $semestre, $grupo, $usuario, $pass, $id_alumno);

    if ($stmt->execute()) {
        $mensaje = "<div class='alert alert-success py-2 px-3 mb-4'>Perfil actualizado correctamente.</div>";
    } else {
        $mensaje = "<div class='alert alert-danger py-2 px-3 mb-4'>Error al actualizar: " . $conexion->error . "</div>";
    }
    $stmt->close();
}

// Cargar datos frescos después de actualizar
$alumno = $conexion->query("SELECT * FROM Alumnos WHERE ID_Alumno = $id_alumno")->fetch_assoc();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="d-flex flex-grow-1 overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 overflow-auto bg-light">
        <div class="mb-4 border-bottom pb-2">
            <h1 class="fs-3 fw-bold text-dark mb-1">Mi perfil:</h1>
        </div>

        <?php echo $mensaje; ?>

        <form method="POST" action="">
            <div class="card shadow-sm border-0 mb-4 mx-auto p-4" style="max-width: 800px;">
                <h5 class="card-title text-muted mb-3 fs-6 text-uppercase fw-bold border-bottom pb-2">Información personal</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label text-dark fw-semibold mb-1">Nombre:</label>
                        <input type="text" class="form-control" name="nombre" value="<?php echo $alumno['Nombre']; ?>" required />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-dark fw-semibold mb-1">Apellido paterno:</label>
                        <input type="text" class="form-control" name="apellidoP" value="<?php echo $alumno['Apellido_Paterno']; ?>" required />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-dark fw-semibold mb-1">Apellido materno:</label>
                        <input type="text" class="form-control" name="apellidoM" value="<?php echo $alumno['Apellido_Materno']; ?>" required />
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-dark fw-semibold mb-1">Semestre:</label>
                        <select class="form-select" name="semestre" required>
                            <?php
                            for ($i = 1; $i <= 9; $i++) {
                                $sel = ($alumno['Semestre'] == $i) ? "selected" : "";
                                echo "<option value='$i' $sel>$i</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-dark fw-semibold mb-1">Grupo:</label>
                        <select class="form-select" name="grupo" required>
                            <?php
                            $grupos = ['A', 'B', 'C', 'D'];
                            foreach ($grupos as $g) {
                                $sel = ($alumno['Grupo'] == $g) ? "selected" : "";
                                echo "<option value='$g' $sel>$g</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <h5 class="card-title text-muted mb-3 fs-6 text-uppercase fw-bold border-bottom pb-2">Credenciales de acceso</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label text-dark fw-semibold mb-1">Usuario:</label>
                        <input type="text" class="form-control" name="usuario" value="<?php echo $alumno['Usuario']; ?>" required />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-dark fw-semibold mb-1">Contraseña:</label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="contrasena" id="contrasena" value="<?php echo $alumno['Credenciales']; ?>" required />
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()" title="Mostrar/ocultar contraseña">
                                <i class="fa-solid fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" name="btn_actualizar" class="btn btn-primary fw-bold px-4 py-2">Actualizar Perfil</button>
                </div>
            </div>
        </form>
    </main>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    function togglePassword() {
        const input = document.getElementById('contrasena');
        const icon = document.getElementById('eyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>