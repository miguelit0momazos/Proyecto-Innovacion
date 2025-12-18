<?php
session_start();
require_once "../Controller/registroAsistenciasC.php";
require_once "../Controller/configurarSistemaC.php";

// Cargar la configuración actual
$controllerConfig = new ConfigurarSistemaC();
$configuracionActual = $controllerConfig->obtenerConfiguracion();
$modo_asistencia = $configuracionActual['modo_asistencia'] ?? 'presencial';

$controller = new RegistroAsistenciasC();
$listaAsistencias = ["data" => [], "msg" => ""]; // Inicializar con valores vacíos

// 1. Lógica para el Modo PRESENCIAL (Solo si se ha enviado el código del escáner)
if ($modo_asistencia === 'presencial' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['codigo'])) {
  // Si hay un código enviado, procesamos la asistencia (escaneo)
  $listaAsistencias = $controller->procesarAsistencia();
}
// 2. Si es MODO VIRTUAL o no se envió escaneo, inicializamos la lista de hoy
else {
  if ($modo_asistencia === 'presencial') {
    $listaAsistencias = $controller->procesarAsistencia();
  } else {
    $listaAsistencias = ["data" => [], "msg" => ""];
  }
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Asistencia del Alumnado</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../styles/asistencia.css" rel="stylesheet">
  <style>
    /* Estilo para el mensaje de modo virtual */
    .alerta-modo-virtual {
      background-color: #e9ecef;
      border-left: 5px solid #0d6efd;
      padding: 15px;
      border-radius: 5px;
    }
  </style>
</head>

<body>
  <header class="d-flex justify-content-between align-items-center p-3 text-white flex-wrap">
    <div class="mb-2 mb-md-0 d-flex align-items-center">
      <button onclick="location.href='inicio.php'" class="btn btn-light btn-sm me-2">⬅ Regresar</button>
      <span class="fs-5 fw-semibold me-3">Asistencia del Alumnado</span>
      <span class="badge bg-<?php echo $modo_asistencia === 'presencial' ? 'success' : 'primary'; ?> me-3">
        Modo: <?php echo ucfirst($modo_asistencia); ?>
      </span>
      <?php if (isset($_SESSION['nombreUsuario'])): ?>
        <span class="text-white small me-2">
          Bienvenido, **<?= htmlspecialchars($_SESSION['nombreUsuario']) ?>**
        </span>
        <span class="badge bg-info text-dark">
          <?= htmlspecialchars($_SESSION['nombreRol'] ?? 'Usuario') ?>
        </span>
      <?php endif; ?>
    </div>
    <div class="dropdown">
      <button class="btn btn-light dropdown-toggle" type="button" id="dropdownUser" data-bs-toggle="dropdown">
        👤 Usuario
      </button>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="configurar.php">⚙ Ajustes</a></li>
        <li><a class="dropdown-item" href="#">🔒 Cerrar sesión</a></li>
      </ul>
    </div>
  </header>

  <div class="container-fluid">
    <div class="row flex-nowrap">

      <?php if ($modo_asistencia === 'presencial'): ?>
        <?php require_once "../View/sidebarAsistencia.php"; ?>
      <?php endif; ?>

      <main class="<?php echo $modo_asistencia === 'presencial' ? 'col-12 col-md-9 col-lg-10' : 'col-12'; ?> p-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

          <div class="d-flex align-items-center gap-3">
            <?php if ($modo_asistencia === 'presencial'): ?>
              <form id="formAsistencia" method="POST" action="" style="display:inline;">
                <div class="input-group input-group-sm" style="width: 220px;">
                  <span class="input-group-text">📷</span>
                  <input type="text" id="inputEscaner" name="codigo" class="form-control" placeholder="Código..." autofocus autocomplete="off">
                </div>
              </form>
              <h4 class="mb-0 fw-semibold">Lista de Asistencia</h4>
            <?php else: ?>
              <div class="alerta-modo-virtual">
                <h4 class="mb-0 fw-bold text-primary">Modo Virtual Activo</h4>
                <p class="mb-0 text-muted">El registro de asistencias debe ser realizado por los estudiantes de forma remota a través del portal web.</p>
              </div>
            <?php endif; ?>
          </div>

          <?php if ($modo_asistencia === 'presencial' && !empty($listaAsistencias["msg"])): ?>
            <div id="mensaje-alerta" class="alert alert-info text-center mt-3 p-2">
              <?= htmlspecialchars($listaAsistencias["msg"]) ?>
            </div>
          <?php endif; ?>

          <button class="btn btn-success btn-sm" onclick="location.href='exportar.php'">
            📥 Exportar
          </button>


        </div>

        <?php if ($modo_asistencia === 'presencial'): ?>
          <?php require_once "../View/tablaAsistencia.php"; ?>
        <?php else: ?>
          <?php require_once "../View/tablaVirtual.php"; ?>
        <?php endif; ?>

      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const modo = "<?php echo $modo_asistencia; ?>";

      // ============================
      // MODO PRESENCIAL
      // ============================
      if (modo === 'presencial') {
        const btnFiltrar = document.getElementById("btn-filtrar");
        const selectGrado = document.getElementById("grado");
        const selectSeccion = document.getElementById("seccion");
        const tbody = document.getElementById("tablaAsistenciasBody");
        const inputEscaner = document.getElementById("inputEscaner");

        if (inputEscaner) inputEscaner.focus();

       // ============================
// AUTODETECCIÓN DE ESCÁNER + PEGAR
// ============================
let ultimoTiempo = 0;

if (inputEscaner) {

  // 1) Cuando es ESCRITO por escáner (rápido)
  inputEscaner.addEventListener("input", () => {
    const ahora = Date.now();

    if (ultimoTiempo !== 0) {
      const diferencia = ahora - ultimoTiempo;

      // Si escribe demasiado rápido → escáner
      if (diferencia < 40) {
        document.getElementById("formAsistencia").submit();
        return;
      }
    }

    ultimoTiempo = ahora;
  });

  // 2) Cuando es PEGADO completo
  inputEscaner.addEventListener("paste", () => {
    setTimeout(() => {
      const valor = inputEscaner.value.trim();

      // Evitar enviar si está incompleto
      if (valor.length >= 8) {   // Puede ser DNI o carné
        document.getElementById("formAsistencia").submit();
      }

    }, 10); // esperar a que se pegue el valor
  });
}



        // Función de filtrado
        function filtrarAsistencias() {
          if (!btnFiltrar || !selectSeccion || !tbody) return;

          const grado = document.getElementById("grado").value.trim();
          const seccion = document.getElementById("seccion").value.trim();

          if (!grado || !seccion) {
            alert("Por favor, seleccione grado y sección.");
            return;
          }

          // Lógica AJAX para el filtrado...
          fetch("../Controller/registroAsistenciasC.php", {
              method: "POST",
              headers: {
                "Content-Type": "application/x-www-form-urlencoded"
              },
              body: "grado=" + encodeURIComponent(grado) + "&seccion=" + encodeURIComponent(seccion)
            })
            .then(response => response.json())
            .then(data => {
              // ... Lógica para rellenar la tabla 'tablaAsistenciasBody' ...
            })
            .catch(err => {
              // ... Manejo de errores ...
            });
        }




        // Eventos
        if (btnFiltrar) btnFiltrar.addEventListener("click", filtrarAsistencias);
        if (selectSeccion) {
          selectSeccion.addEventListener("keydown", e => {
            if (e.key === "Enter") {
              e.preventDefault();
              filtrarAsistencias();
            }
          });
        }
      }

      // ============================
      // MODO VIRTUAL
      // ============================
      else if (modo === 'virtual') {
        const btnBuscar = document.getElementById("btnBuscarAlumnosVirtual");
        const listaBody = document.getElementById("listaAlumnosVirtualBody");
        const formRegistroLote = document.getElementById("formRegistroLote");
        const grupoHeader = document.getElementById("grupoSeleccionadoHeader");

        // Cargar alumnos
        function cargarAlumnosVirtual() {
          const grado = document.getElementById("filtroGradoVirtual").value;
          const seccion = document.getElementById("filtroSeccionVirtual").value;

          if (grado === 'Grado' || seccion === 'Sección') {
            alert("Seleccione Grado y Sección.");
            return;
          }

          listaBody.innerHTML = `<tr><td colspan="5" class="text-center"><div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div> Cargando alumnos...</td></tr>`;
          grupoHeader.textContent = `Grado ${grado}° Sección ${seccion}`;

          fetch("../Controller/registroAsistenciasC.php", {
              method: "POST",
              headers: {
                "Content-Type": "application/x-www-form-urlencoded"
              },
              body: `accion=cargar_alumnos&grado=${grado}&seccion=${seccion}`
            })
            .then(res => res.json())
            .then(res => {
              if (res.status === 'success' && res.datos.length > 0) {
                renderizarTablaAlumnos(res.datos, listaBody);
              } else {
                listaBody.innerHTML = `<tr><td colspan="5" class="text-center text-muted">${res.msg || 'No se encontraron alumnos.'}</td></tr>`;
              }
            })
            .catch(err => {
              console.error("Error al cargar alumnos:", err);
              listaBody.innerHTML = `<tr><td colspan="5" class="text-center text-danger">Error al conectar con el servidor.</td></tr>`;
            });
        }

        // Renderizar tabla virtual
        function renderizarTablaAlumnos(alumnos, listaBody) {
          let filas = "";
          alumnos.forEach((a, index) => {
            const idmatricula = a.idmatricula;
            const horaActual = new Date().toTimeString().substring(0, 5);

            filas += `
          <tr data-id-matricula="${idmatricula}" data-dni="${a.dni}">
            <td>${index + 1}</td>
            <td style="display:none">${idmatricula}</td>
            <td>${a.dni}</td>
            <td>${a.apellidos || ''} ${a.nombres || ''}</td>
            <td>
              <select class="form-select form-select-sm estado-selector" name="asistencias[${idmatricula}][estado_asistencia]">
                <option value="Presente" selected>✅ Presente</option>
                <option value="Tarde">⚠️ Tarde</option>
                <option value="Falta">❌ Falta</option>
                <option value="Falta Justificada">🔵 Falta Justificada</option>
                <option value="Tarde Justificada">🟠 Tardanza Justificada</option>
              </select>
            </td>
            <td>
              <input type="time" class="form-control form-control-sm hora-input" name="asistencias[${idmatricula}][hora]" value="${horaActual}" disabled>
              <input type="hidden" name="asistencias[${idmatricula}][idmatricula]" value="${idmatricula}">
            </td>
          </tr>
        `;
          });
          listaBody.innerHTML = filas;
        }

        // Guardar asistencia lote
        if (formRegistroLote) {
          formRegistroLote.addEventListener('submit', (e) => {
            e.preventDefault();
            const btnGuardar = document.getElementById("btnGuardarAsistenciaLote");
            btnGuardar.disabled = true;
            btnGuardar.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Guardando...';

            const formData = new FormData(formRegistroLote);

            fetch("../Controller/registroAsistenciasC.php", {
                method: "POST",
                body: formData
              })
              .then(res => res.json())
              .then(res => {
                alert(res.msg);
              })
              .catch(err => {
                console.error("Error al guardar el lote:", err);
                alert("Error de conexión al intentar guardar la asistencia.");
              })
              .finally(() => {
                btnGuardar.disabled = false;
                btnGuardar.innerHTML = '<i class="bi bi-save me-2"></i> Guardar Asistencia de Lote';
              });
          });
        }

        // Activar/desactivar hora según estado
        document.addEventListener('change', (event) => {
          if (event.target.classList.contains('estado-selector')) {
            const select = event.target;
            const horaInput = select.closest('tr').querySelector('.hora-input');
            const estado = select.value;
            const requiereHora = estado === 'Tarde' || estado === 'Tarde Justificada';

            if (horaInput) {
              horaInput.disabled = !requiereHora;
              if (requiereHora && !horaInput.value) {
                horaInput.value = new Date().toTimeString().substring(0, 5);
              } else if (!requiereHora) {
                horaInput.value = '';
              }
            }
          }
        });

        // Evento buscar alumnos virtual
        if (btnBuscar) btnBuscar.addEventListener("click", cargarAlumnosVirtual);
      }
    });
  </script>

</body>

</html>