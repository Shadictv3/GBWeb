<?php
require_once __DIR__ . '/../config/Database.php';

class Administrador {
    private $conn;
    private $table_name = "Administrativos";

    public $id;
    public $nombre;
    public $usuario;
    public $credenciales;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Buscar administrador por su nombre de usuario
    public function findByUsuario($usuario) {
        $query = "SELECT ID_Admin, Credenciales FROM " . $this->table_name . " WHERE Usuario = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        return null;
    }
}
?>
