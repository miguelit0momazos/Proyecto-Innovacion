<?php
class UsuarioModel {
    private $conexion;

    public function __construct($db) {
        $this->conexion = $db;
    }

    // 🔹 Obtener usuario por DNI (para login)
    public function obtenerUsuarioPorDNI($dni) {
        $sql = "SELECT * FROM usuarios WHERE dni = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$dni]);
        return $stmt->fetch(PDO::FETCH_ASSOC); // devuelve un array con los datos del usuario o false si no existe
    }
}
?>
