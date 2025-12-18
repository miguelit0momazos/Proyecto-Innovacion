<?php
date_default_timezone_set('America/Lima');

class RegistroAsistencias
{
    
    private $conexion;

    public function __construct($db)
    {
        $this->conexion = $db;
    }

    // 🔹 Buscar alumno por código (DNI o código escaneado)
    public function buscarAlumno($codigo)
    {
        $sql = "SELECT idmatricula FROM matriculados WHERE dniestudiante = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$codigo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 🔹 Obtener modo de asistencia actual desde configuración
    private function obtenerModoAsistencia()
    {
        $sql = "SELECT valor_parametro 
                FROM configuracion_sistema 
                WHERE nombre_parametro = 'modo_asistencia' 
                  AND estado = 'Activo' 
                LIMIT 1";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultado['valor_parametro'] ?? 'presencial';
    }

    // 🔹 Registrar asistencia si no existe una hoy
    public function registrarAsistencia($idMatricula)
    {
        // Verificar si ya tiene asistencia hoy
        $sqlCheck = "SELECT idasistencia FROM asistencias WHERE idmatricula = ? AND fecha = CURDATE()";
        $stmtCheck = $this->conexion->prepare($sqlCheck);
        $stmtCheck->execute([$idMatricula]);

        if ($stmtCheck->fetch()) {
            return "ya_registrado"; // 🟡 Ya tenía asistencia hoy
        }

        // Determinar estado
        $hora_actual = date("H:i");
        $estado = ($hora_actual > "07:20") ? "Tarde" : "Temprano";

        // Obtener modalidad actual desde la configuración
        $modalidad = $this->obtenerModoAsistencia();

        // Insertar asistencia
        $sqlInsert = "INSERT INTO asistencias (idmatricula, fecha, hora, modalidad, estado_asistencia)
                      VALUES (?, CURDATE(), CURTIME(), ?, ?)";
        $stmtInsert = $this->conexion->prepare($sqlInsert);

        if ($stmtInsert->execute([$idMatricula, $modalidad, $estado])) {
            return "registrado"; // 🟢 Éxito
        } else {
            return "error"; // 🔴 Error inesperado
        }
    }

    // 🔹 Listar todas las asistencias (incluye modalidad)
    public function listarAsistencias()
    {
        $sql = "SELECT 
                    a.idasistencia,
                    m.dniestudiante,
                    m.grado,
                    m.seccion,
                    m.periodo,
                    a.hora,
                    a.fecha,
                    a.modalidad,
                    a.estado_asistencia
                FROM asistencias a
                INNER JOIN matriculados m ON a.idmatricula = m.idmatricula
                WHERE a.fecha = CURDATE()
                ORDER BY a.hora DESC";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 🔹 Listar asistencias filtradas por sección (incluye modalidad)
    public function listarAsistenciasPorGradoYSeccion($grado, $seccion)
    {
        $sql = "SELECT 
                a.idasistencia,
                m.dniestudiante,
                m.grado,
                m.seccion,
                m.periodo,
                a.hora,
                a.fecha,
                a.modalidad,
                a.estado_asistencia
            FROM asistencias a
            INNER JOIN matriculados m ON a.idmatricula = m.idmatricula
            WHERE m.grado = ? 
              AND m.seccion = ? 
              AND a.fecha = CURDATE()
            ORDER BY a.hora DESC";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$grado, $seccion]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function obtenerResumenAsistenciaDiaria()
{
    $sql = "
        SELECT 
            m.grado,
            m.seccion,
            COUNT(DISTINCT m.idmatricula) AS total_matriculados,
            SUM(
                CASE 
                    WHEN a.idasistencia IS NOT NULL
                         AND DATE(a.fecha) = CURDATE()
                THEN 1 ELSE 0 
                END
            ) AS presentes
        FROM matriculados m
        LEFT JOIN asistencias a 
            ON a.idmatricula = m.idmatricula
        GROUP BY m.grado, m.seccion
        ORDER BY m.grado, m.seccion;
    ";

    $stmt = $this->conexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    



    // =====================================================================
    //          FUNCIONES ADICIONALES PARA EL MODO VIRTUAL
    // =====================================================================

    // 🔹 Obtener la lista completa de alumnos de un grupo (para el registro manual)
    // En tu Modelo: registroAsistencia.php
    public function obtenerAlumnosPorGrupo($grado, $seccion)
    {
        $sql = "SELECT 
            m.idmatricula, 
            m.dniestudiante AS dni,
            n.nombres,
            -- Asumiendo que newusuario tiene campos separados para Apellidos:
            CONCAT(n.apellidopat, ' ', n.apellidomat) AS apellidos 
        FROM matriculados m
        INNER JOIN newususario n 
            ON m.dniestudiante = n.dni
        WHERE m.grado = ? AND m.seccion = ? 
        ORDER BY apellidos, n.nombres";

        try {
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([$grado, $seccion]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
        }
    }

    // 🔹 Insertar asistencias masivamente desde el formulario del Modo Virtual
    public function insertarLoteDeAsistencias($datosLote)
    {
        $fecha = date("Y-m-d"); // siempre usa la fecha del servidor Perú
        $modalidad = $datosLote['modalidad']; // Debe ser 'virtual'
        $asistencias = $datosLote['asistencias'];
        $registros_exitosos = 0;
        $errores = [];

        try {
            // 1. Comenzar la transacción para asegurar la integridad
            $this->conexion->beginTransaction();

            foreach ($asistencias as $idmatricula => $datos) {
                $estado = $datos['estado_asistencia'];
                // Si el estado es Presente o Falta, la hora es NULL.
                // Si es Tarde o Tarde Justificada, usamos la hora enviada.
                $hora = date("H:i:s");


                // 2. Verificar si ya existe un registro para esta matrícula en esta fecha
                $sqlCheck = "SELECT idasistencia FROM asistencias WHERE idmatricula = ? AND fecha = ?";
                $stmtCheck = $this->conexion->prepare($sqlCheck);
                $stmtCheck->execute([$idmatricula, $fecha]);

                if ($stmtCheck->fetch()) {
                    // Si ya existe, se considera un error de inserción (duplicado)
                    $errores[] = "Matrícula $idmatricula ya registrada el $fecha.";
                    continue;
                }

                // 3. Insertar el nuevo registro de asistencia
                $sqlInsert = "INSERT INTO asistencias 
                              (idmatricula, fecha, modalidad, hora, estado_asistencia)
                              VALUES (?, ?, ?, ?, ?)";

                $stmtInsert = $this->conexion->prepare($sqlInsert);

                if ($stmtInsert->execute([$idmatricula, $fecha, $modalidad, $hora, $estado])) {
                    $registros_exitosos++;
                } else {
                    $errores[] = "Error de BD al insertar $idmatricula.";
                }
            }

            // 4. Si todo salió bien (o si se manejaron los errores), confirmar
            $this->conexion->commit();

            if (!empty($errores)) {
                // Si hubo errores (duplicados, fallos de BD), informamos el éxito parcial o total
                return ['status' => 'warning', 'count' => $registros_exitosos, 'msg' => "Se registraron $registros_exitosos asistencias. Hubo " . count($errores) . " errores (posibles duplicados o fallos de BD)."];
            } else {
                return ['status' => 'success', 'count' => $registros_exitosos, 'msg' => 'Todos los registros fueron guardados exitosamente.'];
            }
        } catch (PDOException $e) {
            // Deshacer si hubo un error crítico
            $this->conexion->rollBack();
            return ['status' => 'error', 'count' => 0, 'msg' => 'Error de transacción: ' . $e->getMessage()];
        }
    }
}
