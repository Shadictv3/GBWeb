<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
    header("Location: ../login.php");
    exit();
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="d-flex flex-grow-1 overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 overflow-auto bg-light">
        <div class="mb-4 border-bottom pb-2">
            <h2 class="fs-3 fw-bold text-dark mb-1">Gestionar Inventario</h2>
            <p class="text-muted mb-0 fs-6">¿Qué deseas hacer hoy?</p>
        </div>

        <div class="row g-4">
            <div class="col-12 col-sm-6 col-md-4">
                <a href="gestion_utensilios.php" class="card text-decoration-none h-100 shadow-sm border-0 bg-info bg-opacity-10 rounded text-dark hover-shadow transition" style="min-height: 120px;">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <h3 class="fs-5 fw-bold mb-0">Gestión de<br>Utensilios</h3>
                        <i class="fa-solid fa-utensils fs-1 text-info opacity-75"></i>
                    </div>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-md-4">
                <a href="agregar_utensilio.php" class="card text-decoration-none h-100 shadow-sm border-0 bg-primary bg-opacity-10 rounded text-dark hover-shadow transition" style="min-height: 120px;">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <h3 class="fs-5 fw-bold mb-0">Agregar<br>Utensilio</h3>
                        <i class="fa-solid fa-plus fs-1 text-primary opacity-75"></i>
                    </div>
                </a>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>