<?php
require_once __DIR__ . '/../config/Database.php';

class Utensilio {
    private $conn;
    private $table_name = "Utensilios";

    public $id;
    public $nombre;
    public $cantidad_total;
    public $cantidad_dispo;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name;
        $result = $this->conn->query($query);
        $utensilios = [];
        
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $utensilios[] = $row;
            }
        }
        return $utensilios;
    }

    public function create($nombre, $cantidad_total) {
        $query = "INSERT INTO " . $this->table_name . " (Nombre, Cantidad_Total, Cantidad_Dispo) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        // Al crearlo, la cantidad disponible es igual a la cantidad total
        $stmt->bind_param("sii", $nombre, $cantidad_total, $cantidad_total);
        if ($stmt->execute()) {
            return true;
        }
        return $this->conn->error;
    }

    // Additional methods for updating/deleting could be added here
}
?>
