<?php
require_once __DIR__ . '/../config/Database.php';

class Alumno {
    private $conn;
    private $table_name = "Alumnos";

    public $id;
    public $nombre;
    public $ap_paterno;
    public $ap_materno;
    public $semestre;
    public $grupo;
    public $usuario;
    public $credenciales;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Buscar alumno por su nombre de usuario
    public function findByUsuario($usuario) {
        $query = "SELECT ID_Alumno, Credenciales FROM " . $this->table_name . " WHERE Usuario = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        return null;
    }

    // Crear cuenta de alumno
    public function create($id, $nombre, $ap_paterno, $ap_materno, $semestre, $grupo, $usuario, $credenciales) {
        $query = "INSERT INTO " . $this->table_name . " (ID_Alumno, Nombre, Apellido_Paterno, Apellido_Materno, Semestre, Grupo, Usuario, Credenciales) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("isssisss", $id, $nombre, $ap_paterno, $ap_materno, $semestre, $grupo, $usuario, $credenciales);
        
        if ($stmt->execute()) {
            return true;
        }
        
        return $this->conn->error;
    }
}
?>
