<?php
/*class GenerarRespaldo {
    private $host = "localhost";
    private $usuario = "root";
    private $password = "makako123";
    private $db = "asisteccias";

    public function generarRespaldo() {
        $nombreArchivo = "respaldo_" . date("Ymd_His") . ".sql";
        $rutaTemporal = __DIR__ . DIRECTORY_SEPARATOR . $nombreArchivo; // Guarda en la carpeta del modelo

        // Ruta completa de mysqldump en XAMPP Windows
        $rutaMysqldump = '"C:\xampp\mysql\bin\mysqldump.exe"';

        // Comando mysqldump
        $comando = "$rutaMysqldump --user={$this->usuario} --password={$this->password} --host={$this->host} {$this->db} > \"$rutaTemporal\"";

        system($comando, $resultado);

        if ($resultado === 0 && file_exists($rutaTemporal)) {
            // Forzar descarga
            header('Content-Description: File Transfer');
            header('Content-Type: application/sql');
            header('Content-Disposition: attachment; filename="' . basename($rutaTemporal) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($rutaTemporal));
            readfile($rutaTemporal);
            unlink($rutaTemporal); // Elimina el archivo temporal
            exit;
        } else {
            echo "❌ Error al ejecutar mysqldump.";
            return false;
        }
    }
}

?>
