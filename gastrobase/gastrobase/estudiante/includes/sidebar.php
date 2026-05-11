<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="bg-sidebar d-flex flex-column flex-shrink-0" style="width: 240px; overflow-y: auto;">
    <div class="p-3">
        <span class="sidebar-nav-label d-block mb-2">Menú principal:</span>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item mb-1">
                <a href="Index.php" class="nav-link sidebar-link d-flex align-items-center gap-2 <?php echo ($current_page == 'Index.php' || $current_page == 'index.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-house" style="width: 20px; text-align: center;"></i>
                    Inicio
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="solicitar-prestamo.php" class="nav-link sidebar-link d-flex align-items-center gap-2 <?php echo ($current_page == 'solicitar-prestamo.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-plus-circle" style="width: 20px; text-align: center;"></i>
                    Solicitar Préstamo
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="historial.php" class="nav-link sidebar-link d-flex align-items-center gap-2 <?php echo ($current_page == 'historial.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-clock-rotate-left" style="width: 20px; text-align: center;"></i>
                    Historial
                </a>
            </li>
        </ul>
    </div>
    
    <div class="mt-auto p-3">
        <a href="perfil.php" class="sidebar-link d-flex align-items-center gap-2 text-decoration-none p-2 rounded <?php echo ($current_page == 'perfil.php') ? 'active' : ''; ?>">
            <i class="fa-regular fa-user" style="width: 20px; text-align: center;"></i>
            Usuario
        </a>
    </div>
</aside>
