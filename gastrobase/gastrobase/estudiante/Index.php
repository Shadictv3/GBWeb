<?php
require_once '../controllers/EstudianteController.php';
require_once '../administrativos/conexion.php'; 

session_start();
if (!isset($_SESSION['id_alumno'])) {
    header("Location: ../login.php");
    exit();
}

$id_alumno = $_SESSION['id_alumno'];

// --- LÓGICA AUTOMÁTICA DE VENCIMIENTO ---
// Verifica si hay préstamos "Aceptados" cuya fecha límite ya pasó y los marca como "No devuelto" automáticamente.
$conexion->query("UPDATE Prestamos SET Estado = 'No devuelto' WHERE id_Alumno = $id_alumno AND Estado = 'Aceptado' AND Fecha_Devolucion < CURDATE()");


$estudianteController = new EstudianteController();
$alumno = $estudianteController->getAlumnoData($id_alumno);

// ======================================================================================
// LÓGICA DE ESTADOS Y ADEUDOS 
// ======================================================================================

// 1. Verificar el Estado General del Alumno (Si tiene algún trámite pendiente, aceptado o atrasado)
$query_estado = $conexion->query("SELECT COUNT(*) as total FROM Prestamos WHERE id_Alumno = $id_alumno AND Estado IN ('Pendiente', 'Aceptado', 'No devuelto')");
$prestamos_activos = $query_estado->fetch_assoc()['total'] ?? 0;

$tiene_pendientes = ($prestamos_activos > 0);
$estado_texto = $tiene_pendientes ? "Pendientes" : "Al día";
$color_estado = $tiene_pendientes ? "warning" : "success";

// 2. Contar cuántos UTENSILIOS FÍSICOS tiene vencidos (Exclusivamente estado 'No devuelto')
$query_adeudos = $conexion->query("
    SELECT SUM(d.Cantidad) as total_adeuda 
    FROM Detalles_Prestamo d 
    JOIN Prestamos p ON d.id_Prestamo = p.ID_Prestamo 
    WHERE p.id_Alumno = $id_alumno AND p.Estado = 'No devuelto'
");
$utensilios_adeudados = $query_adeudos->fetch_assoc()['total_adeuda'] ?? 0;

// 3. LÓGICA DE NOTIFICACIÓN TEMPORAL: Solo cuenta los que NO han sido vistos (Visto = 0)
$query_notif = $conexion->query("SELECT COUNT(*) as total FROM Prestamos WHERE id_Alumno = $id_alumno AND Estado IN ('Aceptado', 'Rechazado') AND Visto = 0");
$notificaciones = $query_notif->fetch_assoc()['total'] ?? 0;

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="d-flex flex-grow-1 overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 overflow-auto bg-light">
        <div class="mb-4">
            <h1 class="fs-2 fw-bold text-dark mb-1">Bienvenido, <?php echo $alumno['Nombre'] . " " . $alumno['Apellido_Paterno']; ?></h1>
            <p class="text-muted fs-6 mb-0">
                <span class="me-3"><i class="fa-solid fa-graduation-cap me-1"></i>Semestre: <?php echo $alumno['Semestre']; ?></span>
                <span><i class="fa-solid fa-users me-1"></i>Grupo: <?php echo $alumno['Grupo']; ?></span>
            </p>
        </div>

        <div class="row g-4">
            
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded bg-white h-100 py-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted fw-semibold mb-1 fs-6 text-uppercase">ID del Alumno</p>
                            <h2 class="fs-3 fw-bold text-dark mb-0"><?php echo $alumno['ID_Alumno']; ?></h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-id-card fs-4 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded bg-white h-100 py-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted fw-semibold mb-1 fs-6 text-uppercase">Préstamos Activos</p>
                            <h2 class="fs-3 fw-bold text-dark mb-0"><?php echo $prestamos_activos; ?></h2>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-box-open fs-4 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded bg-white h-100 py-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted fw-semibold mb-1 fs-6 text-uppercase">Estado</p>
                            <h2 class="fs-3 fw-bold text-<?php echo $color_estado; ?> mb-0"><?php echo $estado_texto; ?></h2>
                        </div>
                        <div class="bg-<?php echo $color_estado; ?> bg-opacity-10 p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-clipboard-check fs-4 text-<?php echo $color_estado; ?>"></i>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($utensilios_adeudados > 0): ?>
            <div class="col-12 mt-4">
                <div class="card border-0 shadow-sm rounded bg-white py-3" style="border-left: 5px solid #dc3545 !important;">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-danger fw-bold mb-1 fs-6 text-uppercase"><i class="fa-solid fa-triangle-exclamation me-2"></i>Aviso Importante</p>
                            <h2 class="fs-4 fw-bold text-dark mb-0">Tienes <?php echo $utensilios_adeudados; ?> utensilio(s) sin devolver</h2>
                            <p class="text-muted small mb-0 mt-1">Acude al departamento a entregarlos para mantener tu estado "Al día".</p>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fa-solid fa-utensils fs-5 text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($notificaciones > 0): ?>
            <div class="col-12 <?php echo ($utensilios_adeudados > 0) ? 'mt-3' : 'mt-4'; ?>">
                <a href="historial.php" class="text-decoration-none">
                    <div class="card border-0 shadow-sm rounded bg-white py-3" style="border-left: 5px solid #0d6efd !important; transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 .125rem .25rem rgba(0,0,0,.075)';">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-primary fw-bold mb-1 fs-6 text-uppercase"><i class="fa-solid fa-bell me-2"></i>Notificación</p>
                                <h2 class="fs-4 fw-bold text-dark mb-0">Hay cambios en <?php echo $notificaciones; ?> de tus solicitudes</h2>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fa-solid fa-arrow-right fs-5 text-primary"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endif; ?>

        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>