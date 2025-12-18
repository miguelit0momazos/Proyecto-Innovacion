

<?php
// ¡Ajusta estas rutas relativas!
require_once 'Models/ReportesM.php';     
require_once 'Controllers/ReportesC.php'; 
// Asume que la conexión a la DB se carga en el Modelo o en un archivo global

// 1. Obtener los parámetros enviados por JavaScript
$grado = $_GET['grado'] ?? null;
$seccion = $_GET['seccion'] ?? null;
$semana = $_GET['semana'] ?? null; // e.g., '2025-W45'
$fecha_dia = $_GET['fecha_dia'] ?? null; // e.g., '2025-11-13'

// 2. Verificar que se hayan enviado los filtros mínimos
if (!$grado || !$seccion) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Faltan parámetros de grado o sección.']);
    exit;
}

// 3. Obtener los reportes filtrados llamando al Controlador
$datos_reporte = ReportesC::obtenerReporteAsistenciaAjax(
    $grado, 
    $seccion, 
    $semana, 
    $fecha_dia
);

// 4. Devolver la respuesta en formato JSON
header('Content-Type: application/json');
echo json_encode($datos_reporte);

exit;
?>  