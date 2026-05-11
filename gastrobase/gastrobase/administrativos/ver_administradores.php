<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
    header("Location: ../login.php");
    exit();
}

include 'conexion.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="d-flex flex-grow-1 overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 overflow-auto bg-light">
        <div class="d-flex align-items-center mb-4 border-bottom pb-2">
            <a href="gestionar_administrativos.php" class="btn btn-outline-secondary me-3"><i class="fa-solid fa-angle-left"></i></a>
            <h2 class="fs-3 fw-bold text-dark mb-0">Ver Administrativos</h2>
        </div>
        
        <p class="text-muted mb-4 fs-6 ms-2">Administrativos en el sistema</p>
        
        <div class="table-responsive bg-white shadow-sm border rounded p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Cargo</th>
                        <th>Usuario</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $resultado = $conexion->query("SELECT * FROM Administrativos");
                    while($row = $resultado->fetch_assoc()){
                        echo "<tr>
                                <td>".$row['Nombre']."</td>
                                <td>".$row['Apellido']."</td>
                                <td>".$row['Cargo']."</td>
                                <td>".$row['Usuario']."</td>
                                </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>