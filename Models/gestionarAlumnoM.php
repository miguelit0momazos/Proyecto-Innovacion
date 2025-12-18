<?php
class GestionAlumnoM {
    private $conexion;

    public function __construct($db) {
        $this->conexion = $db;
    }

    /**
     * Buscar asistencias por combinaciones:
     * - DNI (opcional) + Fecha (opcional)
     * - Grado + Sección + Nombre o DNI parcial (opcional fecha)
     *
     * Devuelve un array con las filas encontradas (puede estar vacío).
     */
    public function buscarAsistencias($dni = '', $fecha = '', $grado = '', $seccion = '', $busqueda = '') {
        $sql = "SELECT 
                    n.apellidopat,
                    n.apellidomat,
                    n.nombres,
                    m.dniestudiante,
                    m.grado,
                    m.seccion,
                    a.hora,
                    a.fecha,
                    a.estado_asistencia
                FROM asistencias a
                INNER JOIN matriculados m ON a.idmatricula = m.idmatricula
                INNER JOIN newususario n ON m.dniestudiante = n.dni
                WHERE 1 = 1";
    
        $params = [];
    
        // 🔹 Caso 1: DNI + Fecha
        if (!empty($dni) && !empty($fecha)) {
            $sql .= " AND m.dniestudiante = ? AND DATE(a.fecha) = ?";
            $params[] = $dni;
            $params[] = $fecha;
        } 
        // 🔹 Caso 2: Grado + Sección + Nombre/DNI parcial
        elseif (!empty($grado) && !empty($seccion) && !empty($busqueda)) {
            $sql .= " AND m.grado = ? AND m.seccion = ? 
                      AND (n.nombres LIKE ? OR n.apellidopat LIKE ? OR n.apellidomat LIKE ? OR m.dniestudiante LIKE ?)";
            $like = "%$busqueda%";
            array_push($params, $grado, $seccion, $like, $like, $like, $like);
        }
    
        $sql .= " ORDER BY n.apellidopat ASC, n.apellidomat ASC, n.nombres ASC";
    
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
}
?>
