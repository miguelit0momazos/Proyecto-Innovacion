<?php
class CursosM {

    private $conexion;

    public function __construct($db){
        $this->conexion = $db;
    }

    // Obtener todos los cursos
    public function obtenerCursos() {
        $sql = "SELECT * FROM cursos ORDER BY descripcion";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener los cursos de un docente
    public function obtenerCursosDocente($idUsuario){
        $sql = "SELECT idCurso FROM docente_cursos WHERE idUsuario = :id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":id", $idUsuario);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Quitar todos los cursos asignados
    public function eliminarCursosDocente($idUsuario){
        $sql = "DELETE FROM docente_cursos WHERE idUsuario = :id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":id", $idUsuario);
        return $stmt->execute();
    }

    // Asignar curso al docente
    public function asignarCursoDocente($idUsuario, $idCurso){
        $sql = "INSERT INTO docente_cursos (idUsuario, idCurso) VALUES (:u,:c)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":u", $idUsuario);
        $stmt->bindParam(":c", $idCurso);
        return $stmt->execute();
    }
}
