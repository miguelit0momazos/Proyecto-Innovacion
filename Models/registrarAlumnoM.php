<?php
class registrarAlumnoM {

    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    // ================================
    // 1. Verificar si alumno existe
    // ================================
    public function alumnoExiste($dni) {
        $sql = "SELECT dni FROM newusuario WHERE dni = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$dni]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;
    }

    // ================================
    // 2. Registrar alumno (newusuario)
    // ================================
    public function registrarEnUsuarios($dni, $nom, $ape, $fechaNac, $sexo, $celular) {

        $sql = "INSERT INTO newusuario 
                (dni, nombres, apellidopat, apellidomat, fechanacimiento, sexo, celular, fechaRegistro)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$dni, $nom, $ape, '', $fechaNac, $sexo, $celular]);
    }

    // ================================
    // 3. Verificar si ya está matriculado
    // ================================
    public function estaMatriculado($dni, $year) {
        $sql = "SELECT idmatricula FROM matriculados WHERE dniestudiante = ? AND periodo = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$dni, $year]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;
    }

    // ================================
    // 4. Matricular alumno
    // ================================
    public function registrarMatricula($dni, $grado, $seccion, $periodo) {
        $sql = "INSERT INTO matriculados (dniestudiante, grado, seccion, periodo)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$dni, $grado, $seccion, $periodo]);
    }
}
?>
