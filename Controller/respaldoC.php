<?php
/*require_once "../Models/Respaldo.php";

class RespaldoC {
    private $modelo;

    public function __construct() {
        $this->modelo = new GenerarRespaldo();
    }

    public function descargarRespaldo() {
        $resultado = $this->modelo->generarRespaldo();

        if ($resultado['ok']) {
            // Forzar descarga
            header('Content-Description: File Transfer');
            header('Content-Type: application/sql');
            header('Content-Disposition: attachment; filename="' . $resultado['archivo'] . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . strlen($resultado['sql']));
            echo $resultado['sql'];
            exit;
        } else {
            echo "<div class='alert alert-danger text-center mt-3'>❌ {$resultado['msg']}</div>";
        }
    }
}

// Punto de entrada
if (isset($_POST['generarRespaldo'])) {
    $controller = new RespaldoC();
    $controller->descargarRespaldo();
}*/
?>
