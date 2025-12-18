<?php
require_once "../db/conexion.php";

header('Content-Type: application/json; charset=utf-8');

try {
    // Crear conexión
    $db = (new Conexion())->getConexion();

    // Capturar parámetros
    $grado = $_GET['grado'] ?? '';
    $seccion = $_GET['seccion'] ?? '';
    $busqueda = trim($_GET['q'] ?? '');

    // Validaciones básicas
    if (empty($grado) || empty($seccion) || empty($busqueda)) {
        echo json_encode([]);
        exit;
    }

    // Registrar en log (para depurar)
    error_log("🔎 AJAX buscarAlumno -> Grado: $grado, Seccion: $seccion, Busqueda: $busqueda");

    // Consulta SQL — traer solo coincidencias del grado y sección
    $sql = "
        SELECT 
            n.dni,
            CONCAT(n.apellidopat, ' ', n.apellidomat, ', ', n.nombres) AS nombre_completo
        FROM newususario n
        INNER JOIN matriculados m ON n.dni = m.dniestudiante
        WHERE m.grado = :grado 
          AND m.seccion = :seccion
          AND (
              n.apellidopat LIKE :busqueda
              OR n.apellidomat LIKE :busqueda
              OR n.nombres LIKE :busqueda
              OR n.dni LIKE :busqueda
          )
        ORDER BY n.apellidopat ASC, n.apellidomat ASC, n.nombres ASC
        LIMIT 10
    ";

    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':grado' => $grado,
        ':seccion' => $seccion,
        ':busqueda' => "%$busqueda%"
    ]);

    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Respuesta normal (sin debug extra)
    echo json_encode($resultados ?: []);

} catch (Throwable $e) {
    // Devuelve error si algo falla
    error_log("❌ Error en buscarAlumnoAjax.php: " . $e->getMessage());
    echo json_encode(['error' => 'Error en la búsqueda: ' . $e->getMessage()]);
}
