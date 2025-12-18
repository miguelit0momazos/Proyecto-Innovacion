<?php
class UsuarioModel {
    private $conexion;

    public function __construct($db) {
        $this->conexion = $db;
    }

    public function registrarUsuario($dni, $nombre, $password, $rol) {
        // 1️⃣ Verificar si el DNI ya existe
        $sqlCheck = "SELECT COUNT(*) FROM usuarios WHERE dni = ?";
        $stmtCheck = $this->conexion->prepare($sqlCheck);
        $stmtCheck->execute([$dni]);
        $existe = $stmtCheck->fetchColumn();
    
        if ($existe > 0) {
            return "duplicado";
        }
    
        // 2️⃣ Encriptar la contraseña antes de guardarla
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    
        // 3️⃣ Insertar usuario con la contraseña encriptada
        $sql = "INSERT INTO usuarios (dni, nombre, contraseña, idRol) VALUES (?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$dni, $nombre, $passwordHash, $rol]);
    
        return "exito";
    }
    
}
