<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "4126";
    private $db = "gastrobase";
    private $conexion;

    public function getConnection()
    {
        $this->conexion = null;

        try {
            $this->conexion = new mysqli($this->host, $this->user, $this->pass, $this->db);

            if ($this->conexion->connect_error) {
                die("Error de conexión a la base de datos: " . $this->conexion->connect_error);
            }

            $this->conexion->set_charset("utf8");
        } catch (Exception $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }

        return $this->conexion;
    }
}
?>