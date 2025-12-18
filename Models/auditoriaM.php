<?php
require_once "../db/conexion.php";

class AuditoriaModel {
    private $conexion;

    public function __construct($db) {
        $this->conexion = $db;
    }

    public function registrarInicioSesion($usuario) {
        // Detectar navegador simplificado
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $navegador = 'Desconocido';
        if (strpos($userAgent, 'Chrome') !== false) $navegador = 'Chrome';
        elseif (strpos($userAgent, 'Firefox') !== false) $navegador = 'Firefox';
        elseif (strpos($userAgent, 'Edge') !== false) $navegador = 'Edge';
        elseif (strpos($userAgent, 'Opera') !== false) $navegador = 'Opera';
        elseif (strpos($userAgent, 'Safari') !== false && strpos($userAgent, 'Chrome') === false) $navegador = 'Safari';

        // Detectar sistema operativo simplificado
        $so = 'Desconocido';
        if (strpos($userAgent, 'Windows') !== false) $so = 'Windows';
        elseif (strpos($userAgent, 'Linux') !== false) $so = 'Linux';
        elseif (strpos($userAgent, 'Mac') !== false) $so = 'MacOS';
        elseif (strpos($userAgent, 'Android') !== false) $so = 'Android';
        elseif (strpos($userAgent, 'iPhone') !== false) $so = 'iOS';

        // IP original
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'Desconocida';
        
        // --- INICIO: Lógica de simplificación y estandarización de IP ---
        $ip_simplificada = $ip;

        // 1. Estandarizar IP de desarrollo (::1) a 127.0.0.1 (lo que deseas ver)
        if ($ip === '::1') {
            $ip = '127.0.0.1'; 
        }

        // 2. Manejar IPv4 (incluye 127.0.0.1)
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            // Guarda IPs IPv4 (como 127.0.0.1) tal cual, ya son cortas.
            $ip_simplificada = $ip;
        } 
        // 3. Manejar IPv6 largas (para hosting)
        elseif (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            // Si es IPv6 (en producción) y es muy larga, la acortamos
            if (strlen($ip) > 15) { 
                 $ip_simplificada = substr($ip, 0, 15) . '...';
            } else {
                 $ip_simplificada = $ip; // Guarda IPv6 cortas
            }
        } else {
            // 4. Acortar cualquier otra IP muy larga (si no pudo ser validada)
            if (strlen($ip) > 15) {
                $ip_simplificada = substr($ip, 0, 15) . '...';
            }
        }
        // --- FIN: Lógica de simplificación y estandarización de IP ---

        $sql = "INSERT INTO auditoria_sesiones (usuario, fecha_hora, ip, navegador, sistema_operativo)
                VALUES (?, NOW(), ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        // Usamos la IP simplificada
        return $stmt->execute([$usuario, $ip_simplificada, $navegador, $so]);
    }

    public function obtenerAuditoria() {
        $sql = "SELECT * FROM auditoria_sesiones ORDER BY fecha_hora DESC";
        $stmt = $this->conexion->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
}