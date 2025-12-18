<?php
class ExportarM {
    private $conexion;

    public function __construct($db) {
        $this->conexion = $db;
    }

    /**
     * Obtiene asistencias filtradas por mes, grado y sección.
     * El DNI se incluye para la correcta agrupación en el frontend.
     */
    public function obtenerAsistenciasPorMes($grado, $seccion, $mes) {
        $sql = "SELECT 
                        n.dni,                 
                        n.apellidopat,
                        n.apellidomat,
                        n.nombres,
                        m.grado,
                        m.seccion,
                        a.fecha,
                        a.estado_asistencia
                FROM asistencias a
                INNER JOIN matriculados m ON a.idmatricula = m.idmatricula
                INNER JOIN newususario n ON m.dniestudiante = n.dni
                WHERE m.grado = ? 
                  AND m.seccion = ?
                  AND DATE_FORMAT(a.fecha, '%Y-%m') = ?
                ORDER BY n.apellidopat, n.apellidomat, n.nombres, a.fecha";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$grado, $seccion, $mes]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>