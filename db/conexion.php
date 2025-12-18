<?php
class Conexion {
    private $host = "localhost";
    private $dbname = "asistencias"; // cambia si tu base tiene otro nombre
    private $user = "root";
    private $pass = "makako123"; // o tu contraseña si tiene
    private $conexion;  

    public function __construct() {
        try {
            $this->conexion = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
                $this->user,
                $this->pass
            );
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("❌ Error de conexión: " . $e->getMessage());
        }
    }

    // ✅ ESTE ES EL MÉTODO QUE FALTABA
    public function getConexion() {
        return $this->conexion;
    }
}
?>
