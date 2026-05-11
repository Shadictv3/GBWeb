<?php
session_start();
if (!isset($_SESSION['id_alumno'])) {
    header("Location: ../login.php");
    exit();
}
require_once '../administrativos/conexion.php';

$id_alumno = $_SESSION['id_alumno'];

// Guardar la solicitud en BD
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['utensilios_json'])) {
    $fecha_prestamo = $_POST['fecha_prestamo'];
    $fecha_devolucion = $_POST['fecha_devolucion'];
    $utensilios_array = json_decode($_POST['utensilios_json'], true);

    $conexion->begin_transaction(); // Transacción para asegurar que todo se inserte y reste bien

    try {
        // 1. Insertar el préstamo general
        $stmt = $conexion->prepare("INSERT INTO Prestamos (Fecha_Prestamo, Fecha_Devolucion, id_Alumno) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $fecha_prestamo, $fecha_devolucion, $id_alumno);

        if ($stmt->execute()) {
            $id_prestamo_nuevo = $stmt->insert_id;
            
            // 2. Insertar cada utensilio en los detalles y RESTAR del inventario (Apartar)
            foreach ($utensilios_array as $item) {
                $id_ut = $item['value'];
                $cant = $item['cantidad'];
                
                // Insertar el detalle
                $stmt_det = $conexion->prepare("INSERT INTO Detalles_Prestamo (id_Prestamo, id_Utensilio, Cantidad) VALUES (?, ?, ?)");
                $stmt_det->bind_param("iii", $id_prestamo_nuevo, $id_ut, $cant);
                $stmt_det->execute();

                // ¡NUEVA LÓGICA! Restamos inmediatamente la cantidad disponible para apartarlo
                $stmt_upd = $conexion->prepare("UPDATE Utensilios SET Cantidad_Dispo = Cantidad_Dispo - ? WHERE ID_Utensilio = ?");
                $stmt_upd->bind_param("ii", $cant, $id_ut);
                $stmt_upd->execute();
            }
            $conexion->commit();
            echo "<script>alert('¡Solicitud enviada a los administrativos exitosamente!'); window.location.href='historial.php';</script>";
        }
    } catch (Exception $e) {
        $conexion->rollback();
        echo "<script>alert('Hubo un error al procesar tu solicitud.');</script>";
    }
}
?>
<?php
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="d-flex flex-grow-1 overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 overflow-auto bg-light">
        <div class="mb-4 border-bottom pb-2">
            <h1 class="fs-3 fw-bold text-dark mb-1">Solicitar préstamo</h1>
            <p class="text-muted mb-0 fs-6">Selecciona los utensilios que necesitas</p>
        </div>

        <div class="row g-4">
            <div class="col-md-5">
                <div class="card shadow-sm border-0 mb-4 h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-dark border-bottom pb-2 mb-3">Nuevo utensilio</h5>
                        
                        <div class="mb-3">
                            <label class="form-label text-muted fw-bold small text-uppercase">Utensilios:</label>
                            <select class="form-select" id="utensilioSelect" onchange="actualizarDisponible()">
                                <option value="">-- Seleccionar --</option>
                                <?php
                                // Cargar utensilios dinámicamente desde la BD
                                $res_ut = $conexion->query("SELECT * FROM Utensilios WHERE Cantidad_Dispo > 0");
                                while ($ut = $res_ut->fetch_assoc()) {
                                    echo "<option value='" . $ut['ID_Utensilio'] . "' data-disponible='" . $ut['Cantidad_Dispo'] . "'>" . $ut['Nombre'] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="mb-3 d-flex justify-content-between align-items-center bg-light p-2 rounded">
                            <span class="text-muted fw-bold small text-uppercase">Cantidad Disponible:</span>
                            <span class="fw-bold fs-5 text-primary" id="cantidadDisponible">—</span>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted fw-bold small text-uppercase">Cantidad a solicitar:</label>
                            <div class="input-group">
                                <button class="btn btn-outline-secondary" type="button" onclick="cambiarCantidad(-1)"><i class="fa-solid fa-minus"></i></button>
                                <input type="number" class="form-control text-center fw-bold" id="cantidadInput" value="0" min="0" readonly>
                                <button class="btn btn-outline-secondary" type="button" onclick="cambiarCantidad(1)"><i class="fa-solid fa-plus"></i></button>
                            </div>
                        </div>

                        <button type="button" class="btn btn-primary w-100 fw-bold" onclick="agregarUtensilio()">
                            <i class="fa-solid fa-plus me-2"></i>Agregar a la lista
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card shadow-sm border-0 h-100 d-flex flex-column">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                        <h5 class="card-title fw-bold text-dark mb-0">Utensilios agregados</h5>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="borrarLista()">Borrar lista</button>
                    </div>
                    <div class="card-body p-0 flex-grow-1 overflow-auto" style="min-height: 200px;">
                        <ul class="list-group list-group-flush" id="listaUtensilios">
                            </ul>
                    </div>
                    <div class="card-footer bg-white border-top p-3">
                        <form method="POST" action="" id="formSolicitud">
                            <input type="hidden" name="utensilios_json" id="utensilios_json">
                            <div class="row g-2 mb-3">
                                <div class="col-sm-6">
                                    <label class="form-label text-muted fw-bold small text-uppercase">Fecha del prestamo:</label>
                                    <input type="date" class="form-control" name="fecha_prestamo" id="fechaPrestamo" required />
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label text-muted fw-bold small text-uppercase">Fecha de la devolución:</label>
                                    <input type="date" class="form-control" name="fecha_devolucion" id="fechaDevolucion" required />
                                </div>
                            </div>
                            <button type="button" class="btn btn-success w-100 fw-bold py-2 shadow-sm" onclick="prepararEnvio()">
                                <i class="fa-solid fa-paper-plane me-2"></i>Enviar Solicitud
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="liveToast" class="toast border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header text-white" id="toastHeader">
            <strong class="me-auto" id="toastTitle">Notificación</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body" id="toastBody">
            </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('fechaPrestamo').value = today;
    document.getElementById('fechaDevolucion').value = today;

    function actualizarDisponible() {
        const select = document.getElementById('utensilioSelect');
        const option = select.options[select.selectedIndex];
        const disp = option?.dataset.disponible;
        document.getElementById('cantidadDisponible').textContent = disp ? disp : '—';
        document.getElementById('cantidadInput').value = 0;
    }

    function cambiarCantidad(delta) {
        const input = document.getElementById('cantidadInput');
        const select = document.getElementById('utensilioSelect');
        const option = select.options[select.selectedIndex];
        const max = parseInt(option?.dataset.disponible) || 0;
        let val = parseInt(input.value) + delta;
        if (val < 0) val = 0;
        if (max && val > max) val = max;
        input.value = val;
    }

    let utensilios = [];

    function agregarUtensilio() {
        const select = document.getElementById('utensilioSelect');
        const option = select.options[select.selectedIndex];
        const cantidad = parseInt(document.getElementById('cantidadInput').value);

        if (!option.value) {
            mostrarToast('Selecciona un utensilio.', 'danger');
            return;
        }
        if (cantidad <= 0) {
            mostrarToast('La cantidad debe ser mayor a 0.', 'warning');
            return;
        }

        const existente = utensilios.find(u => u.value === option.value);
        if (existente) {
            existente.cantidad += cantidad;
        } else {
            utensilios.push({
                value: option.value,
                nombre: option.text,
                cantidad
            });
        }
        renderLista();
        
        // Restablecemos los valores del formulario de utensilio a su estado por defecto
        document.getElementById('cantidadInput').value = 0;
        select.value = ""; // Deseleccionamos el utensilio
        actualizarDisponible(); // Actualizamos el texto a "—"

        mostrarToast(`"${option.text}" agregado.`, 'success');
    }

    function renderLista() {
        const box = document.getElementById('listaUtensilios');
        if (utensilios.length === 0) {
            box.innerHTML = '<li class="list-group-item text-center text-muted py-4 border-0">No hay utensilios agregados.</li>';
            return;
        }
        box.innerHTML = utensilios.map((u, i) => `
            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                <div>
                    <span class="fw-semibold text-dark d-block">${u.nombre}</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-primary rounded-pill px-3 py-2 fs-6">x${u.cantidad}</span>
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-circle p-1" style="width: 28px; height: 28px;" onclick="eliminarItem(${i})" title="Quitar">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </li>
        `).join('');
    }

    function eliminarItem(i) {
        utensilios.splice(i, 1);
        renderLista();
    }

    function borrarLista() {
        utensilios = [];
        renderLista();
    }

    function prepararEnvio() {
        if (utensilios.length === 0) {
            mostrarToast('Agrega al menos un utensilio.', 'danger');
            return;
        }
        const fp = document.getElementById('fechaPrestamo').value;
        const fd = document.getElementById('fechaDevolucion').value;
        if (fd < fp) {
            mostrarToast('La devolución no puede ser antes del préstamo.', 'danger');
            return;
        }

        document.getElementById('utensilios_json').value = JSON.stringify(utensilios);
        document.getElementById('formSolicitud').submit();
    }

    function mostrarToast(msg, tipo) {
        const toastEl = document.getElementById('liveToast');
        const toastHeader = document.getElementById('toastHeader');
        const toastTitle = document.getElementById('toastTitle');
        const toastBody = document.getElementById('toastBody');
        
        toastHeader.className = `toast-header text-white bg-${tipo}`;
        
        if (tipo === 'success') toastTitle.textContent = '¡Éxito!';
        else if (tipo === 'danger') toastTitle.textContent = 'Error';
        else if (tipo === 'warning') toastTitle.textContent = 'Aviso';
        
        toastBody.textContent = msg;
        
        const toast = new bootstrap.Toast(toastEl, { delay: 2800 });
        toast.show();
    }
    
    // Inicializar lista vacía
    renderLista();
</script>