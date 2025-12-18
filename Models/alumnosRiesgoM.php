<?php
/**
 * AlumnosRiesgoModel - Modelo corregido y funcional
 *
 * Reglas y decisiones aplicadas:
 * - El campo identificador real es `dni` (confirmado por ti).
 * - Las consultas acumuladas devuelven siempre la columna `cantidad_riesgo`
 *   para que la vista pueda leer un nombre consistente.
 * - Las detecciones de "consecutivas" devuelven por alumno el máximo de racha
 *   encontrado dentro del periodo (campo `cantidad_riesgo`) y la fecha final
 *   de esa racha (`ult_fecha`).
 * - Todas las consultas usan prepared statements y manejo de excepciones.
 *
 * Pega este archivo en: Models/alumnosRiesgoM.php
 */

class AlumnosRiesgoModel
{
    private $conexion;

    /**
     * @param PDO $db Conexión PDO (instancia obtenida vía (new Conexion())->getConexion()).
     */
    public function __construct(PDO $db)
    {
        $this->conexion = $db;
    }

    /**
     * Devuelve el arreglo con los cuatro tipos de riesgo.
     * Keys: faltas_consecutivas, tardanzas_consecutivas, faltas_semanales, tardanzas_semanales
     *
     * @param string $fecha_inicio Y-m-d
     * @param string $fecha_fin    Y-m-d
     * @return array
     */
    public function getAlumnosEnRiesgo(string $fecha_inicio, string $fecha_fin): array
    {
        return [
            'faltas_consecutivas'    => $this->getFaltasConsecutivas($fecha_inicio, $fecha_fin, 2),
            'tardanzas_consecutivas' => $this->getTardanzasConsecutivas($fecha_inicio, $fecha_fin, 3),
            'faltas_semanales'       => $this->getIncidenciasAcumuladas($fecha_inicio, $fecha_fin, 2, 'Falta'),
            'tardanzas_semanales'    => $this->getIncidenciasAcumuladas($fecha_inicio, $fecha_fin, 3, 'Tarde'),
        ];
    }

    // -------------------------------------------------------
    // Acumulados (faltas / tardanzas) -> devuelve cantidad_riesgo
    // -------------------------------------------------------
    /**
     * @param string $inicio
     * @param string $fin
     * @param int $min_acum
     * @param string $estado  ('Falta' o 'Tarde') - case-insensitive match in DB assumed exact text as stored
     * @return array
     */
    private function getIncidenciasAcumuladas(string $inicio, string $fin, int $min_acum, string $estado): array
    {
        $sql = "
            SELECT
                n.dni,
                n.apellidopat   AS apellido_paterno,
                n.apellidomat   AS apellido_materno,
                n.nombres       AS nombre,
                m.grado,
                m.seccion,
                COUNT(a.estado_asistencia) AS cantidad_riesgo
            FROM asistencias a
            INNER JOIN matriculados m ON a.idmatricula = m.idmatricula
            INNER JOIN newususario n ON m.dniestudiante = n.dni
            WHERE a.fecha BETWEEN :inicio AND :fin
              AND a.estado_asistencia = :estado
            GROUP BY n.dni, n.apellidopat, n.apellidomat, n.nombres, m.grado, m.seccion
            HAVING COUNT(a.estado_asistencia) >= :min_acum
            ORDER BY n.apellidopat ASC, n.apellidomat ASC, n.nombres ASC
        ";

        try {
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':inicio', $inicio);
            $stmt->bindValue(':fin', $fin);
            $stmt->bindValue(':estado', $estado);
            $stmt->bindValue(':min_acum', $min_acum, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("AlumnosRiesgoModel::getIncidenciasAcumuladas error ({$estado}): " . $e->getMessage());
            return [];
        }
    }

    // -------------------------------------------------------
    // Consecutivas: detectan rachas (máximo de entradas consecutivas)
    // -------------------------------------------------------

    /**
     * Detecta rachas de 'Falta' dentro del periodo y devuelve, por alumno,
     * el máximo de faltas consecutivas encontradas y la fecha final de la racha.
     *
     * Resultado por elemento:
     * [
     *   'dni' => '12345678',
     *   'apellido_paterno' => 'PATERNO',
     *   'apellido_materno' => 'MATERNO',
     *   'nombre' => 'NOMBRES',
     *   'grado' => '3A',
     *   'seccion' => 'B',
     *   'cantidad_riesgo' => 2,       // máximo consecutivas encontradas
     *   'ult_fecha' => '2025-11-14'   // fecha final de la racha
     * ]
     *
     * @param string $fecha_inicio
     * @param string $fecha_fin
     * @param int $min_consecutivas
     * @return array
     */
    public function getFaltasConsecutivas(string $fecha_inicio, string $fecha_fin, int $min_consecutivas): array
    {
        return $this->getConsecutivasGenericas($fecha_inicio, $fecha_fin, 'Falta', $min_consecutivas);
    }

    /**
     * Detecta rachas de 'Tarde' dentro del periodo.
     *
     * @param string $inicio
     * @param string $fin
     * @param int $min_consecutivas
     * @return array
     */
    private function getTardanzasConsecutivas(string $inicio, string $fin, int $min_consecutivas): array
    {
        return $this->getConsecutivasGenericas($inicio, $fin, 'Tarde', $min_consecutivas);
    }

    /**
     * Lógica genérica para detectar consecutivas por estado específico.
     * Devuelve un listado único por alumno con su máximo de racha encontrada.
     *
     * @param string $inicio
     * @param string $fin
     * @param string $estadoObjetivo  'Falta' o 'Tarde'
     * @param int $minNecesarias
     * @return array
     */
    private function getConsecutivasGenericas(string $inicio, string $fin, string $estadoObjetivo, int $minNecesarias): array
    {
        $sql = "
            SELECT
                n.dni,
                n.apellidopat   AS apellido_paterno,
                n.apellidomat   AS apellido_materno,
                n.nombres       AS nombre,
                m.grado,
                m.seccion,
                a.estado_asistencia,
                a.fecha
            FROM asistencias a
            INNER JOIN matriculados m ON a.idmatricula = m.idmatricula
            INNER JOIN newususario n ON m.dniestudiante = n.dni
            WHERE a.fecha BETWEEN :inicio AND :fin
            ORDER BY n.dni ASC, a.fecha ASC
        ";

        try {
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':inicio', $inicio);
            $stmt->bindValue(':fin', $fin);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("AlumnosRiesgoModel::getConsecutivasGenericas SQL error: " . $e->getMessage());
            return [];
        }

        $results = [];
        $currentDni = null;
        $currentRacha = 0;
        $maxRachaForStudent = 0;
        $ultFechaMaxRacha = null;

        foreach ($rows as $r) {
            // defensivo: aseguramos que dni y estado existen
            $dni = $r['dni'] ?? null;
            $estado = $r['estado_asistencia'] ?? null;
            $fecha = $r['fecha'] ?? null;

            if ($dni === null) {
                // registro mal formado, lo ignoramos
                continue;
            }

            // Si cambió de alumno, evaluamos y reiniciamos estado
            if ($currentDni !== $dni) {
                // si el alumno anterior alcanzó el mínimo, lo añadimos
                if ($currentDni !== null && $maxRachaForStudent >= $minNecesarias) {
                    $results[] = [
                        'dni' => $currentDni,
                        'apellido_paterno' => $prev_apellido_paterno ?? '',
                        'apellido_materno' => $prev_apellido_materno ?? '',
                        'nombre' => $prev_nombre ?? '',
                        'grado' => $prev_grado ?? '',
                        'seccion' => $prev_seccion ?? '',
                        'cantidad_riesgo' => $maxRachaForStudent,
                        'ult_fecha' => $ultFechaMaxRacha,
                    ];
                }

                // reiniciar variables para nuevo alumno
                $currentDni = $dni;
                $currentRacha = 0;
                $maxRachaForStudent = 0;
                $ultFechaMaxRacha = null;

                // almacenar info del alumno para usarla si pasa el umbral
                $prev_apellido_paterno = $r['apellido_paterno'] ?? '';
                $prev_apellido_materno = $r['apellido_materno'] ?? '';
                $prev_nombre = $r['nombre'] ?? '';
                $prev_grado = $r['grado'] ?? '';
                $prev_seccion = $r['seccion'] ?? '';
            }

            // si el registro coincide con el estado buscado, incrementamos racha
            if ($estado === $estadoObjetivo) {
                $currentRacha++;
                // si esta racha supera el máximo guardado, actualizamos
                if ($currentRacha > $maxRachaForStudent) {
                    $maxRachaForStudent = $currentRacha;
                    $ultFechaMaxRacha = $fecha;
                }
            } else {
                // cualquier otro estado rompe la racha
                $currentRacha = 0;
            }
        }

        // Al finalizar el loop, validar el último alumno
        if ($currentDni !== null && $maxRachaForStudent >= $minNecesarias) {
            $results[] = [
                'dni' => $currentDni,
                'apellido_paterno' => $prev_apellido_paterno ?? '',
                'apellido_materno' => $prev_apellido_materno ?? '',
                'nombre' => $prev_nombre ?? '',
                'grado' => $prev_grado ?? '',
                'seccion' => $prev_seccion ?? '',
                'cantidad_riesgo' => $maxRachaForStudent,
                'ult_fecha' => $ultFechaMaxRacha,
            ];
        }

        return $results;
    }

    // -------------------------------------------------------
    // Historial simulado (queda igual)
    // -------------------------------------------------------
    public function getHistorialRiesgoResumen(int $num = 5): array
    {
        $week = (int)date('W');
        $historial = [];
        for ($i = 1; $i <= $num; $i++) {
            $w = $week - $i;
            if ($w <= 0) $w += 52;
            $historial[] = [
                'semana' => $w,
                'faltas' => rand(0, 5),
                'tardanzas_c' => rand(0, 3),
                'alumnos_total' => rand(0, 7)
            ];
        }
        return $historial;
    }
}
