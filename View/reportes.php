<?php
require_once "../db/conexion.php";
require_once "../Controller/reportesC.php";

$db = new Conexion();
$conexion = $db->getConexion();
$controller = new ReportesC($conexion);

// 1. Bloque de Totales ABSOLUTOS (NO afectado por el filtro)
// Muestra siempre el estado de hoy, al igual que ahora.
$totalAsistenciasHoy = $controller->obtenerTotalAsistenciasHoy();

// 2. Variables para el Bloque FILTRADO
$resumen_filtrado = null;
$listado_filtrado = [];
$filtro_activo = false;
$grado_filtro = $_GET['grado'] ?? null;
$seccion_filtro = $_GET['seccion'] ?? null;
// Variables de fecha según el formulario final (fecha_dia y semana)
$fecha_dia_filtro = $_GET['fecha_dia'] ?? null;
$semana_filtro = $_GET['semana'] ?? null;
$rango_fechas = null; // Variable para almacenar el rango calculado


// ... Tu lógica actual
// 3. Lógica para determinar si se aplicó un filtro (Punto 2)
if (!empty($grado_filtro) || !empty($seccion_filtro) || !empty($fecha_dia_filtro) || !empty($semana_filtro)) {

  $filtro_activo = true;

  // Calcula el rango de fechas (inicio y fin) usando la lógica del controlador.
  $rango_fechas = $controller->calcularRangoFechas();

  // Cargar datos filtrados. ¡Ahora pasamos el rango al Controlador!
  $resumen_filtrado = $controller->obtenerResumenAsistencias($rango_fechas);
  $listado_filtrado = $controller->obtenerListadoAsistencias($rango_fechas);
}



// Esta sintaxis comprueba si $rango_fechas existe Y si ['inicio'] existe.
// Si no existe, usa un valor 'falsey' (como null o un string vacío)
$inicio = $rango_fechas['inicio'] ?? null;
$fin = $rango_fechas['fin'] ?? null;

// Línea 41 corregida
$semana_actual_inicio = $inicio ? date('d/M', strtotime($inicio)) : '--';

// Línea 42 corregida
$semana_actual_fin = $fin ? date('d/M', strtotime($fin)) : '--';

// La URL de la semana siguiente/anterior debe recalcular el parámetro de semana.
// Esto es complejo en PHP, pero por ahora, para la simulación, usaremos el valor de la prueba:
$semana_anterior_url = "reportes.php?semana=PREV_SEMANA&grado={$grado_filtro}&seccion={$seccion_filtro}";
$semana_siguiente_url = "reportes.php?semana=NEXT_SEMANA&grado={$grado_filtro}&seccion={$seccion_filtro}";
// NOTA: Estas URLs se re-generarán correctamente en el script AJAX.
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Informes de Asistencia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles/reportes.css">


</head>

<body>

  <!-- Header -->
  <header class="d-flex justify-content-between align-items-center p-3">
    <div class="d-flex align-items-center">
      <!-- 🔹 Logo institucional -->
      <img src="../img/logo.jpg" alt="Logo IE" class="logo-ie">
      <h4 class="m-0">Informes de Asistencia</h4>
    </div>

    <!-- 🔹 Usuario -->
    <div class="dropdown">
      <button class="btn btn-light dropdown-toggle" type="button" id="dropdownUser" data-bs-toggle="dropdown">
        👤 Usuario
      </button>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="#">⚙ Ajustes</a></li>
        <li><a class="dropdown-item" href="#">🔒 Cerrar sesión</a></li>
      </ul>
    </div>
  </header>



  <div class="container-fluid">

    <div class="row">
      <!-- Sidebar -->
      <div class="d-flex justify-content-center gap-3 mb-4 mt-4">
        <button id="btn-vista-dia" class="btn btn-outline-primary active">
          📅 Reporte del Día
        </button>

        <button id="btn-vista-analitica" class="btn btn-outline-secondary">
          📊 Análisis Estadístico
        </button>
      </div>


      <nav class="col-md-2 sidebar d-flex flex-column justify-content-between">
        <div class="p-3">
          <!-- Logo y nombre institucional -->

          <!-- Botón volver -->
          <button onclick="location.href='inicio.php'" class="btn btn-volver fw-semibold">
            🏠 Volver al inicio
          </button>

          <!-- Título de opciones -->
          <h5 class="mt-4 mb-3 text-uppercase text-secondary fw-bold small">Panel de Control</h5>

          <!-- Lista de opciones -->
          <ul class="list-unstyled">
            <li class="mb-2">
              <a href="asistencia.php" class="btn btn-option w-100 text-start">
                📋 Lista de Asistencias
              </a>
            </li>
            <li class="mb-2">
              <a href="exportar.php" class="btn btn-option w-100 text-start">
                📤 Exportar Resultados
              </a>
            </li>
            <li class="mb-2">
              <a href="gestionarAlumno.php" class="btn btn-option w-100 text-start">
                👨‍🏫 Gestión de Estudiantes
              </a>
            </li>
            <li class="mb-2">
              <a href="informes.php" class="btn btn-option w-100 text-start active">
                📊 Informes
              </a>
            </li>
          </ul>
        </div>

        <!-- Zona inferior -->
        <div class="p-3 border-top small text-muted text-center">
          <p class="mb-1">📅 Año escolar 2025</p>
          <p class="mb-0">© IE Mercedes Cabello</p>
        </div>
      </nav>



      <!-- Contenido principal -->
      <main class="col-md-10 p-4" id="vista-dia">
        <!-- Total estudiantes -->
        <div class="row g-4 mb-5">

          <div class="row g-4 mb-5">

            <div class="col-md-3">
              <div class="card-summary card h-100 bg-secondary-subtle shadow-sm border-secondary p-3">
                <h6 class="text-secondary fw-semibold mb-2">Total de Registros Hoy</h6>
                <p class="fs-2 mb-0 fw-bold text-secondary"><?= $totalAsistenciasHoy['total_registros'] ?? 0 ?></p>
                <small class="text-secondary">Total de eventos (Presente, Tarde, Falta).</small>
              </div>
            </div>

            <div class="col-md-3">
              <div class="card-summary card h-100 bg-success-subtle shadow-sm border-success p-3">
                <h6 class="text-success fw-semibold mb-2">Presentes (Temprano)</h6>
                <p class="fs-2 mb-0 fw-bold text-success"><?= $totalAsistenciasHoy['presentes'] ?? 0 ?></p>
                <small class="text-success">Alumnos que llegaron a tiempo.</small>
              </div>
            </div>

            <div class="col-md-3">
              <div class="card-summary card h-100 bg-warning-subtle shadow-sm border-warning p-3">
                <h6 class="text-warning fw-semibold mb-2">Tardanzas Hoy</h6>
                <p class="fs-2 mb-0 fw-bold text-warning"><?= $totalAsistenciasHoy['tardanzas'] ?? 0 ?></p>
                <small class="text-warning">Alumnos que llegaron tarde.</small>
              </div>
            </div>

            <div class="col-md-3">
              <div class="card-summary card h-100 bg-danger-subtle shadow-sm border-danger p-3">
                <h6 class="text-danger fw-semibold mb-2">Faltas Hoy</h6>
                <p class="fs-2 mb-0 fw-bold text-danger"><?= $totalAsistenciasHoy['faltas'] ?? 0 ?></p>
                <small class="text-danger">Alumnos que no registraron ingreso.</small>
              </div>
            </div>
          </div>

          <!-- Filtros -->
          <div class="card-summary mb-5">
            <h5 class="mb-3">Filtros de Búsqueda</h5>
            <form method="GET" action="reportes.php" class="row g-4 align-items-end">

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
                  <option value="A" <?= $seccion_filtro == 'A' ? 'selected' : '' ?>>A</option>
                  <option value="B" <?= $seccion_filtro == 'B' ? 'selected' : '' ?>>B</option>
                  <option value="C" <?= $seccion_filtro == 'C' ? 'selected' : '' ?>>C</option>
                  <option value="D" <?= $seccion_filtro == 'D' ? 'selected' : '' ?>>D</option>
                  <option value="E" <?= $seccion_filtro == 'E' ? 'selected' : '' ?>>E</option>
                  <option value="F" <?= $seccion_filtro == 'F' ? 'selected' : '' ?>>F</option>
                  <option value="G" <?= $seccion_filtro == 'G' ? 'selected' : '' ?>>G</option>
                  <option value="H" <?= $seccion_filtro == 'H' ? 'selected' : '' ?>>H</option>
                </select>
              </div>

              <div class="col-md-3">
                <label for="fecha_dia" class="form-label">Día Específico (Opcional)</label>
                <input type="date" id="fecha_dia" name="fecha_dia" class="form-control"
                  value="<?= $_GET['fecha_dia'] ?? '' ?>">
                <small class="form-text text-muted">Deja vacío si usas el filtro semanal.</small>
              </div>

              <div class="col-md-3">
                <label for="select-semana" class="form-label">Semana (Opcional)</label>
                <input type="week" id="select-semana" name="semana" class="form-control"
                  value="<?= $_GET['semana'] ?? '' ?>">
                <small class="form-text text-muted">Deja vacío si usas el filtro diario.</small>
              </div>

              <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-danger w-100">🔍 Aplicar Filtro</button>
              </div>
            </form>
          </div>

          <!-- Resumen -->
          <div class="row g-4">
            <div class="col-md-3">
              <div class="card-summary">
                <h6>Total de Alumnos</h6>
                <p class="fs-4"><?= $resumen_filtrado['total_alumnos'] ?? 0 ?></p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card-summary">
                <h6>Presentes</h6>
                <p class="fs-4 text-success"><?= $resumen_filtrado['presentes'] ?? 0 ?></p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card-summary">
                <h6>Tardanzas</h6>
                <p class="fs-4 text-warning"><?= $resumen_filtrado['tardanzas'] ?? 0 ?></p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card-summary">
                <h6>Faltas</h6>
                <p class="fs-4 text-danger"><?= $resumen_filtrado['faltas'] ?? 0 ?></p>
              </div>
            </div>
          </div>

          <!-- Tabla -->
          <div class="table-responsive mt-4">
            <?php
            // Condición para usar la tabla agrupada semanal: Si se ha elegido el filtro semanal.
            // Si se elige 'fecha_dia', la tabla de detalle actual es más adecuada.
            $es_modo_semanal = !empty($semana_filtro) && empty($fecha_dia_filtro);
            ?>

            <?php if ($es_modo_semanal && $filtro_activo): ?>

              <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light border rounded">
                <button class="btn btn-outline-secondary btn-sm" id="btn-semana-anterior" data-target-url="<?= $semana_anterior_url ?>">
                  <i class="bi bi-arrow-left"></i> Semana Anterior
                </button>

                <span class="fw-bold fs-6">
                  <i class="bi bi-book me-2"></i>
                  GRUPO: <?= $grado_filtro ?? '--' ?>º/<?= $seccion_filtro ?? '--' ?>
                  <span class="text-muted mx-3">|</span>
                  <i class="bi bi-calendar me-2"></i>
                  SEMANA: <?= $semana_actual_inicio ?> - <?= $semana_actual_fin ?>
                </span>

                <button class="btn btn-outline-secondary btn-sm" id="btn-semana-siguiente" data-target-url="<?= $semana_siguiente_url ?>">
                  Semana Siguiente <i class="bi bi-arrow-right"></i>
                </button>
              </div>

              <div id="tabla-listado-container">
                <table class="table table-bordered table-striped table-hover small">
                  <thead class="table-dark text-center">
                    <tr>
                      <th style="width: 5%;">#</th>
                      <th style="width: 40%;">Estudiante</th>
                      <th style="width: 11%;">Lunes</th>
                      <th style="width: 11%;">Martes</th>
                      <th style="width: 11%;">Miércoles</th>
                      <th style="width: 11%;">Jueves</th>
                      <th style="width: 11%;">Viernes</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    // Define la función aquí o inclúyela en tu Controlador
                    if (!function_exists('render_estado')) {
                      function render_estado($estado)
                      {
                        $estado = trim($estado);
                        $color = match (strtolower($estado)) {
                          'temprano' => 'success',
                          'tarde' => 'warning',
                          'falta' => 'danger',
                          default => 'secondary',
                        };
                        $texto = match (strtolower($estado)) {
                          'temprano' => 'Presente',
                          'tarde' => 'Tarde',
                          'falta' => 'Falta',
                          default => 'N/R',
                        };

                        if (in_array(strtolower($estado), ['temprano', 'tarde', 'falta'])) {
                          return '<span class="badge bg-' . $color . ' p-2 fw-bold" style="min-width: 60px;">' . $texto . '</span>';
                        }

                        return '<span class="badge bg-secondary-subtle text-dark p-2" style="min-width: 60px;">N/R</span>';
                      }
                    }
                    ?>

                    <?php if (count($listado_filtrado) > 0): ?>
                      <?php foreach ($listado_filtrado as $i => $a): ?>
                        <tr class="text-center">
                          <td><?= $i + 1 ?></td>
                          <td class="text-start fw-bold">
                            <?= $a['apellido_paterno'] ?> <?= $a['apellido_materno'] ?? '' ?>, <?= $a['nombres'] ?? '' ?>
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
                        <td colspan="7" class="text-center text-muted">No se encontraron estudiantes o registros de asistencia para el grupo seleccionado en esta semana.</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>


            <?php else: // Si no hay filtro o es filtro DIARIO, mostramos la tabla detallada original 
            ?>

              <table class="table table-bordered align-middle">
                <thead class="table-dark">
                  <tr>
                    <th>DNI</th>
                    <th>Apellido Paterno</th>
                    <th>Apellido Materno</th>
                    <th>Nombre</th>
                    <th>Grado</th>
                    <th>Sección</th>
                    <th>Hora</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($listado_filtrado)): ?>
                    <?php foreach ($listado_filtrado as $fila): ?>
                      <tr>

                        <td><?= htmlspecialchars($fila['dni'] ?? '--') ?></td>
                        <td><?= htmlspecialchars($fila['apellido_paterno']) ?></td>
                        <td><?= htmlspecialchars($fila['apellido_materno']) ?></td>
                        <td><?= htmlspecialchars($fila['nombre']) ?></td>
                        <td><?= htmlspecialchars($fila['grado'] ?? '--') ?></td>
                        <td><?= htmlspecialchars($fila['seccion'] ?? '--') ?></td>
                        <td><?= htmlspecialchars($fila['hora'] ?? '--:--') ?></td>
                        <td><?= htmlspecialchars($fila['fecha'] ?? '--') ?></td>
                        <td class="<?= $fila['estado_asistencia'] === 'Tarde' ? 'text-warning fw-bold' : 'text-success fw-bold' ?>">
                          <?= htmlspecialchars($fila['estado_asistencia'] ?? '--') ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="9" class="text-center text-muted">No hay registros para los filtros seleccionados</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>

            <?php endif; ?>
          </div>


      </main>

      <!-- Vista Analítica (oculta por defecto) -->
      <main class="col-md-10 p-4" id="vista-analitica" style="display:none;">
        <div class="container-fluid">
          <?php include 'reportesAnaliticos.php'; ?>
        </div>
      </main>


dddd
    </div>
  </div>

  <script>
    // ===============================
    //  PUENTE PHP → JavaScript
    // ===============================

    // Valores actuales de filtro (grado y sección)
    const currentGrado = '<?= isset($grado_filtro) ? $grado_filtro : '' ?>';
    const currentSeccion = '<?= isset($seccion_filtro) ? $seccion_filtro : '' ?>';

    // ===============================
    //  MANEJO DE SEMANAS
    // ===============================

    // Si viene por GET, úsalo; si no, usa la semana actual
    const currentSemanaInicial = '<?= isset($_GET['semana']) ? $_GET['semana'] : date('Y-\WW') ?>';

    // Variable reactiva usada en el fetch
    let semanaFiltro = currentSemanaInicial;
  </script>


  <script src="../Js/reportesJs.js"></script>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>