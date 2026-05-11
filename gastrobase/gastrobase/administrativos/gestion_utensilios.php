<?php 
session_start();
if (!isset($_SESSION['id_admin'])) {
    header("Location: ../login.php");
    exit();
}

include 'conexion.php'; 
$mensaje = "";

if (isset($_GET['eliminar'])) {
    $id_eliminar = (int)$_GET['eliminar'];
    
    // Ejecutamos el borrado
    $stmt = $conexion->prepare("DELETE FROM Utensilios WHERE ID_Utensilio = ?");
    $stmt->bind_param("i", $id_eliminar);
    
    if ($stmt->execute()) {
        $mensaje = "<div class='alert alert-success py-2 px-3 mb-4'>Utensilio eliminado correctamente.</div>";
    } else {
        $mensaje = "<div class='alert alert-danger py-2 px-3 mb-4'>Error al eliminar. Asegúrate de que este utensilio no esté ligado a un préstamo existente.</div>";
    }
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_actualizar'])) {
    $id_update = (int)$_POST['id_utensilio'];
    $nombre = $_POST['nombre'];
    $nueva_cantidad_total = (int)$_POST['cantidad'];

    // Obtenemos los datos actuales para calcular la diferencia
    $res = $conexion->query("SELECT Cantidad_Total, Cantidad_Dispo FROM Utensilios WHERE ID_Utensilio = $id_update");
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        
        // Calculamos cuántos utensilios nuevos se agregaron (o quitaron)
        $diferencia = $nueva_cantidad_total - $row['Cantidad_Total'];
        // Ajustamos la cantidad disponible basada en esa diferencia
        $nueva_cantidad_dispo = $row['Cantidad_Dispo'] + $diferencia;

        // Evitamos que la cantidad disponible baje de 0
        if ($nueva_cantidad_dispo < 0) {
            $mensaje = "<div class='alert alert-danger py-2 px-3 mb-4'>Error: La cantidad no puede ser menor a los utensilios actualmente prestados.</div>";
        } else {
            $stmt = $conexion->prepare("UPDATE Utensilios SET Nombre = ?, Cantidad_Total = ?, Cantidad_Dispo = ? WHERE ID_Utensilio = ?");
            $stmt->bind_param("siii", $nombre, $nueva_cantidad_total, $nueva_cantidad_dispo, $id_update);
            
            if ($stmt->execute()) {
                $mensaje = "<div class='alert alert-success py-2 px-3 mb-4'>Utensilio actualizado correctamente.</div>";
            } else {
                $mensaje = "<div class='alert alert-danger py-2 px-3 mb-4'>Error al actualizar: " . $conexion->error . "</div>";
            }
            $stmt->close();
        }
    }
}
?>
<?php include 'includes/header.php'; include 'includes/navbar.php'; ?>
<div class="d-flex flex-grow-1 overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 overflow-auto bg-light">
        <div class="d-flex align-items-center mb-4 border-bottom pb-2">
            <a href="gestionar_inventario.php" class="btn btn-outline-secondary me-3"><i class="fa-solid fa-angle-left"></i></a>
            <h2 class="fs-3 fw-bold text-dark mb-0">Gestión de Utensilios</h2>
        </div>
            
            <?php 
            // Mostramos mensajes de éxito o error si los hay
            echo $mensaje; 

            // Verificamos si se presionó el botón de "Editar"
            if (isset($_GET['editar'])): 
                $id_editar = (int)$_GET['editar'];
                $res_edit = $conexion->query("SELECT * FROM Utensilios WHERE ID_Utensilio = $id_editar");
                
                if($res_edit->num_rows > 0):
                    $utensilio = $res_edit->fetch_assoc();
            ?>
                <p class="text-muted mb-4 fs-6 ms-2">Actualiza los datos del utensilio seleccionado</p>
                <div class="card shadow-sm border-0 p-4 mx-auto" style="max-width: 500px;">
                    <h3 class="fs-4 text-dark mb-1">Actualizar Utensilio:</h3>
                    <p class="text-muted mb-4 fs-6">Completa la información requerida</p>
                    
                    <form action="gestion_utensilios.php" method="POST">
                        <input type="hidden" name="id_utensilio" value="<?php echo $utensilio['ID_Utensilio']; ?>">
                        
                        <div class="mb-3 d-flex align-items-center">
                            <label class="form-label mb-0 me-3" style="width: 80px;">Nombre:</label>
                            <input type="text" name="nombre" class="form-control" value="<?php echo $utensilio['Nombre']; ?>" required>
                        </div>
                        <div class="mb-4 d-flex align-items-center">
                            <label class="form-label mb-0 me-3" style="width: 80px;">Cantidad:</label>
                            <input type="number" name="cantidad" class="form-control" value="<?php echo $utensilio['Cantidad_Total']; ?>" required min="0" style="width: 100px;">
                        </div>
                        
                        <button type="submit" name="btn_actualizar" class="btn btn-primary w-100 fw-bold py-2">Actualizar</button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="gestion_utensilios.php" class="text-muted small text-decoration-underline">Cancelar y volver a la tabla</a>
                    </div>
                </div>

            <?php 
                else: 
                    echo "<p style='color:red;'>Utensilio no encontrado.</p><a href='gestion_utensilios.php'>Volver</a>";
                endif; 
            else: 
            ?>
                <p class="text-muted mb-4 fs-6 ms-2">Administra el inventario de utensilios</p>
                <div class="table-responsive bg-white shadow-sm border rounded">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Cantidad Total</th>
                                <th>Cantidad Disponible</th>
                                <th class="text-center" style="width: 100px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $resultado = $conexion->query("SELECT * FROM Utensilios");
                            while($row = $resultado->fetch_assoc()){
                                echo "<tr>
                                        <td>".$row['ID_Utensilio']."</td>
                                        <td>".$row['Nombre']."</td>
                                        <td>".$row['Cantidad_Total']."</td>
                                        <td>".$row['Cantidad_Dispo']."</td>
                                        <td class='text-center'>
                                            <a href='?editar=".$row['ID_Utensilio']."' class='text-primary fs-5 me-2' title='Editar'>
                                                <i class='fa-solid fa-pen-to-square'></i>
                                            </a>
                                            <a href='?eliminar=".$row['ID_Utensilio']."' onclick=\"return confirm('¿Estás seguro de que deseas eliminar este utensilio?');\" class='text-danger fs-5' title='Eliminar'>
                                                <i class='fa-regular fa-rectangle-xmark'></i>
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
<?php include 'includes/footer.php'; ?>