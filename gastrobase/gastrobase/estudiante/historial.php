<?php
session_start();
if (!isset($_SESSION['id_alumno'])) {
    header("Location: ../login.php");
    exit();
}
require_once '../administrativos/conexion.php';

$id_alumno = $_SESSION['id_alumno'];

// =========================================================================
// ¡MAGIA DE LA NOTIFICACIÓN! 
// Al entrar al historial, marcamos como "Vistas" (1) todas las solicitudes procesadas.
// Así, el contador del index.php regresará a 0.
$conexion->query("UPDATE Prestamos SET Visto = 1 WHERE id_Alumno = $id_alumno AND Estado IN ('Aceptado', 'Rechazado') AND Visto = 0");
// =========================================================================

$query = "SELECT p.ID_Prestamo, p.Fecha_Prestamo, p.Fecha_Devolucion, p.Estado,
                 ad.Nombre as AdminNom, ad.Apellido as AdminApe,
                 a.Nombre as AlumNom, a.Apellido_Paterno as AlumApe
          FROM Prestamos p
          JOIN Alumnos a ON p.id_Alumno = a.ID_Alumno
          LEFT JOIN Administrativos ad ON p.id_Admin = ad.ID_Admin
          WHERE p.id_Alumno = $id_alumno ORDER BY p.ID_Prestamo DESC";
$res = $conexion->query($query);
$prestamos_array = [];

while ($row = $res->fetch_assoc()) {
    $id_prestamo = $row['ID_Prestamo'];
    // Buscar los utensilios para este préstamo
    $q_det = "SELECT d.Cantidad, u.Nombre FROM Detalles_Prestamo d JOIN Utensilios u ON d.id_Utensilio = u.ID_Utensilio WHERE d.id_Prestamo = $id_prestamo";
    $res_det = $conexion->query($q_det);
    $utensilios_list = [];
    while ($det = $res_det->fetch_assoc()) {
        $utensilios_list[] = $det['Nombre'] . " x" . $det['Cantidad'];
    }

    $aprobador = $row['AdminNom'] ? $row['AdminNom'] . ' ' . $row['AdminApe'] : '';

    $prestamos_array[] = [
        'id' => $row['ID_Prestamo'],
        'nombre' => $row['AlumNom'] . ' ' . $row['AlumApe'],
        'fechaPrestamo' => date('d/m/Y', strtotime($row['Fecha_Prestamo'])),
        'fechaDevolucion' => date('d/m/Y', strtotime($row['Fecha_Devolucion'])),
        'aprobador' => $aprobador,
        'estado' => $row['Estado'],
        'utensilios' => $utensilios_list
    ];
}
// Convertir el arreglo PHP a JSON para Javascript
$json_prestamos = json_encode($prestamos_array);
?>
<?php
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="d-flex flex-grow-1 overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 overflow-auto bg-light">
        <div class="mb-4 border-bottom pb-2">
            <h1 class="fs-3 fw-bold text-dark mb-1">Historial préstamos:</h1>
            <p class="text-muted mb-0 fs-6">Revisa todos tus préstamos anteriores y actuales</p>
        </div>

        <div class="table-responsive bg-white shadow-sm border rounded p-0 mb-4">
            <table class="table table-hover align-middle mb-0" id="histTable">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 40px;"></th>
                        <th>ID</th>
                        <th>Nombre Completo</th>
                        <th>F. Préstamo</th>
                        <th>F. Devolución</th>
                        <th>Aprobador</th>
                        <th>Estado</th>
                        <th class="text-center" style="width: 60px;">Acción</th>
                    </tr>
                </thead>
                <tbody id="histBody"></tbody>
            </table>
        </div>
    </main>
</div>

<div class="modal fade" id="detalleModal" tabindex="-1" aria-labelledby="detalleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="detalleModalLabel">Detalle del Préstamo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="modalBody">
                </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    // AQUÍ INYECTAMOS EL JSON DE PHP DIRECTAMENTE A JAVASCRIPT
    const prestamos = <?php echo $json_prestamos; ?>;
    let selectedRow = null;

    function renderTabla() {
        const tbody = document.getElementById('histBody');
        if (prestamos.length === 0) {
            tbody.innerHTML = "<tr><td colspan='8' class='text-center text-muted py-4'>No hay historial de préstamos.</td></tr>";
            return;
        }
        tbody.innerHTML = prestamos.map((p, i) => {
            let badgeClass = 'bg-secondary';
            if (p.estado.toLowerCase() === 'pendiente') badgeClass = 'bg-warning text-dark';
            else if (p.estado.toLowerCase() === 'aceptado') badgeClass = 'bg-success';
            else if (p.estado.toLowerCase() === 'rechazado') badgeClass = 'bg-danger';

            return `
            <tr class="cursor-pointer ${i === 0 ? 'table-active' : ''}" data-index="${i}" onclick="seleccionarFila(${i})">
                <td class="text-center col-arrow">${i === 0 ? '<i class="fa-solid fa-caret-right text-primary"></i>' : ''}</td>
                <td>${p.id}</td>
                <td>${p.nombre}</td>
                <td>${p.fechaPrestamo}</td>
                <td>${p.fechaDevolucion}</td>
                <td>${p.aprobador}</td>
                <td><span class="badge ${badgeClass}">${p.estado}</span></td>
                <td class="text-center">
                    <button class="btn btn-sm btn-link text-primary p-0" onclick="verDetalle(event, ${i})" title="Ver detalle">
                        <i class="fa-regular fa-eye fs-5"></i>
                    </button>
                </td>
            </tr>
        `}).join('');
        selectedRow = 0;
    }

    function seleccionarFila(i) {
        document.querySelectorAll('#histBody tr').forEach(r => {
            r.classList.remove('table-active');
            r.querySelector('.col-arrow').innerHTML = '';
        });
        const row = document.querySelector(`#histBody tr[data-index="${i}"]`);
        row.classList.add('table-active');
        row.querySelector('.col-arrow').innerHTML = '<i class="fa-solid fa-caret-right text-primary"></i>';
        selectedRow = i;
    }

    function verDetalle(e, i) {
        e.stopPropagation();
        const p = prestamos[i];
        
        let badgeClass = 'bg-secondary';
        if (p.estado.toLowerCase() === 'pendiente') badgeClass = 'bg-warning text-dark';
        else if (p.estado.toLowerCase() === 'aceptado') badgeClass = 'bg-success';
        else if (p.estado.toLowerCase() === 'rechazado') badgeClass = 'bg-danger';

        document.getElementById('modalBody').innerHTML = `
            <div class="row g-3 mb-4">
                <div class="col-6">
                    <span class="text-muted d-block small fw-bold text-uppercase">ID Préstamo</span>
                    <span class="fw-semibold text-dark">${p.id}</span>
                </div>
                <div class="col-6">
                    <span class="text-muted d-block small fw-bold text-uppercase">Estado</span>
                    <span class="badge ${badgeClass}">${p.estado}</span>
                </div>
                <div class="col-12">
                    <span class="text-muted d-block small fw-bold text-uppercase">Nombre</span>
                    <span class="text-dark">${p.nombre}</span>
                </div>
                <div class="col-6">
                    <span class="text-muted d-block small fw-bold text-uppercase">Fecha Préstamo</span>
                    <span class="text-dark">${p.fechaPrestamo}</span>
                </div>
                <div class="col-6">
                    <span class="text-muted d-block small fw-bold text-uppercase">Fecha Devolución</span>
                    <span class="text-dark">${p.fechaDevolucion}</span>
                </div>
                <div class="col-12">
                    <span class="text-muted d-block small fw-bold text-uppercase">Aprobador</span>
                    <span class="text-dark">${p.aprobador || '<span class="text-muted fst-italic">Pendiente...</span>'}</span>
                </div>
            </div>
            
            <div>
                <span class="text-muted d-block small fw-bold text-uppercase border-bottom pb-2 mb-2">Utensilios solicitados</span>
                <ul class="list-group list-group-flush">
                    ${p.utensilios.map(u => `<li class="list-group-item px-0 py-1 border-0"><i class="fa-solid fa-check text-success me-2"></i>${u}</li>`).join('')}
                </ul>
            </div>
        `;
        
        const modal = new bootstrap.Modal(document.getElementById('detalleModal'));
        modal.show();
    }

    renderTabla();
</script>