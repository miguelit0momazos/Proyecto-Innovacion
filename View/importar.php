<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Importar Datos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles/importar.css">
</head>

<body>

  <!-- ================================================================== -->
  <!-- =========================   ENCABEZADO   =========================== -->
  <!-- ================================================================== -->

  <header class="header">
    <div class="container-fluid d-flex justify-content-between align-items-center py-3">

      <!-- LOGO / TÍTULO DE LA INSTITUCIÓN -->
      <div class="header-left">
        <h2 class="text-white fw-bold">Mi Institución Educativa</h2>
      </div>

      <!-- USUARIO / ICONO -->
      <div class="header-right d-flex align-items-center">
        <i class="bi bi-person-circle text-white me-2" style="font-size: 1.8rem;"></i>
        <span class="text-white">Usuario Admin</span>
      </div>

    </div>
  </header>

  <!-- ================================================================== -->
  <!-- =========================  CONTENIDO  ============================== -->
  <!-- ================================================================== -->

  <div class="main-container text-center">

    <!-- BOTÓN DE RETROCEDER -->
    <div class="container" style="max-width:900px; margin-bottom:10px; text-align:left;">
      <button type="button"
              class="btn btn-back btn-outline-secondary"
              onclick="(function(){ if(history.length>1){ history.back(); } else { window.location.href='inicio.php'; } })()">
        <i class="bi bi-arrow-left me-2"></i> Volver
      </button>
    </div>

    <div class="page-title-container fade-up">
      <h2 class="fw-bold text-primary" style="margin-bottom: 5px;">
        <i class="bi bi-file-earmark-arrow-up me-2"></i> Importar Datos
      </h2>
      <p class="text-muted">Sube archivos Excel para actualizar alumnos, asistencias u otros registros.</p>
    </div>

    <div class="import-section card shadow-sm p-4 fade-up"
         style="max-width: 900px; margin: 0 auto; border-radius: 16px; background: #ffffff;">

      <!-- SELECCIÓN DEL TIPO -->
      <h4 class="text-start fw-bold text-secondary mb-3">
        <i class="bi bi-list-check me-2"></i> ¿Qué deseas importar?
      </h4>

      <div class="row mb-4">
        <div class="col-md-6">
          <div class="form-check form-switch text-start">
            <input class="form-check-input" type="radio" name="opcion" id="op1" checked>
            <label class="form-check-label fw-semibold" for="op1">Lista de Estudiantes</label>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-check form-switch text-start">
            <input class="form-check-input" type="radio" name="opcion" id="op2">
            <label class="form-check-label fw-semibold" for="op2">Asistencias históricas</label>
          </div>
        </div>
      </div>

      <hr>

      <!-- SUBIDA DE ARCHIVOS -->
      <h4 class="text-start fw-bold text-secondary mb-3">
        <i class="bi bi-upload me-2"></i> Seleccionar archivo Excel
      </h4>

      <label for="archivoExcel" class="w-100" style="cursor:pointer;">
        <div class="upload-area mb-4 p-4 border rounded" id="upload-area">
          <i class="bi bi-file-earmark-excel text-success" style="font-size: 3rem;"></i>
          <p class="mt-2 text-muted">Arrastra tu archivo aquí o haz clic para seleccionarlo.</p>
        </div>
      </label>

      <input type="file" id="archivoExcel" style="display:none;">

      <!-- BOTÓN -->
      <button class="btn btn-primary w-100 py-2 fw-bold" style="border-radius:10px;">
        <i class="bi bi-cloud-arrow-up me-2"></i> Importar Archivo
      </button>

      <hr class="my-4">

      <!-- FORMATO -->
      <h4 class="text-start fw-bold text-secondary mb-3">
        <i class="bi bi-info-circle me-2"></i> Formato requerido
      </h4>

      <div class="table-responsive">
        <table class="table table-bordered text-center">
          <thead class="table-light">
            <tr>
              <th>Columna</th>
              <th>Descripción</th>
              <th>Ejemplo</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>DNI</td>
              <td>Documento del estudiante</td>
              <td>72345678</td>
            </tr>
            <tr>
              <td>Apellidos</td>
              <td>Paterno y materno</td>
              <td>Gómez Ruiz</td>
            </tr>
            <tr>
              <td>Nombres</td>
              <td>Nombres del estudiante</td>
              <td>María Fernanda</td>
            </tr>
            <tr>
              <td>Grado</td>
              <td>Grado al que pertenece</td>
              <td>5°</td>
            </tr>
            <tr>
              <td>Sección</td>
              <td>Sección asignada</td>
              <td>A</td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
  </div>

  <!-- Optional Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
