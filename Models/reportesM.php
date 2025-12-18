

<?php
date_default_timezone_set('America/Lima');

class ReportesM
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    /**
     * Total de estudiantes asistidos en el día presente
     */


    /**
     * Total de registros de asistencia (Temprano, Tarde y Falta) para el día de hoy, 
     * desglosado por estado.
     */
    public function getTotalAsistenciasHoy()
    {
        $fecha = date('Y-m-d'); // hoy

        // Consulta SQL modificada para contar por estado
        $sql = "SELECT 
                COUNT(*) AS total_registros,
                SUM(CASE WHEN a.estado_asistencia = 'Temprano' THEN 1 ELSE 0 END) AS presentes,
                SUM(CASE WHEN a.estado_asistencia = 'Tarde' THEN 1 ELSE 0 END) AS tardanzas,
                SUM(CASE WHEN a.estado_asistencia = 'Falta' THEN 1 ELSE 0 END) AS faltas
            FROM asistencias a
            JOIN matriculados m ON a.idmatricula = m.idmatricula
            WHERE DATE(a.fecha) = :fecha";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([':fecha' => $fecha]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Devolvemos un array asociativo con el desglose.
        // Usamos el operador de fusión de null (??) para asegurar que siempre haya un valor (0).
        return [
            'total_registros' => $row['total_registros'] ?? 0,
            'presentes' => $row['presentes'] ?? 0,
            'tardanzas' => $row['tardanzas'] ?? 0,
            'faltas' => $row['faltas'] ?? 0,
        ];
    }

    /**
     * Genera consulta con filtros (grado, sección, fecha)
     * Por ahora solo retorna la cantidad filtrada sin mostrar lista
     */
    public function getResumenAsistencias($fecha_inicio, $fecha_fin, $grado = null, $seccion = null)
    {
        // 1. Obtener el Total de Alumnos Matriculados para los filtros de Grado/Sección
        $sql_total = "SELECT COUNT(idmatricula) as total_alumnos FROM matriculados m WHERE 1=1";
        $params_total = [];

        if (!empty($grado)) {
            $sql_total .= " AND m.grado = :grado";
            $params_total[':grado'] = $grado;
        }
        if (!empty($seccion)) {
            $sql_total .= " AND m.seccion = :seccion";
            $params_total[':seccion'] = $seccion;
        }

        $stmt_total = $this->conexion->prepare($sql_total);
        $stmt_total->execute($params_total);
        $total_alumnos = $stmt_total->fetch(PDO::FETCH_ASSOC)['total_alumnos'] ?? 0;


        // 2. Obtener el Resumen de Asistencias (Temprano, Tarde, Falta) para el RANGO DE FECHAS
        $sql_resumen = "SELECT 
                        SUM(CASE WHEN a.estado_asistencia = 'Temprano' THEN 1 ELSE 0 END) AS presentes,
                        SUM(CASE WHEN a.estado_asistencia = 'Tarde' THEN 1 ELSE 0 END) AS tardanzas,
                        SUM(CASE WHEN a.estado_asistencia = 'Falta' THEN 1 ELSE 0 END) AS faltas
                    FROM asistencias a
                    JOIN matriculados m ON a.idmatricula = m.idmatricula
                    WHERE DATE(a.fecha) BETWEEN :fecha_inicio AND :fecha_fin"; // <-- RANGO DE FECHAS

        $params_resumen = [
            ':fecha_inicio' => $fecha_inicio,
            ':fecha_fin' => $fecha_fin
        ];

        if (!empty($grado)) {
            $sql_resumen .= " AND m.grado = :grado_res";
            $params_resumen[':grado_res'] = $grado;
        }
        if (!empty($seccion)) {
            $sql_resumen .= " AND m.seccion = :seccion_res";
            $params_resumen[':seccion_res'] = $seccion;
        }

        $stmt_resumen = $this->conexion->prepare($sql_resumen);
        $stmt_resumen->execute($params_resumen);
        $data = $stmt_resumen->fetch(PDO::FETCH_ASSOC);

        // 3. Devolver los resultados combinados
        return [
            'total_alumnos' => $total_alumnos,
            'presentes' => $data['presentes'] ?? 0,
            'tardanzas' => $data['tardanzas'] ?? 0,
            'faltas' => $data['faltas'] ?? 0,
        ];
    }

    public function getListadoAsistencias($fecha_inicio, $fecha_fin, $grado = null, $seccion = null)
    {
        $sql = "SELECT 
                u.apellidopat AS apellido_paterno,
                u.apellidomat AS apellido_materno,
                u.nombres AS nombre,
                u.dni AS dni,
                m.grado,
                m.seccion,
                a.hora,
                a.fecha,
                a.estado_asistencia,
                a.modalidad
            FROM asistencias a
            INNER JOIN matriculados m ON a.idmatricula = m.idmatricula
            INNER JOIN newususario u ON m.dniestudiante = u.dni
            WHERE DATE(a.fecha) BETWEEN :fecha_inicio AND :fecha_fin"; // <-- RANGO DE FECHAS

        $params = [
            ':fecha_inicio' => $fecha_inicio,
            ':fecha_fin' => $fecha_fin
        ];

        if (!empty($grado)) {
            $sql .= " AND m.grado = :grado";
            $params[':grado'] = $grado;
        }

        if (!empty($seccion)) {
            $sql .= " AND m.seccion = :seccion";
            $params[':seccion'] = $seccion;
        }

        // 🧩 Orden alfabético por apellido paterno, materno, nombre
        $sql .= " ORDER BY u.apellidopat ASC, u.apellidomat ASC, u.nombres ASC";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // En ReportesM.php
// ...

    /**
     * Genera un listado de asistencias agrupado por estudiante para un rango de fechas (pivoteado).
     * Ideal para el reporte semanal.
     */
    public function getListadoAsistenciasPivotado($fecha_inicio, $fecha_fin, $grado = null, $seccion = null)
    {
        // 🧩 CONSULTA CLAVE: Usa GROUP BY y MAX(CASE) para mostrar 1 alumno x fila.
        $sql = "SELECT 
                    u.apellidopat AS apellido_paterno,
                    u.apellidomat AS apellido_materno,
                    u.nombres AS nombres,
                    m.grado,
                    m.seccion,
                    
                    -- PIVOTEO: Obtiene el estado de asistencia de cada día (Lunes=2 a Viernes=6)
                    MAX(CASE WHEN DAYOFWEEK(a.fecha) = 2 THEN a.estado_asistencia END) AS Lun_Estado,
                    MAX(CASE WHEN DAYOFWEEK(a.fecha) = 3 THEN a.estado_asistencia END) AS Mar_Estado,
                    MAX(CASE WHEN DAYOFWEEK(a.fecha) = 4 THEN a.estado_asistencia END) AS Mie_Estado,
                    MAX(CASE WHEN DAYOFWEEK(a.fecha) = 5 THEN a.estado_asistencia END) AS Jue_Estado,
                    MAX(CASE WHEN DAYOFWEEK(a.fecha) = 6 THEN a.estado_asistencia END) AS Vie_Estado
                    
                FROM matriculados m
                INNER JOIN newususario u ON m.dniestudiante = u.dni
                -- LEFT JOIN es vital para incluir a alumnos que NO registraron asistencia
                LEFT JOIN asistencias a ON m.idmatricula = a.idmatricula 
                    AND DATE(a.fecha) BETWEEN :fecha_inicio AND :fecha_fin
                
                WHERE 1=1";

        $params = [
            ':fecha_inicio' => $fecha_inicio,
            ':fecha_fin' => $fecha_fin
        ];

        if (!empty($grado)) {
            $sql .= " AND m.grado = :grado";
            $params[':grado'] = $grado;
        }

        if (!empty($seccion)) {
            $sql .= " AND m.seccion = :seccion";
            $params[':seccion'] = $seccion;
        }

        // ****************** CLAVE: Agrupación ******************
        $sql .= " GROUP BY 
                    m.idmatricula, 
                    u.apellidopat, 
                    u.apellidomat, 
                    u.nombres,
                    m.grado,
                    m.seccion";

        // ****************** ORDENAMIENTO: Por Apellidos/Nombres ******************
        $sql .= " ORDER BY u.apellidopat ASC, u.apellidomat ASC, u.nombres ASC";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
