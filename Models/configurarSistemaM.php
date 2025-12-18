<?php
require_once "../db/conexion.php"; 

class ConfigurarSistemaM
{
    private $db;

    public function __construct($conexion)
    {
        $this->db = $conexion;
    }

    /* ----------------------------
        1. OBTENER CONFIGURACIÓN COMPLETA
    -----------------------------*/
    // Este método reemplaza al antiguo obtenerModo() para traer todos los parámetros
    public function obtenerConfiguracion()
    {
        $sql = "SELECT nombre_parametro, valor_parametro 
                FROM configuracion_sistema
                WHERE nombre_parametro IN ('modo_asistencia', 'hora_entrada', 'tolerancia_minutos')";

        $stmt = $this->db->query($sql);
        $config = [];
        // Almacena los resultados en un array asociativo usando el nombre_parametro como clave
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $config[$row['nombre_parametro']] = $row['valor_parametro'];
        }
        return $config;
    }

    /* ----------------------------
        2. GUARDAR MODO DEL SISTEMA (Corregido)
    -----------------------------*/
    public function guardarModo($modo)
    {
        $sql = "UPDATE configuracion_sistema 
                SET valor_parametro = :modo,
                    ultima_actualizacion = NOW()
                WHERE nombre_parametro = 'modo_asistencia'"; // <-- USANDO modo_asistencia

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':modo', $modo);
        return $stmt->execute();
    }

    /* ----------------------------
        3. GUARDAR HORA DE ENTRADA
    -----------------------------*/
    public function guardarHoraEntrada($hora)
    {
        $sql = "UPDATE configuracion_sistema 
                SET valor_parametro = :hora,
                    ultima_actualizacion = NOW()
                WHERE nombre_parametro = 'hora_entrada'";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':hora', $hora);
        return $stmt->execute();
    }

    /* ----------------------------
        4. GUARDAR MINUTOS DE TOLERANCIA
    -----------------------------*/
    public function guardarTolerancia($minutos)
    {
        $sql = "UPDATE configuracion_sistema 
                SET valor_parametro = :minutos,
                    ultima_actualizacion = NOW()
                WHERE nombre_parametro = 'tolerancia_minutos'";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':minutos', $minutos, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>