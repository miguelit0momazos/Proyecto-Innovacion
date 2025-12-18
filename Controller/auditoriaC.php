<?php
require_once "../Models/AuditoriaM.php";

class AuditoriaC {
    private $modelo;

    public function __construct() {
        $db = (new Conexion())->getConexion(); 
        $this->modelo = new AuditoriaModel($db);
    }

    public function registrarSesionExitosa($usuario) {
        return $this->modelo->registrarInicioSesion($usuario);
    }

    // 🔹 Nuevo método para obtener auditoría
    public function mostrarAuditoria() {
        return $this->modelo->obtenerAuditoria();
    }
}

