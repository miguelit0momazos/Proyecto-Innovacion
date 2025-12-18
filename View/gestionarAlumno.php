<?php
// 🔹 Incluir conexión y controlador
require_once "../db/conexion.php";
require_once "../Controller/gestionarAlumnoC.php";

// 🔹 Crear la conexión
$conexionObj = new Conexion();
$db = $conexionObj->getConexion();

// 🔹 Instanciar el controlador pasando la conexión
$controller = new GestionAlumnoC($db);

// 🔹 Inicializar resultado
$resultado = ['mensaje' => '', 'datos' => []];

// 🔹 Procesar POST si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Capturamos los posibles parámetros del formulario
  $dni = $_POST['dni'] ?? '';
  $fecha = $_POST['fecha'] ?? '';
  $grado = $_POST['grado'] ?? '';
  $seccion = $_POST['seccion'] ?? '';
  $busqueda = $_POST['busqueda'] ?? '';

  // Pasamos todos los valores al controlador
  $resultado = $controller->obtenerAsistencias($dni, $fecha, $grado, $seccion, $busqueda);
}
$nombreSeleccionado = $_POST['nombreSeleccionado'] ?? '';

// Extraemos los datos devueltos
$asistencias = $resultado['datos'];

// 🔹 Calcular resumen
if (!empty($_POST['dni'])) {
  $resumen = $controller->obtenerResumenGeneral($_POST['dni']);
  $totalAsistencias = $resumen['total'];
  $tardanzas = $resumen['tardanzas'];
  $faltas = $resumen['faltas'];
  $retirados = $resumen['temprano'];
} else {
  $totalAsistencias = $tardanzas = $faltas = $retirados = 0;
}

?>


<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Gestión de Estudiantes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles/gestionarAlumno.css">


</head>

<body>
  <header class="d-flex justify-content-between align-items-center p-3 text-white">
    <div><span class="fs-5">Gestión de Estudiantes</span></div>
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
      <nav class="col-md-2 sidebar p-3">
        <button onclick="location.href='inicio.php'" class="btn btn-success w-100 mb-3">🏠 Volver al inicio</button>
        <h5>Opciones</h5>
        <ul class="list-unstyled">
          <li><a href="asistencia.php" class="text-decoration-none">📋 Lista de Asistencias</a></li>
          <li><a href="exportar.php" class="text-decoration-none">📤 Exportar Resultados</a></li>
          <li><a href="informes.php" class="text-decoration-none">📊 Informes</a></li>
        </ul>
      </nav>

      <!-- Contenido principal -->
      <main class="col-md-10 p-4">
        <!-- Buscador mejorado -->
        <!-- Buscador mejorado -->
        <div class="card-summary mb-4">
          <h5>Buscar estudiante</h5>

          <form id="formBusqueda" method="POST" autocomplete="off">
            <div class="row g-3 mt-2 align-items-end">
              <!-- Grado -->
              <div class="col-md-3">
                <label for="grado" class="form-label fw-bold">Grado:</label>
                <select id="grado" name="grado" class="form-select">
                  <option value="">Seleccione</option>
                  <option value="1" <?= (isset($_POST['grado']) && $_POST['grado'] === '1') ? 'selected' : '' ?>>1°</option>
                  <option value="2" <?= (isset($_POST['grado']) && $_POST['grado'] === '2') ? 'selected' : '' ?>>2°</option>
                  <option value="3" <?= (isset($_POST['grado']) && $_POST['grado'] === '3') ? 'selected' : '' ?>>3°</option>
                  <option value="4" <?= (isset($_POST['grado']) && $_POST['grado'] === '4') ? 'selected' : '' ?>>4°</option>
                  <option value="5" <?= (isset($_POST['grado']) && $_POST['grado'] === '5') ? 'selected' : '' ?>>5°</option>
                </select>
              </div>

              <!-- Sección -->
              <div class="col-md-3">
                <label for="seccion" class="form-label fw-bold">Sección:</label>
                <select id="seccion" name="seccion" class="form-select">
                  <option value="">Seleccione</option>
                  <option value="A" <?= (isset($_POST['seccion']) && $_POST['seccion'] === 'A') ? 'selected' : '' ?>>A</option>
                  <option value="B" <?= (isset($_POST['seccion']) && $_POST['seccion'] === 'B') ? 'selected' : '' ?>>B</option>
                  <option value="C" <?= (isset($_POST['seccion']) && $_POST['seccion'] === 'C') ? 'selected' : '' ?>>C</option>
                  <option value="D" <?= (isset($_POST['seccion']) && $_POST['seccion'] === 'D') ? 'selected' : '' ?>>D</option>
                  <option value="E" <?= (isset($_POST['seccion']) && $_POST['seccion'] === 'E') ? 'selected' : '' ?>>E</option>
                  <option value="E" <?= (isset($_POST['seccion']) && $_POST['seccion'] === 'E') ? 'selected' : '' ?>>F</option>
                  <option value="E" <?= (isset($_POST['seccion']) && $_POST['seccion'] === 'E') ? 'selected' : '' ?>>G</option>
                  <option value="E" <?= (isset($_POST['seccion']) && $_POST['seccion'] === 'E') ? 'selected' : '' ?>>H</option>
                </select>
              </div>

              <!-- Fecha filtro (opcional) -->
              <div class="col-md-2">
                <label for="fecha" class="form-label fw-bold">Fecha (opcional):</label>
                <input type="date" id="fecha" name="fecha" class="form-control" value="<?= htmlspecialchars($_POST['fecha'] ?? '') ?>">
              </div>

              <!-- Buscar por nombre -->
              <div class="col-md-4 position-relative">
                <label for="busqueda" class="form-label fw-bold">Nombre o DNI:</label>
                <input type="text" id="busqueda" name="busqueda" class="form-control" placeholder="Escribe para buscar..." value="<?= htmlspecialchars($_POST['busqueda'] ?? $nombreSeleccionado ?? '') ?>">
                <ul id="resultados" class="list-group position-absolute w-100 shadow-sm" style="z-index: 1000; max-height:300px; overflow:auto;"></ul>
              </div>

              <!-- Hidden para enviar el DNI (si fue seleccionado) -->
              <input type="hidden" id="hiddenDni" name="dni" value="<?= htmlspecialchars($_POST['dni'] ?? '') ?>">

              <!-- Botón buscar -->
              <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 mt-4" id="btnBuscar">🔍 Buscar</button>
              </div>
            </div>

            <!-- ÁREA DONDE SE MUESTRA EL NOMBRE SELECCIONADO -->
            <div class="mt-2">
              <small class="text-muted">Estudiante seleccionado:</small>
              <div id="estudianteSeleccionado" class="fw-semibold">
                <?= !empty($nombreSeleccionado) ? htmlspecialchars($nombreSeleccionado) : '— Ninguno —' ?>
              </div>
            </div>

            <!-- Hidden para enviar también el nombre mostrado (para persistencia visual) -->
            <input type="hidden" id="nombreSeleccionado" name="nombreSeleccionado" value="<?= htmlspecialchars($nombreSeleccionado ?? '') ?>">
          </form>

        </div>



        <!-- Mensaje dinámico -->
        <?php if (!empty($resultado['mensaje'])): ?>
          <div class="alert alert-warning"><?= $resultado['mensaje'] ?></div>
        <?php endif; ?>

        <!-- Panel de resumen individual -->
        <div class="row mb-4">
          <div class="col-md-3">
            <div class="card-summary">
              <h6>Total Asistencias</h6>
              <p class="fs-4"><?= $totalAsistencias ?></p>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card-summary">
              <h6>Tardanzas</h6>
              <p class="fs-4"><?= $tardanzas ?></p>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card-summary">
              <h6>Faltas</h6>
              <p class="fs-4"><?= $faltas ?></p>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card-summary">
              <h6>Temprano</h6>
              <p class="fs-4"><?= $retirados ?></p>
            </div>
          </div>
        </div>

        <!-- Tabla detalle de asistencias -->
        <div class="table-responsive">
          <table class="table table-bordered align-middle">
            <thead>
              <tr>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Estado</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($asistencias)): ?>
                <?php foreach ($asistencias as $fila): ?>
                  <tr>
                    <td><?= $fila['fecha'] ?></td>
                    <td><?= $fila['hora'] ?? '—' ?></td>
                    <td class="estado-<?= strtolower($fila['estado_asistencia'] ?? '') ?>"><?= $fila['estado_asistencia'] ?? '—' ?></td>

                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="text-center">Sin registros para mostrar</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </main>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const inputBusqueda = document.getElementById("busqueda");
      const listaResultados = document.getElementById("resultados");
      const formBusqueda = document.getElementById("formBusqueda");
      const estudianteSeleccionado = document.getElementById("estudianteSeleccionado");

      let timeout = null;

      // Debugeo rápido: ver en consola valores
      function debugLog(...args) {
        // console.log(...args);
      }

      inputBusqueda.addEventListener("input", () => {
        const texto = inputBusqueda.value.trim();
        const grado = document.getElementById("grado").value;
        const seccion = document.getElementById("seccion").value;

        listaResultados.innerHTML = "";

        if (texto.length < 2 || !grado || !seccion) {
          // Si no cumple condiciones no mostrar sugerencias
          return;
        }

        clearTimeout(timeout);
        timeout = setTimeout(() => {
          debugLog("Buscando:", texto, grado, seccion);
          fetch(`../Controller/buscarAlumnoAjax.php?q=${encodeURIComponent(texto)}&grado=${encodeURIComponent(grado)}&seccion=${encodeURIComponent(seccion)}`)
            .then(res => res.json())
            .then(data => {
              listaResultados.innerHTML = "";

              // Si vino un error del backend
              if (data.error) {
                console.error("Error del servidor:", data.error);
                listaResultados.innerHTML = "<li class='list-group-item text-danger'>Error en servidor</li>";
                return;
              }

              // Si no es un array, forzamos vacío
              if (!Array.isArray(data)) {
                console.warn("Respuesta no es array:", data);
                listaResultados.innerHTML = "<li class='list-group-item text-warning'>Formato inválido</li>";
                return;
              }

              if (data.length === 0) {
                listaResultados.innerHTML = "<li class='list-group-item text-muted'>Sin coincidencias</li>";
                return;
              }

              data.forEach(item => {
                const li = document.createElement("li");
                li.className = "list-group-item list-group-item-action";
                li.textContent = item.nombre_completo;
                li.dataset.dni = item.dni;

                li.addEventListener("click", () => {
                  estudianteSeleccionado.textContent = item.nombre_completo;
                  inputBusqueda.value = item.nombre_completo;

                  // crear input oculto
                  let hiddenDni = document.getElementById("hiddenDni");
                  if (!hiddenDni) {
                    hiddenDni = document.createElement("input");
                    hiddenDni.type = "hidden";
                    hiddenDni.name = "dni";
                    hiddenDni.id = "hiddenDni";
                    formBusqueda.appendChild(hiddenDni);
                  }
                  hiddenDni.value = item.dni;

                  // ✅ guardar el nombre seleccionado también
                  document.getElementById("nombreSeleccionado").value = item.nombre_completo;

                  listaResultados.innerHTML = "";
                });

                listaResultados.appendChild(li);
              });
            })

            .catch(err => {
              console.error("Error en búsqueda:", err);
              listaResultados.innerHTML = "<li class='list-group-item text-danger'>Error al buscar</li>";
            });
        }, 250);
      });

      // Al enviar (botón "Buscar"), el formulario ya incluirá el hidden dni (si se seleccionó)
      formBusqueda.addEventListener("submit", (e) => {
        // si no hay dni oculto pero hay texto, dejamos que tu backend intente buscar también por nombre
        // si quieres forzar que se elija de la lista, descomenta siguiente bloque:
        /*
        const hiddenDni = document.getElementById("hiddenDni");
        if (!hiddenDni) {
          e.preventDefault();
          alert("Por favor: selecciona un estudiante de las sugerencias antes de buscar.");
        }
        */
        // dejamos que se envíe normalmente al backend (POST) para usar GestionAlumnoM->buscarAsistencias(dni, fecha)
      });

      // Cerrar lista al hacer clic fuera
      document.addEventListener("click", (e) => {
        if (!listaResultados.contains(e.target) && e.target !== inputBusqueda) {
          listaResultados.innerHTML = "";
        }
      });
    });
  </script>




  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>