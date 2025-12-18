<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Asistencia por Clase - Docente</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

  <!-- Título -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-clipboard-check me-2"></i>Asistencia por Clase (Modo Presencial)</h2>
    <button class="btn btn-secondary" onclick="history.back()">
      <i class="bi bi-arrow-left"></i> Volver
    </button>
  </div>

  <!-- Selección de grado, sección y curso -->
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label fw-semibold">Grado</label>
          <select class="form-select">
            <option selected disabled>Seleccione grado...</option>
            <option>1°</option><option>2°</option><option>3°</option>
            <option>4°</option><option>5°</option>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label fw-semibold">Sección</label>
          <select class="form-select">
            <option selected disabled>Seleccione sección...</option>
            <option>A</option>
            <option>B</option>
            <option>C</option>
            <option>D</option>
            <option>E</option>
            <option>F</option>
            <option>G</option>
            <option>H</option>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label fw-semibold">Curso</label>
          <select class="form-select">
            <option selected disabled>Seleccione curso...</option>
            <option>Matemática</option>
            <option>Comunicación</option>
            <option>Ciencia y Tecnología</option>
            <option>Ciencias Sociales</option>
            <option>Inglés</option>
            <option>Educación Religiosa</option>
            <option>Educación Fisica</option>
            <option>Arte y Cultura</option>
            <option>Educación para el Trabajo</option>
            <option>Desarrollo Personal, Ciudadanía y Cívica</option>
          </select>
        </div>
      </div>

      <div class="text-end mt-3">
        <button class="btn btn-primary">
          <i class="bi bi-search"></i> Buscar alumnado
        </button>
      </div>
    </div>
  </div>

  <!-- Tabla alumnos -->
  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="fw-bold mb-3">Lista de estudiantes</h5>

      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
          <thead class="table-dark text-center">
            <tr>
              <th>#</th>
              <th>DNI</th>
              <th>Alumno</th>
              <th>Asistencia (Ingreso)</th>
              <th>Asistencia en clase</th>
              <th>Observación</th>
              <th>Acción</th>
            </tr>
          </thead>

          <tbody class="text-center">

            <!-- ✔ EJEMPLO 1: Alumno presente -->
            <tr>
              <td>1</td>
              <td>12345678</td>
              <td class="text-start">Juan Pérez</td>

              <!-- Estado del ingreso -->
              <td><span class="badge bg-success">Presente</span></td>

              <!-- Docente elige estado -->
              <td>
                <select class="form-select form-select-sm">
                  <option selected value="presente">Presente</option>
                  <option value="falta">Falta</option>
                  <option value="tardanza">Tardanza</option>
                  <option value="justificada">Tardanza Justificada</option>
                  <option value="justificada">Falta Justificada</option>
                </select>
              </td>

              <!-- Observación -->
              <td>
                <input type="text" class="form-control form-control-sm" placeholder="Opcional">
              </td>

              <!-- Guardado -->
              <td>
                <button class="btn btn-warning btn-sm">
                  <i class="bi bi-pencil-square"></i> Guardar
                </button>
              </td>
            </tr>

            <!-- ✔ EJEMPLO 2: No registró ingreso (N/A) -->
            <tr>
              <td>2</td>
              <td>56781234</td>
              <td class="text-start">Luis Mendoza</td>

              <td><span class="badge bg-secondary">N/A</span></td>

              <td>
                <select class="form-select form-select-sm">
                  <option selected disabled>Seleccione...</option>
                  <option value="presente">Presente</option>
                  <option value="tardanza">Tardanza</option>
                  <option value="falta">Falta</option>
                  <option value="justificada">Falta Justificada</option>
                </select>
              </td>

              <td>
                <input type="text" class="form-control form-control-sm" placeholder="Ej: ingresó sin escanear">
              </td>

              <td>
                <button class="btn btn-warning btn-sm">
                  <i class="bi bi-pencil-square"></i> Guardar
                </button>
              </td>
            </tr>

            <!-- ✔ EJEMPLO 3: YA JUSTIFICADO ANTES (bloqueado) -->
            <tr class="table-warning">
              <td>3</td>
              <td>77889966</td>
              <td class="text-start">Carlos Medina</td>

              <td><span class="badge bg-danger">Falta Justificada</span></td>

              <td>
                <select class="form-select form-select-sm" disabled>
                  <option value="justificada">Falta Justificada</option>
                </select>
              </td>

              <td>
                <input type="text" class="form-control form-control-sm" value="Justificado por Prof. Gonzales" disabled>
              </td>

              <td>
                <button class="btn btn-secondary btn-sm" disabled>
                  <i class="bi bi-lock"></i> Bloqueado
                </button>
              </td>
            </tr>

          </tbody>

        </table>
      </div>

      <div class="text-end mt-3">
        <button class="btn btn-success px-4">
          <i class="bi bi-check2-circle"></i> Finalizar registro de la hora
        </button>
      </div>

    </div>
  </div>

</div>

</body>
</html>
