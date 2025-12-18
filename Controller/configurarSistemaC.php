<?php
require_once "../db/conexion.php";
require_once "../Models/configurarSistemaM.php";

class ConfigurarSistemaC {
    private $modelo;

    public function __construct() {
        $db = (new Conexion())->getConexion();
        $this->modelo = new ConfigurarSistemaM($db);
    }
    
    /* ----------------------------
        OBTENER CONFIGURACIÓN (TODOS LOS PARÁMETROS)
    -----------------------------*/
    public function obtenerConfiguracion() {
        return $this->modelo->obtenerConfiguracion(); // Llama al nuevo método del modelo
    }

    /* ----------------------------
        GUARDAR LOS TRES PARÁMETROS
    -----------------------------*/
    public function guardarParametros($post) {
        if (isset($post['modo'], $post['hora_entrada'], $post['tolerancia_minutos'])) {
            
            $modo = $post['modo'];
            $hora_entrada = $post['hora_entrada'];
            // Aseguramos que sea un entero
            $tolerancia_minutos = (int)$post['tolerancia_minutos']; 

            // 1. Guardar Modo
            $res1 = $this->modelo->guardarModo($modo);
            
            // 2. Guardar Hora
            $res2 = $this->modelo->guardarHoraEntrada($hora_entrada);
            
            // 3. Guardar Tolerancia
            $res3 = $this->modelo->guardarTolerancia($tolerancia_minutos);

            if ($res1 && $res2 && $res3) {
                return "<div class='alert alert-success mt-3 text-center'>
                            ✅ Todos los parámetros del sistema han sido actualizados correctamente.
                        </div>";
            }
        }
        return "<div class='alert alert-danger mt-3 text-center'>
                    ❌ Error al actualizar uno o más parámetros del sistema.
                </div>";
    }

    // ... (Mantén tu método generarRespaldo si lo necesitas)
}
?>