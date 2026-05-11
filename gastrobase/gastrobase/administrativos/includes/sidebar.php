<?php
// administrativos/includes/sidebar.php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="bg-sidebar d-flex flex-column flex-shrink-0" style="width: 240px; overflow-y: auto;">
    <div class="p-3">
        <span class="sidebar-nav-label d-block mb-2">Menú principal:</span>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item mb-1">
                <a href="panelprincipal.php" class="nav-link sidebar-link d-flex align-items-center gap-2 <?php echo ($currentPage == 'panelprincipal.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-house" style="width: 20px; text-align: center;"></i>
                    Panel principal
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="gestionar_inventario.php" class="nav-link sidebar-link d-flex align-items-center gap-2 <?php echo ($currentPage == 'gestionar_inventario.php' || strpos($currentPage, 'utensilio') !== false) ? 'active' : ''; ?>">
                    <i class="fa-solid fa-utensils" style="width: 20px; text-align: center;"></i>
                    Gestionar inventario
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="gestionar_solicitudes.php" class="nav-link sidebar-link d-flex align-items-center gap-2 <?php echo ($currentPage == 'gestionar_solicitudes.php') ? 'active' : ''; ?>">
                    <i class="fa-regular fa-clock" style="width: 20px; text-align: center;"></i>
                    Gestionar solicitudes
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="gestionar_administrativos.php" class="nav-link sidebar-link d-flex align-items-center gap-2 <?php echo ($currentPage == 'gestionar_administrativos.php' || strpos($currentPage, 'administrador') !== false && $currentPage != 'perfiladministrador.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-users" style="width: 20px; text-align: center;"></i>
                    Gestionar administrativos
                </a>
            </li>
        </ul>
    </div>
    
    <div class="mt-auto p-3">
        <a href="perfiladministrador.php" class="sidebar-link d-flex align-items-center gap-2 text-decoration-none p-2 rounded <?php echo ($currentPage == 'perfiladministrador.php') ? 'active' : ''; ?>">
            <i class="fa-regular fa-user" style="width: 20px; text-align: center;"></i>
            Usuario
        </a>
    </div>
</aside>
