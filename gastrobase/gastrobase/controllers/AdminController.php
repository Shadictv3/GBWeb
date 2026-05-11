<?php
require_once __DIR__ . '/../config/Database.php';

class AdminController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getDashboardStats() {
        $totalUtensilios = $this->conn->query("SELECT SUM(Cantidad_Total) as total FROM Utensilios")->fetch_assoc()['total'] ?? 0;
        $prestamosActivos = $this->conn->query("SELECT COUNT(*) as total FROM Prestamos WHERE Estado = 'Pendiente' OR Estado = 'Aceptado'")->fetch_assoc()['total'];
        $totalAlumnos = $this->conn->query("SELECT COUNT(*) as total FROM Alumnos")->fetch_assoc()['total'];
        $solicitudesPendientes = $this->conn->query("SELECT COUNT(*) as total FROM Prestamos WHERE Estado = 'Pendiente'")->fetch_assoc()['total'];

        return [
            'totalUtensilios' => $totalUtensilios,
            'prestamosActivos' => $prestamosActivos,
            'totalAlumnos' => $totalAlumnos,
            'solicitudesPendientes' => $solicitudesPendientes
        ];
    }
}
?>
