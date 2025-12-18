<?php
class GestionarUsuariosM
{
    private $conexion;

    public function __construct($db)
    {
        $this->conexion = $db;
    }

    // Obtener todos los usuarios registrados
    public function obtenerUsuarios()
    {
        $sql = "SELECT u.idUsuario, u.nombre, u.dni, u.estado, u.idRol, r.nombreRol 
        FROM usuarios u 
        INNER JOIN roles r ON u.idRol = r.idRol";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function actualizarUsuario($idUsuario, $nombre, $dni, $idRol, $estado, $contraseña = null)
    {
        if (!empty($contraseña)) {

            $sql = "UPDATE usuarios 
                SET nombre = :nombre, 
                    dni = :dni, 
                    idRol = :idRol, 
                    estado = :estado, 
                    contraseña = :pass
                WHERE idUsuario = :idUsuario";

            $stmt = $this->conexion->prepare($sql);
            $hash = password_hash($contraseña, PASSWORD_DEFAULT);
            $stmt->bindParam(':pass', $hash);
        } else {
            $sql = "UPDATE usuarios 
                SET nombre = :nombre, 
                    dni = :dni, 
                    idRol = :idRol, 
                    estado = :estado
                WHERE idUsuario = :idUsuario";

            $stmt = $this->conexion->prepare($sql);
        }

        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':dni', $dni);
        $stmt->bindParam(':idRol', $idRol);
        $stmt->bindParam(':estado', $estado);
        $stmt->bindParam(':idUsuario', $idUsuario, PDO::PARAM_INT);

        return $stmt->execute();
    }




    // Marcar usuario como inactivo
    public function desactivarUsuario($idUsuario)
    {
        $sql = "UPDATE usuarios SET estado = 'Inactivo' WHERE idUsuario = :idUsuario";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':idUsuario', $idUsuario, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Eliminar usuario permanentemente
    public function eliminarUsuario($idUsuario)
    {
        $sql = "DELETE FROM usuarios WHERE idUsuario = :idUsuario";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':idUsuario', $idUsuario, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
