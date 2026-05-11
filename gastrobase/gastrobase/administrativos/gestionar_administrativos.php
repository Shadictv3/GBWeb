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
            <h2 class="fs-3 fw-bold text-dark mb-1">Gestionar Administrativos</h2>
            <p class="text-muted mb-0 fs-6">¿Qué deseas hacer hoy?</p>
        </div>

        <div class="row g-4">
            <div class="col-12 col-sm-6 col-md-4">
                <a href="ver_administradores.php" class="card text-decoration-none h-100 shadow-sm border-0 bg-secondary bg-opacity-10 rounded text-dark hover-shadow transition" style="min-height: 120px;">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <h3 class="fs-5 fw-bold mb-0">Ver<br>Administradores</h3>
                        <i class="fa-solid fa-user-gear fs-1 text-secondary opacity-75"></i>
                    </div>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-md-4">
                <a href="agregar_administrador.php" class="card text-decoration-none h-100 shadow-sm border-0 bg-primary bg-opacity-10 rounded text-dark hover-shadow transition" style="min-height: 120px;">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <h3 class="fs-5 fw-bold mb-0">Agregar<br>Administrador</h3>
                        <i class="fa-solid fa-plus fs-1 text-primary opacity-75"></i>
                    </div>
                </a>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>