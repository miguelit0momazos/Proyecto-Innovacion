<?php
require_once "../Models/gestionarAlumnoM.php";
require_once "../db/conexion.php";

// Crear la conexión PDO
$conexionObj = new Conexion();
$db = $conexionObj->getConexion();

class GestionAlumnoC {
    private $modelo;
    private $db;

    public function __construct($db) {
        $this->modelo = new GestionAlumnoM($db);
        $this->db = $db; // ✅ Guardamos la conexión localmente para consultas directas
    }

    /**
     * 🔹 Determina automáticamente el tipo de búsqueda:
     * 1️⃣ DNI + Fecha
     * 2️⃣ Grado + Sección + Nombre o DNI parcial
     */
    public function obtenerAsistencias($dni = '', $fecha = '', $grado = '', $seccion = '', $busqueda = '') {
        // ✅ Caso 1: búsqueda directa por DNI (con o sin fecha)
        if (!empty($dni)) {
            $resultado = $this->modelo->buscarAsistencias($dni, $fecha);
        }
        // ✅ Caso 2: búsqueda por grado, sección y nombre/DNI parcial
        elseif (!empty($grado) && !empty($seccion) && !empty($busqueda)) {
            $resultado = $this->modelo->buscarAsistencias('', '', $grado, $seccion, $busqueda);
        }
        // ❌ Si no se cumple ninguno
        else {
            return [
                'mensaje' => 'Por favor ingrese DNI y/o seleccione Grado, Sección y Nombre.',
                'datos' => []
            ];
        }

        // Validar resultado
        if (empty($resultado)) {
            return [
                'mensaje' => 'No se encontraron registros de asistencia para los filtros seleccionados.',
                'datos' => []
            ];
        }

        return ['mensaje' => '', 'datos' => $resultado];
    }

    /**
     * 🔹 Resumen general (sin filtro de fecha)
     */
    public function obtenerResumenGeneral($dni) {
        if (empty($dni)) {
            return ['total' => 0, 'tardanzas' => 0, 'faltas' => 0, 'temprano' => 0];
        }

        $sql = "SELECT a.estado_asistencia 
                FROM asistencias a
                INNER JOIN matriculados m ON a.idmatricula = m.idmatricula
                WHERE m.dniestudiante = ?";

        // ✅ Usamos la conexión del controlador (no la del modelo)
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$dni]);
        $asistencias = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $total = count($asistencias);
        $tardanzas = 0;
        $faltas = 0;
        $temprano = 0;

        foreach ($asistencias as $fila) {
            $estado = strtolower($fila['estado_asistencia'] ?? '');
            if ($estado === 'tarde') $tardanzas++;
            elseif ($estado === 'falta') $faltas++;
            elseif ($estado === 'temprano') $temprano++;
        }

        return [
            'total' => $total,
            'tardanzas' => $tardanzas,
            'faltas' => $faltas,
            'temprano' => $temprano
        ];
    }
}

// Instancia del controlador
$controller = new GestionAlumnoC($db);
?>
