<?php

require_once "../db/conexion.php"; 
require_once '../Models/alumnosRiesgoM.php'; 

class RiesgoController {

    private $model;
    private $db;

    public function __construct() {

        // 🔥 Crear la conexión REAL igual que en tus otros controllers
        $this->db = (new Conexion())->getConexion();

        if (!$this->db) {
            throw new Exception("❌ Error: No se pudo obtener la conexión a la base de datos.");
        }

        // Inicializar el modelo
        $this->model = new AlumnosRiesgoModel($this->db);
    }

    // ==============================================================
    // MÉTODOS PARA LA VISTA
    // ==============================================================

    public function faltasConsecutivas($year, $week) {
        $fecha_inicio = date('Y-m-d', strtotime("$year-W$week"));
        $fecha_fin = date('Y-m-d', strtotime("$year-W$week +4 days"));
        return $this->model->getAlumnosEnRiesgo($fecha_inicio, $fecha_fin)['faltas_consecutivas'] ?? [];
    }

    public function tardanzasConsecutivas($year, $week) {
        $inicio = date('Y-m-d', strtotime("$year-W$week"));
        $fin = date('Y-m-d', strtotime("$year-W$week +4 days"));
        return $this->model->getAlumnosEnRiesgo($inicio, $fin)['tardanzas_consecutivas'] ?? [];
    }

    public function faltasSemana($year, $week) {
        $inicio = date('Y-m-d', strtotime("$year-W$week"));
        $fin = date('Y-m-d', strtotime("$year-W$week +4 days"));
        return $this->model->getAlumnosEnRiesgo($inicio, $fin)['faltas_semanales'] ?? [];
    }

    public function tardanzasSemana($year, $week) {
        $inicio = date('Y-m-d', strtotime("$year-W$week"));
        $fin = date('Y-m-d', strtotime("$year-W$week +4 days"));
        return $this->model->getAlumnosEnRiesgo($inicio, $fin)['tardanzas_semanales'] ?? [];
    }

    public function historial() {
        return $this->model->getHistorialRiesgoResumen(5);
    }
}

?>
