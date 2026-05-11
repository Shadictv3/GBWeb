<header class="navbar navbar-expand bg-sidebar border-bottom border-secondary px-3 py-2 flex-shrink-0 z-10">
    <div class="d-flex align-items-center gap-2 text-white">
        <i class="fa-solid fa-graduation-cap fs-5"></i>
        <div class="d-flex flex-column justify-content-center">
            <h1 class="h6 mb-0 fw-bold">Portal Alumno</h1>
            <?php if(isset($_SESSION['id_alumno'])): ?>
            <span style="font-size: 0.70rem; color: #cbd5e1; line-height: 1;">ID: <?php echo htmlspecialchars($_SESSION['id_alumno']); ?></span>
            <?php endif; ?>
        </div>
    </div>
    <div class="ms-auto">
        <a href="cerrar_sesion.php" class="text-white text-decoration-none d-flex align-items-center gap-2" style="opacity: 0.9; transition: opacity 0.2s;">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            <span class="fs-6 d-none d-sm-inline">Cerrar sesión</span>
        </a>
    </div>
</header>
