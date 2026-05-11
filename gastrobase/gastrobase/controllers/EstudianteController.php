<?php
require_once __DIR__ . '/../config/Database.php';

class EstudianteController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAlumnoData($id_alumno) {
        $query = "SELECT * FROM Alumnos WHERE ID_Alumno = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id_alumno);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getDashboardStats($id_alumno) {
        $query_activos = "SELECT COUNT(*) as total FROM Prestamos WHERE id_Alumno = ? AND (Estado = 'Pendiente' OR Estado = 'Aceptado')";
        $stmt_activos = $this->conn->prepare($query_activos);
        $stmt_activos->bind_param("i", $id_alumno);
        $stmt_activos->execute();
        $prestamos_activos = $stmt_activos->get_result()->fetch_assoc()['total'];

        $query_pendientes = "SELECT COUNT(*) as total FROM Prestamos WHERE id_Alumno = ? AND Estado = 'Pendiente'";
        $stmt_pendientes = $this->conn->prepare($query_pendientes);
        $stmt_pendientes->bind_param("i", $id_alumno);
        $stmt_pendientes->execute();
        $prestamos_pendientes = $stmt_pendientes->get_result()->fetch_assoc()['total'];

        return [
            'prestamos_activos' => $prestamos_activos,
            'prestamos_pendientes' => $prestamos_pendientes
        ];
    }
}
?>
