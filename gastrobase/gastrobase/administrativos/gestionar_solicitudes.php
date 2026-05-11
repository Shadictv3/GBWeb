<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
    header("Location: ../login.php");
    exit();
}

include 'conexion.php';
$mensaje = "";

// 1. --- LÓGICA AUTOMÁTICA: Marcar como "No devuelto" si la fecha ya pasó ---
$conexion->query("UPDATE Prestamos SET Estado = 'No devuelto' WHERE Estado = 'Aceptado' AND Fecha_Devolucion < CURDATE()");

// 2. --- LÓGICA PARA CAMBIAR ESTADOS Y ACTUALIZAR INVENTARIO ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_prestamo']) && isset($_POST['accion'])) {
    $id_p = (int)$_POST['id_prestamo'];
    $accion = $_POST['accion'];
    $id_admin_logueado = $_SESSION['id_admin'];

    $conexion->begin_transaction();

    try {
        if ($accion == 'Aceptar') {
            // Cambiar a Aceptado (Ya no resta porque el alumno ya lo "apartó" al solicitar)
            $conexion->query("UPDATE Prestamos SET Estado = 'Aceptado', id_Admin = $id_admin_logueado WHERE ID_Prestamo = $id_p");
            $mensaje = "<div class='alert alert-success py-2 px-3 mb-4'>Solicitud aceptada. Los utensilios ya estaban apartados en inventario.</div>";
            
        } elseif ($accion == 'Devuelto') {
            // Cambiar a Devuelto
            $conexion->query("UPDATE Prestamos SET Estado = 'Devuelto' WHERE ID_Prestamo = $id_p");
            // Sumar inventario de regreso
            $detalles = $conexion->query("SELECT id_Utensilio, Cantidad FROM Detalles_Prestamo WHERE id_Prestamo = $id_p");
            while ($d = $detalles->fetch_assoc()) {
                $conexion->query("UPDATE Utensilios SET Cantidad_Dispo = Cantidad_Dispo + {$d['Cantidad']} WHERE ID_Utensilio = {$d['id_Utensilio']}");
            }
            $mensaje = "<div class='alert alert-info py-2 px-3 mb-4'>Utensilios devueltos. Inventario restaurado (+).</div>";
            
        } elseif ($accion == 'No devuelto') {
            // Corrección: Si lo marcó devuelto por error, restamos el inventario de nuevo
            $estado_actual = $conexion->query("SELECT Estado FROM Prestamos WHERE ID_Prestamo = $id_p")->fetch_assoc()['Estado'];
            if ($estado_actual == 'Devuelto') {
                 $detalles = $conexion->query("SELECT id_Utensilio, Cantidad FROM Detalles_Prestamo WHERE id_Prestamo = $id_p");
                 while ($d = $detalles->fetch_assoc()) {
                     $conexion->query("UPDATE Utensilios SET Cantidad_Dispo = Cantidad_Dispo - {$d['Cantidad']} WHERE ID_Utensilio = {$d['id_Utensilio']}");
                 }
            }
            $conexion->query("UPDATE Prestamos SET Estado = 'No devuelto' WHERE ID_Prestamo = $id_p");
            $mensaje = "<div class='alert alert-danger py-2 px-3 mb-4'>Estado corregido a 'No devuelto'. Inventario ajustado.</div>";
            
        } elseif ($accion == 'Rechazar') {
            // Cambia estado a Rechazado
            $conexion->query("UPDATE Prestamos SET Estado = 'Rechazado', id_Admin = $id_admin_logueado WHERE ID_Prestamo = $id_p");
            
            // ¡NUEVO! Como se rechazó, debemos DEVOLVER el inventario que el estudiante "apartó"
            $detalles = $conexion->query("SELECT id_Utensilio, Cantidad FROM Detalles_Prestamo WHERE id_Prestamo = $id_p");
            while ($d = $detalles->fetch_assoc()) {
                $conexion->query("UPDATE Utensilios SET Cantidad_Dispo = Cantidad_Dispo + {$d['Cantidad']} WHERE ID_Utensilio = {$d['id_Utensilio']}");
            }
            $mensaje = "<div class='alert alert-warning py-2 px-3 mb-4'>Solicitud rechazada. Utensilios apartados fueron liberados y devueltos al inventario (+).</div>";
        }

        $conexion->commit();
    } catch (Exception $e) {
        $conexion->rollback();
        $mensaje = "<div class='alert alert-danger py-2 px-3 mb-4'>Error: " . $e->getMessage() . "</div>";
    }
}

include 'includes/header.php';
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

<?php include 'includes/navbar.php'; ?>

<div class="d-flex flex-grow-1 overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 overflow-auto bg-light">
        <div class="mb-4 border-bottom pb-2">
            <h2 class="fs-3 fw-bold text-dark mb-1">Historial de Préstamos</h2>
            <p class="text-muted mb-0 fs-6">Revisa todos los préstamos anteriores y actuales</p>
        </div>

            <?php echo $mensaje; ?>

            <?php
            // VISTA 1: DETALLES DE LA SOLICITUD
            if (isset($_GET['ver'])):
                $id_ver = (int)$_GET['ver'];

                // 1. Obtener datos principales del préstamo
                $query_prestamo = "SELECT * FROM Prestamos WHERE ID_Prestamo = $id_ver";
                $res_prestamo = $conexion->query($query_prestamo);

                if ($res_prestamo->num_rows > 0):
                    $prestamo = $res_prestamo->fetch_assoc();
            ?>
                    <div style="background-color: #f3f4f6; padding: 25px; border-radius: 8px; border: 1px solid #d1d5db; max-width: 800px;">
                        <h2 style="color: #111827; margin-bottom: 5px;">Datos de la Solicitud:</h2>
                        <p style="font-size: 14px; color: #4b5563; margin-bottom: 25px;">ID: <?php echo $prestamo['ID_Prestamo']; ?>, 
                            <strong><?php echo $prestamo['Estado']; ?></strong>
                        </p>

                        <div style="display: flex; gap: 40px; margin-bottom: 30px;">
                            <div>
                                <label style="display: block; font-size: 14px; color: #374151; margin-bottom: 5px;">Fecha de préstamo:</label>
                                <input type="text" value="<?php echo date('d/m/Y', strtotime($prestamo['Fecha_Prestamo'])); ?>" disabled style="padding: 8px; border: 1px solid #d1d5db; background-color: #e9ecef; color: #6b7280; width: 250px; cursor: not-allowed;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 14px; color: #374151; margin-bottom: 5px;">Fecha de devolución:</label>
                                <input type="text" value="<?php echo date('d/m/Y', strtotime($prestamo['Fecha_Devolucion'])); ?>" disabled style="padding: 8px; border: 1px solid #d1d5db; background-color: #e9ecef; color: #6b7280; width: 250px; cursor: not-allowed;">
                            </div>
                        </div>

                        <div class="card shadow-sm border-0 mb-4 p-4">
                            <h5 class="card-title fw-bold text-dark mb-1">Utensilios:</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="tablaUtensilios">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID_detalle</th>
                                            <th>Utensilio</th>
                                            <th>Cantidad Solicitada</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    // 2. Obtener los utensilios de esta solicitud específica
                                    $query_detalles = "SELECT d.id_Utensilio, u.Nombre, d.Cantidad 
                                                       FROM Detalles_Prestamo d 
                                                       INNER JOIN Utensilios u ON d.id_Utensilio = u.ID_Utensilio 
                                                       WHERE d.id_Prestamo = $id_ver";
                                    $res_detalles = $conexion->query($query_detalles);

                                    if ($res_detalles->num_rows > 0) {
                                        while ($detalle = $res_detalles->fetch_assoc()) {
                                            echo "<tr>
                                                    <td>" . $detalle['id_Utensilio'] . "</td>
                                                    <td>" . $detalle['Nombre'] . "</td>
                                                    <td>" . $detalle['Cantidad'] . "</td>
                                                  </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='3' class='text-center'>No hay utensilios registrados para esta solicitud.</td></tr>";
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mb-3">
                            <button onclick="exportarPDFDetalle(<?php echo $prestamo['ID_Prestamo']; ?>, '<?php echo addslashes($prestamo['Estado']); ?>', '<?php echo date('d/m/Y', strtotime($prestamo['Fecha_Prestamo'])); ?>', '<?php echo date('d/m/Y', strtotime($prestamo['Fecha_Devolucion'])); ?>')"
                                class="btn btn-danger d-inline-flex align-items-center gap-2 shadow-sm">
                                <i class="fa-solid fa-file-pdf"></i> Exportar detalle a PDF
                            </button>
                        </div>

                        <form action="gestionar_solicitudes.php" method="POST" class="d-flex gap-3 align-items-center flex-wrap">
                            <input type="hidden" name="id_prestamo" value="<?php echo $prestamo['ID_Prestamo']; ?>">

                            <?php if ($prestamo['Estado'] == 'Pendiente'): ?>
                                <button type="submit" name="accion" value="Aceptar" class="btn btn-success d-inline-flex align-items-center gap-2 shadow-sm">
                                    <i class="fa-solid fa-check"></i> Aceptar
                                </button>
                                <button type="submit" name="accion" value="Rechazar" class="btn btn-danger d-inline-flex align-items-center gap-2 shadow-sm">
                                    <i class="fa-solid fa-xmark"></i> Rechazar
                                </button>
                                
                            <?php elseif ($prestamo['Estado'] == 'Aceptado' || $prestamo['Estado'] == 'No devuelto'): ?>
                                <button type="submit" name="accion" value="Devuelto" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm">
                                    <i class="fa-solid fa-rotate-left"></i> Marcar como Devuelto
                                </button>
                                
                            <?php elseif ($prestamo['Estado'] == 'Devuelto'): ?>
                                <button type="submit" name="accion" value="No devuelto" class="btn btn-outline-danger d-inline-flex align-items-center gap-2 shadow-sm">
                                    <i class="fa-solid fa-triangle-exclamation"></i> Regresar a No devuelto (Error)
                                </button>
                                
                            <?php else: ?>
                                <span class="fw-bold text-muted">Esta solicitud fue Rechazada y está finalizada.</span>
                            <?php endif; ?>
                        </form>

                        <div class="mt-4">
                            <a href="gestionar_solicitudes.php" class="text-primary text-decoration-none">← Cancelar y regresar a tabla de solicitudes</a>
                        </div>
                    </div>

                <?php
                else:
                    echo "<p style='color:red;'>Solicitud no encontrada.</p><a href='gestionar_solicitudes.php'>Volver</a>";
                endif;
            else:
                ?>
                <div class="table-responsive bg-white shadow-sm border rounded">

                    <div class="p-3 text-end border-bottom">
                        <button onclick="exportarPDFTabla()" class="btn btn-danger d-inline-flex align-items-center gap-2 shadow-sm">
                            <i class="fa-solid fa-file-pdf"></i> Exportar PDF
                        </button>
                    </div>

                    <table class="table table-hover align-middle mb-0" id="tablaPrestamos">
                        <thead class="table-light">
                            <tr>
                                <th>ID_Prestamo</th>
                                <th>Alumno</th>
                                <th>Matrícula</th>
                                <th>F. Préstamo</th>
                                <th>F. Devolución</th>
                                <th>Estado</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT p.ID_Prestamo, a.Nombre, a.Apellido_Paterno, p.id_Alumno, p.Fecha_Prestamo, p.Fecha_Devolucion, p.Estado 
                                      FROM Prestamos p 
                                      INNER JOIN Alumnos a ON p.id_Alumno = a.ID_Alumno 
                                      ORDER BY p.ID_Prestamo DESC";
                            $resultado = $conexion->query($query);

                            while ($row = $resultado->fetch_assoc()) {
                                $claseEstado = "";
                                if ($row['Estado'] == 'Pendiente') $claseEstado = "badge bg-warning text-dark";
                                else if ($row['Estado'] == 'Aceptado') $claseEstado = "badge bg-success";
                                else if ($row['Estado'] == 'Rechazado') $claseEstado = "badge bg-danger";
                                else if ($row['Estado'] == 'Devuelto') $claseEstado = "badge bg-info text-dark";
                                else if ($row['Estado'] == 'No devuelto') $claseEstado = "badge bg-danger";

                                echo "<tr>
                                        <td>" . $row['ID_Prestamo'] . "</td>
                                        <td>" . $row['Nombre'] . " " . $row['Apellido_Paterno'] . "</td>
                                        <td>" . $row['id_Alumno'] . "</td>
                                        <td>" . date('d/m/Y', strtotime($row['Fecha_Prestamo'])) . "</td>
                                        <td>" . date('d/m/Y', strtotime($row['Fecha_Devolucion'])) . "</td>
                                        <td><span class='" . $claseEstado . "'>" . $row['Estado'] . "</span></td>
                                        <td class='text-center'>
                                            <a href='?ver=" . $row['ID_Prestamo'] . "' class='text-primary fs-5' title='Ver detalles'>
                                                <i class='fa-regular fa-eye'></i>
                                            </a>
                                        </td>
                                      </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <script>
        // ─── EXPORTAR TABLA PRINCIPAL (historial completo) ───────────────────────
        function exportarPDFTabla() {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF('landscape');

            // Título y fecha
            doc.setFontSize(16);
            doc.setTextColor(17, 24, 39);
            doc.text("Historial de Préstamos", 14, 15);

            doc.setFontSize(10);
            doc.setTextColor(120, 120, 120);
            const fecha = new Date().toLocaleDateString('es-MX', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            doc.text("Generado el: " + fecha, 14, 22);

            doc.autoTable({
                html: '#tablaPrestamos',
                startY: 28,
                styles: {
                    fontSize: 9,
                    cellPadding: 4,
                },
                headStyles: {
                    fillColor: [37, 99, 235], // azul
                    textColor: 255,
                    fontStyle: 'bold',
                },
                alternateRowStyles: {
                    fillColor: [243, 244, 246], // gris claro
                },
                columnStyles: {
                    6: {
                        cellWidth: 20
                    } // columna Acción más angosta
                },
                didParseCell: function(data) {
                    // Quita el ícono de ojo en la columna Acción
                    if (data.column.index === 6) {
                        data.cell.text = '';
                    }
                }
            });

            window.open(doc.output('bloburl'), '_blank');
        }

        // ─── EXPORTAR DETALLE DE UNA SOLICITUD ───────────────────────────────────
        function exportarPDFDetalle(idPrestamo, estado, fechaPrestamo, fechaDevolucion) {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF();

            // Título
            doc.setFontSize(16);
            doc.setTextColor(17, 24, 39);
            doc.text("Detalle de Solicitud #" + idPrestamo, 14, 15);

            // Estado e info general
            doc.setFontSize(10);
            doc.setTextColor(120, 120, 120);
            const fechaGen = new Date().toLocaleDateString('es-MX', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            doc.text("Generado el: " + fechaGen, 14, 22);

            // Recuadro con datos del préstamo
            doc.setFontSize(10);
            doc.setTextColor(55, 65, 81);
            doc.text("Estado: " + estado, 14, 32);
            doc.text("Fecha de préstamo: " + fechaPrestamo, 14, 39);
            doc.text("Fecha de devolución: " + fechaDevolucion, 14, 46);

            // Línea divisora
            doc.setDrawColor(209, 213, 219);
            doc.line(14, 50, 196, 50);

            // Subtítulo tabla
            doc.setFontSize(11);
            doc.setTextColor(17, 24, 39);
            doc.text("Utensilios solicitados:", 14, 58);

            // Tabla de utensilios
            doc.autoTable({
                html: '#tablaUtensilios',
                startY: 62,
                styles: {
                    fontSize: 9,
                    cellPadding: 4,
                },
                headStyles: {
                    fillColor: [37, 99, 235],
                    textColor: 255,
                    fontStyle: 'bold',
                },
                alternateRowStyles: {
                    fillColor: [243, 244, 246],
                },
            });

            window.open(doc.output('bloburl'), '_blank');
        }
    </script>
<?php include 'includes/footer.php'; ?>