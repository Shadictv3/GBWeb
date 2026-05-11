<?php
require_once __DIR__ . '/../config/Database.php';

class Prestamo {
    private $conn;
    private $table_name = "Prestamos";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        // Query que trae préstamos junto con el alumno y el detalle si es necesario
        $query = "SELECT p.ID_Prestamo, p.Fecha_Prestamo, p.Fecha_Devolucion, p.Estado, 
                         a.Nombre as Alumno_Nombre, a.Apellido_Paterno, a.Apellido_Materno 
                  FROM " . $this->table_name . " p
                  JOIN Alumnos a ON p.id_Alumno = a.ID_Alumno
                  ORDER BY p.Fecha_Prestamo DESC";
        $result = $this->conn->query($query);
        
        $prestamos = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $prestamos[] = $row;
            }
        }
        return $prestamos;
    }

    public function create($fecha_prestamo, $fecha_devolucion, $id_alumno, $detalles) {
        $this->conn->begin_transaction();
        try {
            // Insert Prestamo
            $query = "INSERT INTO " . $this->table_name . " (Fecha_Prestamo, Fecha_Devolucion, Estado, id_Alumno) VALUES (?, ?, 'Pendiente', ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("ssi", $fecha_prestamo, $fecha_devolucion, $id_alumno);
            $stmt->execute();
            
            $id_prestamo = $this->conn->insert_id;

            // Insert Detalles
            $query_detalle = "INSERT INTO Detalles_Prestamo (id_Prestamo, id_Utensilio, Cantidad) VALUES (?, ?, ?)";
            $stmt_detalle = $this->conn->prepare($query_detalle);

            foreach ($detalles as $detalle) {
                // $detalle debe tener ['id_utensilio'] y ['cantidad']
                $stmt_detalle->bind_param("iii", $id_prestamo, $detalle['id_utensilio'], $detalle['cantidad']);
                $stmt_detalle->execute();
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }

    public function updateStatus($id_prestamo, $estado, $id_admin = null) {
        $query = "UPDATE " . $this->table_name . " SET Estado = ?";
        if ($id_admin !== null) {
            $query .= ", id_Admin = ?";
        }
        $query .= " WHERE ID_Prestamo = ?";
        
        $stmt = $this->conn->prepare($query);
        if ($id_admin !== null) {
            $stmt->bind_param("sii", $estado, $id_admin, $id_prestamo);
        } else {
            $stmt->bind_param("si", $estado, $id_prestamo);
        }
        
        return $stmt->execute();
    }
}
?>
