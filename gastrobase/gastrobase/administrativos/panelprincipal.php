<?php
require_once '../controllers/AdminController.php';
require_once 'conexion.php'; 

session_start();
if (!isset($_SESSION['id_admin'])) {
    header("Location: ../login.php");
    exit();
}

$adminController = new AdminController();
$stats = $adminController->getDashboardStats();

$totalUtensilios = $stats['totalUtensilios'];
$prestamosActivos = $stats['prestamosActivos'];
$totalAlumnos = $stats['totalAlumnos'];
$solicitudesPendientes = $stats['solicitudesPendientes'];

// Consultas para los recuadros de inventario
$disponibles_res = $conexion->query("SELECT SUM(Cantidad_Dispo) as t FROM Utensilios");
$disponibles = $disponibles_res->fetch_assoc()['t'] ?? 0;

$no_devueltos_res = $conexion->query("SELECT SUM(d.Cantidad) as t FROM Detalles_Prestamo d JOIN Prestamos p ON d.id_Prestamo = p.ID_Prestamo WHERE p.Estado = 'No devuelto'");
$no_devueltos = $no_devueltos_res->fetch_assoc()['t'] ?? 0;

include 'includes/header.php';
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

<?php include 'includes/navbar.php'; ?>

<div class="d-flex flex-grow-1 overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 overflow-auto bg-light">
        <div class="mb-4 border-bottom pb-2">
            <h2 class="fs-3 fw-bold text-dark mb-1">Panel principal</h2>
            <p class="text-muted mb-0 fs-6">Resumen del sistema de préstamos (Haz clic en las tarjetas con el ícono PDF para generar reportes)</p>
        </div>

        <div class="row g-4">
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card shadow-sm h-100 border-0 rounded btn-outline-light text-start p-0" onclick="exportarPDFUtensilios('Total')" style="cursor: pointer;">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fw-semibold fs-6">Total Utensilios</span>
                            <i class="fa-solid fa-utensils fs-5 text-secondary"></i>
                        </div>
                        <h3 class="card-title fs-2 fw-bold text-dark mb-auto"><?php echo $totalUtensilios; ?></h3>
                        <div class="mt-3 text-primary small"><i class="fa-solid fa-file-pdf me-1"></i> Generar Reporte</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <div class="card shadow-sm h-100 border-0 rounded">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fw-semibold fs-6">Préstamos Activos</span>
                            <i class="fa-solid fa-file-invoice fs-5 text-primary"></i>
                        </div>
                        <h3 class="card-title fs-2 fw-bold text-primary mb-auto"><?php echo $prestamosActivos; ?></h3>
                        <div class="mt-3 text-muted small">En curso</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <div class="card shadow-sm h-100 border-0 rounded">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fw-semibold fs-6">Total Alumnos</span>
                            <i class="fa-regular fa-user fs-5 text-secondary"></i>
                        </div>
                        <h3 class="card-title fs-2 fw-bold text-dark mb-auto"><?php echo $totalAlumnos; ?></h3>
                        <div class="mt-3 text-muted small">Registrados</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <div class="card shadow-sm h-100 border-0 rounded">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fw-semibold fs-6">Solicitudes Pendientes</span>
                            <i class="fa-solid fa-circle-exclamation fs-5 text-warning"></i>
                        </div>
                        <h3 class="card-title fs-2 fw-bold text-warning mb-auto"><?php echo $solicitudesPendientes; ?></h3>
                        <div class="mt-3 text-muted small">Requieren atención</div>
                    </div>
                </div>
            </div>
        </div>

        <h4 class="fs-5 fw-bold text-dark mt-5 mb-3">Reportes de Inventario Físico</h4>
        <div class="row g-4">
            
            <div class="col-12 col-md-4">
                <div class="card shadow-sm h-100 border-0 rounded" onclick="exportarPDFUtensilios('Disponibles')" style="cursor: pointer; border-bottom: 4px solid #198754 !important;">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fw-semibold fs-6">Utensilios Disponibles</span>
                            <i class="fa-solid fa-check-circle fs-5 text-success"></i>
                        </div>
                        <h3 class="card-title fs-2 fw-bold text-success mb-auto"><?php echo $disponibles; ?></h3>
                        <div class="mt-3 text-success small"><i class="fa-solid fa-file-pdf me-1"></i> Generar Reporte</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card shadow-sm h-100 border-0 rounded" style="border-bottom: 4px solid #0d6efd !important;">
                    <div class="card-body d-flex flex-column text-muted">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-semibold fs-6">Utensilios Ocupados</span>
                            <i class="fa-solid fa-hand-holding-hand fs-5 text-primary opacity-50"></i>
                        </div>
                        <h3 class="card-title fs-2 fw-bold mb-auto"><?php echo ($totalUtensilios - $disponibles - $no_devueltos); ?></h3>
                        <div class="mt-3 small">En manos de alumnos (a tiempo)</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card shadow-sm h-100 border-0 rounded" onclick="exportarPDFNoDevueltos()" style="cursor: pointer; border-bottom: 4px solid #dc3545 !important;">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fw-semibold fs-6">Utensilios No Devueltos</span>
                            <i class="fa-solid fa-triangle-exclamation fs-5 text-danger"></i>
                        </div>
                        <h3 class="card-title fs-2 fw-bold text-danger mb-auto"><?php echo $no_devueltos; ?></h3>
                        <div class="mt-3 text-danger small"><i class="fa-solid fa-file-pdf me-1"></i> Generar Reporte Crítico</div>
                    </div>
                </div>
            </div>

        </div>

        <div style="display: none;">
            <table id="tablaTotalUtensilios">
                <thead><tr><th>ID</th><th>Utensilio</th><th>Total</th><th>Disponible</th></tr></thead>
                <tbody>
                    <?php
                    $u_res = $conexion->query("SELECT * FROM Utensilios");
                    while($u = $u_res->fetch_assoc()) {
                        echo "<tr><td>{$u['ID_Utensilio']}</td><td>{$u['Nombre']}</td><td>{$u['Cantidad_Total']}</td><td>{$u['Cantidad_Dispo']}</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <table id="tablaDisponibles">
                <thead><tr><th>ID</th><th>Utensilio</th><th>Cantidad Disponible</th></tr></thead>
                <tbody>
                    <?php
                    $d_res = $conexion->query("SELECT * FROM Utensilios WHERE Cantidad_Dispo > 0");
                    while($d = $d_res->fetch_assoc()) {
                        echo "<tr><td>{$d['ID_Utensilio']}</td><td>{$d['Nombre']}</td><td>{$d['Cantidad_Dispo']}</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <table id="tablaNoDevueltos">
                <thead><tr><th>Estudiante</th><th>Utensilio</th><th>Cant.</th><th>Fecha Solicitud</th><th>Fecha Límite</th></tr></thead>
                <tbody>
                    <?php
                    $nd_res = $conexion->query("
                        SELECT a.Nombre, a.Apellido_Paterno, u.Nombre as Ut, d.Cantidad, p.Fecha_Prestamo, p.Fecha_Devolucion 
                        FROM Prestamos p
                        JOIN Alumnos a ON p.id_Alumno = a.ID_Alumno
                        JOIN Detalles_Prestamo d ON p.ID_Prestamo = d.id_Prestamo
                        JOIN Utensilios u ON d.id_Utensilio = u.ID_Utensilio
                        WHERE p.Estado = 'No devuelto'
                    ");
                    while($nd = $nd_res->fetch_assoc()) {
                        $nombre = $nd['Nombre'] . " " . $nd['Apellido_Paterno'];
                        echo "<tr><td>$nombre</td><td>{$nd['Ut']}</td><td>{$nd['Cantidad']}</td><td>".date('d/m/Y', strtotime($nd['Fecha_Prestamo']))."</td><td>".date('d/m/Y', strtotime($nd['Fecha_Devolucion']))."</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<script>
    const { jsPDF } = window.jspdf;

    function exportarPDFUtensilios(tipo) {
        const doc = new jsPDF();
        const tablaId = (tipo === 'Total') ? '#tablaTotalUtensilios' : '#tablaDisponibles';
        const titulo = (tipo === 'Total') ? "Reporte General de Inventario" : "Reporte de Utensilios Disponibles";
        
        doc.setFontSize(16);
        doc.text(titulo, 14, 15);
        doc.setFontSize(10);
        doc.text("Generado el: " + new Date().toLocaleDateString(), 14, 22);

        doc.autoTable({
            html: tablaId,
            startY: 28,
            headStyles: { fillColor: [37, 99, 235] } // Azul
        });
        window.open(doc.output('bloburl'), '_blank');
    }

    function exportarPDFNoDevueltos() {
        const doc = new jsPDF();
        doc.setFontSize(16);
        doc.setTextColor(220, 53, 69); // Rojo
        doc.text("REPORTE CRITICO: UTENSILIOS NO DEVUELTOS", 14, 15);
        
        doc.setFontSize(10);
        doc.setTextColor(100);
        doc.text("Este reporte contiene alumnos con fechas de devolucion vencidas.", 14, 22);

        doc.autoTable({
            html: '#tablaNoDevueltos',
            startY: 30,
            headStyles: { fillColor: [220, 53, 69] }, // Cabezal Rojo
            styles: { fontSize: 9 }
        });
        window.open(doc.output('bloburl'), '_blank');
    }
</script>

<?php include 'includes/footer.php'; ?>