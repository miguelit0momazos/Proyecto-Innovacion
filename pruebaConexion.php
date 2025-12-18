<?php
// --- SIMULACIÓN DE VARIABLES PHP ---
// Estas variables simulan las que vienen de la URL (GET) o del controlador
$grado_filtro = $_GET['grado'] ?? '3'; // Ejemplo de filtro activo
$seccion_filtro = $_GET['seccion'] ?? 'B';
$fecha_dia_filtro = $_GET['fecha_dia'] ?? null; // Ejemplo: filtro diario no activo
$semana_filtro = $_GET['semana'] ?? '2025-W46'; // Ejemplo: filtro semanal activo
$filtro_activo = true; // Simular que el filtro está activo

// Datos del resumen filtrado (Simulación)
$resumen_filtrado = [
    'total_alumnos' => 35,
    'presentes' => 28,
    'tardanzas' => 4,
    'faltas' => 3
];

// Datos de la tabla de listado (Simulación)
$listado_filtrado = [
    ['nombre' => 'Juan Pérez', 'grado' => '3', 'seccion' => 'B', 'estado' => 'Presente', 'fecha' => '2025-11-10'],
    ['nombre' => 'Maria López', 'grado' => '3', 'seccion' => 'B', 'estado' => 'Tardanza', 'fecha' => '2025-11-11'],
    ['nombre' => 'Carlos Gámez', 'grado' => '3', 'seccion' => 'B', 'estado' => 'Falta', 'fecha' => '2025-11-12'],
    // ... más datos simulados
];

// Simulación de los datos de la semana actual que se muestra
$semana_actual_inicio = '10/Nov';
$semana_actual_fin = '14/Nov';
$semana_anterior_url = '?semana=2025-W45&grado=3&seccion=B';
$semana_siguiente_url = '?semana=2025-W47&grado=3&seccion=B';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes de Asistencia - Prueba Visual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* Estilos básicos para las tarjetas de resumen */
        .card-summary {
            padding: 1rem;
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .card-summary h6 {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
    </style>
</head>

<body>

    <div class="container-fluid mt-4">

        <h3 class="mb-4"><i class="bi bi-file-bar-graph me-2"></i> Reporte de Asistencias</h3>

        <div class="card-summary mb-5 bg-light">
            <h5 class="mb-3"><i class="bi bi-funnel me-2"></i> Filtros de Búsqueda</h5>
            <form method="GET" action="reporte_prueba.php" class="row g-4 align-items-end">

                <div class="col-md-2">
                    <label for="grado" class="form-label">Grado</label>
                    <select id="grado" name="grado" class="form-select">
                        <option value="">Grado</option>
                        <option value="1" <?= $grado_filtro == '1' ? 'selected' : '' ?>>1º</option>
                        <option value="2" <?= $grado_filtro == '2' ? 'selected' : '' ?>>2º</option>
                        <option value="3" <?= $grado_filtro == '3' ? 'selected' : '' ?>>3º</option>
                        <option value="4" <?= $grado_filtro == '4' ? 'selected' : '' ?>>4º</option>
                        <option value="5" <?= $grado_filtro == '5' ? 'selected' : '' ?>>5º</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="seccion" class="form-label">Sección</label>
                    <select id="seccion" name="seccion" class="form-select">
                        <option value="">Sección</option>
                        <?php for ($i = 'A'; $i <= 'H'; $i++): ?>
                            <option value="<?= $i ?>" <?= $seccion_filtro == $i ? 'selected' : '' ?>><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="fecha_dia" class="form-label">Día Específico (Opcional)</label>
                    <input type="date" id="fecha_dia" name="fecha_dia" class="form-control"
                        value="<?= $fecha_dia_filtro ?? '' ?>">
                    <small class="form-text text-muted">Deja vacío si usas el filtro semanal.</small>
                </div>

                <div class="col-md-3">
                    <label for="select-semana" class="form-label">Semana (Opcional)</label>
                    <input type="week" id="select-semana" name="semana" class="form-control"
                        value="<?= $semana_filtro ?? '' ?>">
                    <small class="form-text text-muted">Deja vacío si usas el filtro diario.</small>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-danger w-100">🔍 Aplicar Filtro</button>
                </div>
            </form>
        </div>
        <?php if ($filtro_activo): ?>
            <h4 class="mb-3">Resumen del Filtro Aplicado</h4>
            <div class="row g-4 mb-5">
                <div class="col-md-3">
                    <div class="card-summary bg-info-subtle border-info">
                        <h6>Total de Alumnos</h6>
                        <p class="fs-4 fw-bold text-info"><?= $resumen_filtrado['total_alumnos'] ?? 0 ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-summary bg-success-subtle border-success">
                        <h6>Presentes</h6>
                        <p class="fs-4 fw-bold text-success"><?= $resumen_filtrado['presentes'] ?? 0 ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-summary bg-warning-subtle border-warning">
                        <h6>Tardanzas</h6>
                        <p class="fs-4 fw-bold text-warning"><?= $resumen_filtrado['tardanzas'] ?? 0 ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-summary bg-danger-subtle border-danger">
                        <h6>Faltas</h6>
                        <p class="fs-4 fw-bold text-danger"><?= $resumen_filtrado['faltas'] ?? 0 ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($filtro_activo): ?>
            <h4 class="mb-3"><i class="bi bi-list-columns-reverse me-2"></i> Listado Detallado</h4>

            <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light border rounded">
    <button class="btn btn-outline-secondary btn-sm" id="btn-semana-anterior"
        data-target-url="<?= $semana_anterior_url ?>">
        <i class="bi bi-arrow-left"></i> Semana Anterior
    </button>

    <span class="fw-bold fs-6">
        <i class="bi bi-book me-2"></i> 
        GRUPO: <?= $grado_filtro ?? '--' ?>º/<?= $seccion_filtro ?? '--' ?> 
        <span class="text-muted mx-3">|</span> 
        <i class="bi bi-calendar me-2"></i>
        SEMANA: <?= $semana_actual_inicio ?> - <?= $semana_actual_fin ?>
    </span>

    <button class="btn btn-outline-secondary btn-sm" id="btn-semana-siguiente"
        data-target-url="<?= $semana_siguiente_url ?>">
        Semana Siguiente <i class="bi bi-arrow-right"></i>
    </button>
</div>

            <div id="tabla-listado-container">
                <table class="table table-bordered table-striped table-hover small">
                    <thead class="table-dark text-center">
                        <tr>
                            <th style="width: 5%;">#</th>
                            <th style="width: 30%;">Estudiante</th>
                            <th style="width: 11%;">Lunes</th>
                            <th style="width: 11%;">Martes</th>
                            <th style="width: 11%;">Miércoles</th>
                            <th style="width: 11%;">Jueves</th>
                            <th style="width: 11%;">Viernes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($listado_filtrado) > 0): ?>
                            <?php
                            // Función auxiliar para mostrar el estado con el badge correcto
                            function render_estado($estado)
                            {
                                $estado = trim($estado);
                                $color = match (strtolower($estado)) {
                                    'temprano' => 'success',
                                    'tarde' => 'warning',
                                    'falto' => 'danger',
                                    default => 'secondary', // Usado si no hay registro (No Asistió/No Marcó)
                                };
                                $texto = match (strtolower($estado)) {
                                    'temprano' => 'Presente',
                                    'tarde' => 'Tarde',
                                    'falto' => 'Falta',
                                    default => 'N/R', // No Registrado
                                };

                                // Solo si hay un registro de asistencia válido, mostramos el badge
                                if (in_array(strtolower($estado), ['temprano', 'tarde', 'falto'])) {
                                    return '<span class="badge bg-' . $color . ' p-2 fw-bold" style="min-width: 60px;">' . $texto . '</span>';
                                }

                                // Si no hay estado (LEFT JOIN no encontró asistencia para ese día)
                                return '<span class="badge bg-secondary-subtle text-dark p-2" style="min-width: 60px;">N/R</span>';
                            }
                            ?>

                            <?php foreach ($listado_filtrado as $i => $a): ?>
                                <tr class="text-center">
                                    <td><?= $i + 1 ?></td>
                                    <td class="text-start fw-bold">
                                        <?= $a['apellido_paterno'] ?> <?= $a['apellido_materno'] ?>, <?= $a['nombres'] ?>
                                    </td>

                                    <td><?= render_estado($a['Lun_Estado'] ?? null) ?></td>

                                    <td><?= render_estado($a['Mar_Estado'] ?? null) ?></td>

                                    <td><?= render_estado($a['Mie_Estado'] ?? null) ?></td>

                                    <td><?= render_estado($a['Jue_Estado'] ?? null) ?></td>

                                    <td><?= render_estado($a['Vie_Estado'] ?? null) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">No se encontraron estudiantes matriculados en esta sección o no hay datos de asistencia para el filtro aplicado.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>