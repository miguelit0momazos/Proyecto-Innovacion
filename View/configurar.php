<?php
require_once "../db/conexion.php";
require_once "../Controller/configurarC.php";
require_once "../Controller/gestionarUsuariosC.php";
require_once "../Controller/configurarSistemaC.php";
require_once "../Controller/respaldoC.php";
require_once "../Controller/auditoriaC.php";
require_once "../Models/cursosM.php"; // usar modelo directo para listar cursos

// Instancias
$controllerUsuarios = new GestionarUsuariosC();
$listaUsuarios = $controllerUsuarios->listarUsuarios();

// Obtener cursos desde el modelo (más predecible en la vista)
$db = (new Conexion())->getConexion();
$cursosModel = new CursosM($db);
$listaCursos = $cursosModel->obtenerCursos();

$auditoriaC = new AuditoriaC();
$auditorias = $auditoriaC->mostrarAuditoria();

$controllerConfig = new ConfigurarSistemaC();
$configuracionActual = $controllerConfig->obtenerConfiguracion();

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  // ---------- CONFIGURACIÓN DEL SISTEMA ----------
  if (isset($_POST['guardar'])) {
    $mensaje = $controllerConfig->guardarParametros($_POST);
    $configuracionActual = $controllerConfig->obtenerConfiguracion();
  }

  // ---------- USUARIOS ----------
  if (isset($_POST['editarUsuario'])) {
    $mensaje = $controllerUsuarios->editarUsuario($_POST);
    $listaUsuarios = $controllerUsuarios->listarUsuarios();
  }

  if (isset($_POST['crearUsuario'])) {
    $crearController = new CrearUsuarioC();
    $mensaje = $crearController->crearUsuario();
  }

  if (isset($_POST['desactivarUsuario'])) {
    $controllerUsuarios->desactivarUsuario($_POST['idUsuario']);
    $listaUsuarios = $controllerUsuarios->listarUsuarios();
  }

  if (isset($_POST['eliminarUsuario'])) {
    $controllerUsuarios->eliminarUsuario($_POST['idUsuario']);
    $listaUsuarios = $controllerUsuarios->listarUsuarios();
  }

  // ---------- RESPALDO ----------
  /*if (isset($_POST['generarRespaldo'])) {
        $respaldo = new RespaldoC();
        $respaldo->descargarRespaldo();
        exit;
    }*/
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Configuración del Sistema</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../styles/configurar.css" rel="stylesheet">
  <style>
    /* pequeño ajuste visual para el contenedor de checkboxes */
    #selectCursosDocente .form-check {
      padding: 0.25rem 0.5rem;
    }
  </style>
</head>

<body>

  <header class="d-flex justify-content-between align-items-center p-2">
    <h4>⚙ Configuración del Sistema</h4>
    <button class="btn btn-light" onclick="location.href='inicio.php'">🏠 Volver</button>
  </header>

  <div class="container mt-4">
    <!-- NAV DE OPCIONES -->
    <ul class="nav nav-tabs" id="configTabs">
      <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#usuarios">👤 Gestión de Usuarios</button>
      </li>
      <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#parametros">⚙ Parámetros</button>
      </li>
      <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#respaldo">💾 Respaldo</button>
      </li>
      <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#auditoria">🕵️ Auditoría</button>
      </li>
    </ul>

    <?php if (!empty($mensaje)): ?>
      <div class="alert alert-info text-center mt-3 mensaje-temporal">
        <?= $mensaje ?>
      </div>
    <?php endif; ?>

    <div class="tab-content mt-4">
      <!-- TAB: Gestión de Usuarios -->
      <div class="tab-pane fade show active" id="usuarios">
        <div class="card p-4">
          <h5 class="mb-3 text-center">👥 Gestión de Usuarios</h5>

          <!-- Formulario creación rápida -->
          <form method="POST">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label fw-bold">Nombre</label>
                <input type="text" name="nombre" class="form-control" placeholder="Ingrese nombre completo">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold">DNI</label>
                <input type="text" name="dni" class="form-control" placeholder="Ingrese DNI">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold">Rol</label>
                <select name="idRol" class="form-select" required>
                  <option value="">Selecciona un rol</option>
                  <option value="1">Admin</option>
                  <option value="2">Docente</option>
                  <option value="3">Auxiliar</option>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold">Contraseña</label>
                <input type="password" name="contraseña" class="form-control" placeholder="********">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold">Estado</label>
                <select name="estado" class="form-select">
                  <option value="Activo">Activo</option>
                  <option value="Inactivo">Inactivo</option>
                </select>
              </div>
              <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-primary w-100" name="crearUsuario">💾 Guardar Usuario</button>
              </div>
            </div>
          </form>

          <h6 class="text-secondary mt-4">Usuarios Registrados</h6>
          <div class="table-responsive">
            <table class="table table-bordered mt-2 text-center">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Nombre</th>
                  <th>DNI</th>
                  <th>Rol</th>
                  <th>Estado</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($listaUsuarios)): ?>
                  <?php foreach ($listaUsuarios as $index => $u): ?>
                    <?php
                    // preparar data-cursos; si tu consulta trae cursos_asignados como array úsalo, si no, vacío
                    $dataCursos = '';
                    if (isset($u['cursos_asignados']) && is_array($u['cursos_asignados'])) {
                      $dataCursos = implode(',', $u['cursos_asignados']);
                    }
                    ?>
                    <tr>
                      <td><?= $index + 1 ?></td>
                      <td><?= htmlspecialchars($u['nombre']) ?></td>
                      <td><?= htmlspecialchars($u['dni']) ?></td>
                      <td><?= htmlspecialchars($u['nombreRol']) ?></td>
                      <td>
                        <span class="badge <?= $u['estado'] == 'Activo' ? 'badge-Activo' : 'badge-Inactivo' ?>">
                          <?= htmlspecialchars($u['estado']) ?>
                        </span>
                      </td>
                      <td>
                        <!-- Botón EDITAR que abre el modal y pasa atributos -->
                        <button
                          type="button"
                          class="btn btn-sm btn-warning btn-open-edit"
                          data-bs-toggle="modal"
                          data-bs-target="#editarUsuarioModal"
                          data-id="<?= $u['idUsuario']; ?>"
                          data-nombre="<?= htmlspecialchars($u['nombre']); ?>"
                          data-dni="<?= htmlspecialchars($u['dni']); ?>"
                          data-rol="<?= $u['idRol']; ?>"
                          data-estado="<?= $u['estado']; ?>"
                          data-cursos="<?= htmlspecialchars($dataCursos); ?>">
                          <i class="bi bi-pencil"></i>
                        </button>

                        <button
                          type="button"
                          class="btn btn-sm btn-danger"
                          data-bs-toggle="modal"
                          data-bs-target="#confirmarEliminacionModal"
                          data-id="<?= $u['idUsuario']; ?>">
                          <i class="bi bi-trash"></i>
                        </button>

                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="6" class="text-center">No hay usuarios registrados.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- PARAMETROS-->
      <div class="tab-pane fade" id="parametros">
        <div class="card p-4">
          <form method="POST" action="">
            <div class="container py-4">
              <div class="text-center mb-4">
                <h5 class="fw-bold text-danger">⚙ Configuración de Parámetros</h5>
                <p class="text-muted small">Ajusta las opciones del sistema de asistencia.</p>
              </div>
              <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                  <div class="card card-parametro text-center shadow-sm border-0">
                    <div class="card-body">
                      <div class="icono mb-2"><i class="bi bi-wifi text-primary"></i></div>
                      <h6 class="fw-semibold text-secondary mb-2">Modo de Asistencia</h6>

                      <select name="modo" class="form-select text-center">
                        <option value="presencial"
                          <?php if (isset($configuracionActual['modo_asistencia']) && $configuracionActual['modo_asistencia'] == 'presencial') echo 'selected'; ?>>
                          Presencial
                        </option>
                        <option value="virtual"
                          <?php if (isset($configuracionActual['modo_asistencia']) && $configuracionActual['modo_asistencia'] == 'virtual') echo 'selected'; ?>>
                          Virtual
                        </option>
                      </select>

                      <small class="text-muted d-block mt-2">Define si el día es presencial o virtual.</small>
                    </div>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="card card-parametro text-center shadow-sm border-0">
                    <div class="card-body">
                      <div class="icono mb-2"><i class="bi bi-clock text-warning"></i></div>
                      <h6 class="fw-semibold text-secondary mb-2">Hora de Entrada</h6>

                      <input type="time"
                        name="hora_entrada"
                        class="form-control text-center"
                        value="<?php echo htmlspecialchars($configuracionActual['hora_entrada'] ?? '08:00'); ?>">

                      <small class="text-muted d-block mt-2">Establece la hora máxima de llegada.</small>
                    </div>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="card card-parametro text-center shadow-sm border-0">
                    <div class="card-body">
                      <div class="icono mb-2"><i class="bi bi-hourglass-split text-danger"></i></div>
                      <h6 class="fw-semibold text-secondary mb-2">Tolerancia (minutos)</h6>

                      <input type="number"
                        name="tolerancia_minutos"
                        class="form-control text-center"
                        placeholder="Ej. 10"
                        value="<?php echo htmlspecialchars($configuracionActual['tolerancia_minutos'] ?? '0'); ?>">

                      <small class="text-muted d-block mt-2">Cuántos minutos se consideran tardanza.</small>
                    </div>
                  </div>
                </div>

                <div class="col-12 text-center mt-3">
                  <button type="submit" name="guardar" class="btn btn-danger px-4 fw-semibold">
                    💾 Guardar Parámetros
                  </button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="tab-pane fade" id="respaldo">
        <div class="card p-4 text-center">
          <h5 class="text-danger">💾 Copia de Seguridad</h5>
          <p>Puedes generar un respaldo de la base de datos o restaurar un archivo.</p>
          <form method="POST">
            <button type="submit" name="generarRespaldo" class="btn btn-primary">
              📤 Generar respaldo
            </button>
          </form>
        </div>
      </div>

      <div class="tab-pane fade" id="auditoria">
        <div class="card p-4">
          <h5 class="text-center text-primary">🕵️ Registro de Auditoría del Sistema</h5>
          <p class="text-center text-muted">Aquí podrás ver los registros de inicio de sesión, acciones realizadas y más.</p>

          <div class="table-responsive mt-3">
            <table class="table table-striped table-bordered text-center">
              <thead class="table-dark">
                <tr>
                  <th>#</th>
                  <th>Usuario</th>
                  <th>Fecha y Hora</th>
                  <th>IP</th>
                  <th>Navegador</th>
                  <th>Sistema Operativo</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($auditorias as $index => $row): ?>
                  <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($row['usuario']) ?></td>
                    <td><?= $row['fecha_hora'] ?></td>
                    <td><?= $row['ip'] ?></td>
                    <td><?= htmlspecialchars($row['navegador']) ?></td>
                    <td><?= htmlspecialchars($row['sistema_operativo']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal de edición de usuario (sin botón dentro del header) -->
    <div class="modal fade" id="editarUsuarioModal" tabindex="-1" aria-labelledby="editarUsuarioLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">

          <div class="modal-header bg-primary text-white rounded-top-4">
            <h5 class="modal-title" id="editarUsuarioLabel">✏️ Editar Usuario</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>

          <div class="modal-body">
            <form id="formEditarUsuarioModal" method="POST">

              <input type="hidden" name="idUsuario" id="modalIdUsuario">

              <div class="mb-3">
                <label class="form-label fw-bold">Nombre</label>
                <input type="text" name="nombre" class="form-control" required>
              </div>

              <div class="mb-3">
                <label class="form-label fw-bold">DNI</label>
                <input type="text" name="dni" class="form-control" required>
              </div>

              <div class="mb-3">
                <label class="form-label fw-bold">Rol</label>
                <select name="idRol" id="modalRolSelect" class="form-select" required>
                  <option value="1">Admin</option>
                  <option value="2">Docente</option>
                  <option value="3">Auxiliar</option>
                </select>
              </div>

              <!-- Cursos asignados: checkboxes -->
              <div class="mb-3" id="cursosDocenteContainer" style="display:none;">
                <label class="form-label fw-bold">Cursos asignados</label>

                <div id="selectCursosDocente" class="border rounded p-2" style="max-height:180px; overflow-y:auto;">
                  <?php foreach ($listaCursos as $c): ?>
                    <div class="form-check">
                      <input class="form-check-input curso-checkbox"
                        type="checkbox"
                        name="cursos[]"
                        value="<?= htmlspecialchars($c['id']) ?>"
                        id="curso<?= htmlspecialchars($c['id']) ?>">
                      <label class="form-check-label" for="curso<?= htmlspecialchars($c['id']) ?>">
                        <?= htmlspecialchars($c['descripcion']) ?>
                      </label>
                    </div>
                  <?php endforeach; ?>
                </div>

                <small class="text-muted">Seleccione uno o varios cursos.</small>
              </div>

              <div class="mb-3">
                <label class="form-label fw-bold">Nueva contraseña</label>
                <input type="password" name="contraseña" class="form-control">
              </div>

              <div class="mb-3">
                <label class="form-label fw-bold">Estado</label>
                <select name="estado" class="form-select">
                  <option value="Activo">Activo</option>
                  <option value="Inactivo">Inactivo</option>
                </select>
              </div>

              <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary" name="editarUsuario">💾 Guardar Cambios</button>
              </div>

            </form>
          </div>

        </div>
      </div>
    </div>

    <!-- Modal de Confirmación -->
    <div class="modal fade" id="confirmarEliminacionModal" tabindex="-1" aria-labelledby="confirmarEliminacionModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
          <div class="modal-header bg-danger text-white">
            <h5 class="modal-title" id="confirmarEliminacionModalLabel">Confirmar acción</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>

          <div class="modal-body text-center">
            <p class="mb-3 fw-bold text-dark">
              ¿Qué deseas hacer con este usuario?
            </p>

            <form id="formEliminarODesactivar" method="POST" action="">
              <input type="hidden" name="idUsuario" id="idUsuarioModal">

              <div class="d-flex justify-content-center gap-3">
                <button type="submit" name="desactivarUsuario" class="btn btn-warning px-4">
                  <i class="bi bi-slash-circle"></i> Desactivar
                </button>

                <button type="submit" name="eliminarUsuario" class="btn btn-danger px-4">
                  <i class="bi bi-trash"></i> Eliminar
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div> <!-- container -->

  <script>
    // Ocultar mensajes temporales
    setTimeout(() => {
      const msg = document.querySelector('.mensaje-temporal');
      if (msg) msg.style.display = 'none';
    }, 3000);

    document.addEventListener("DOMContentLoaded", () => {
      const editarModal = document.getElementById('editarUsuarioModal');

      if (editarModal) {
        editarModal.addEventListener('show.bs.modal', function(event) {
          // boton que disparó el modal
          const button = event.relatedTarget;
          if (!button) return;

          const idUsuario = button.getAttribute('data-id') || '';
          const nombre = button.getAttribute('data-nombre') || '';
          const dni = button.getAttribute('data-dni') || '';
          const rol = button.getAttribute('data-rol') || '';
          const estado = button.getAttribute('data-estado') || '';
          const cursosStr = button.getAttribute('data-cursos') || '';

          // parse cursos asignados (ej: "1,4,7")
          const cursosAsignados = cursosStr.length ? cursosStr.split(',').map(s => s.trim()) : [];

          const cursosContainer = editarModal.querySelector('#cursosDocenteContainer');

          // Mostrar/ocultar campo cursos según rol
          if (rol === "2") {
            cursosContainer.style.display = "block";
          } else {
            cursosContainer.style.display = "none";
          }

          // Desmarcar todos los checkboxes y marcar los asignados
          editarModal.querySelectorAll('.curso-checkbox').forEach(chk => chk.checked = false);
          cursosAsignados.forEach(idCurso => {
            const chk = editarModal.querySelector(`.curso-checkbox[value="${idCurso}"]`);
            if (chk) chk.checked = true;
          });

          // rellenar campos
          const modal = this;
          if (modal.querySelector('input[name="nombre"]')) modal.querySelector('input[name="nombre"]').value = nombre;
          if (modal.querySelector('input[name="dni"]')) modal.querySelector('input[name="dni"]').value = dni;
          if (modal.querySelector('select[name="idRol"]')) modal.querySelector('select[name="idRol"]').value = rol;
          if (modal.querySelector('select[name="estado"]')) modal.querySelector('select[name="estado"]').value = estado;
          if (modal.querySelector('#modalIdUsuario')) modal.querySelector('#modalIdUsuario').value = idUsuario;
        });
      }

      // Cuando se cambie el rol dentro del modal, mostrar/ocultar cursos
      const roleSelect = document.getElementById('modalRolSelect');
      if (roleSelect) {
        roleSelect.addEventListener('change', function() {
          const cursosContainer = document.getElementById('cursosDocenteContainer');
          if (this.value === "2") {
            cursosContainer.style.display = "block";
          } else {
            cursosContainer.style.display = "none";
            // opcional: desmarcar todos si se oculta
            document.querySelectorAll('.curso-checkbox').forEach(chk => chk.checked = false);
          }
        });
      }

      // Modal eliminación: meter id en input oculto
      const eliminarModal = document.getElementById('confirmarEliminacionModal');
      if (eliminarModal) {
        eliminarModal.addEventListener('show.bs.modal', function(event) {
          const button = event.relatedTarget;
          if (!button) return;
          const idUsuario = button.getAttribute('data-id') || '';
          const inputId = eliminarModal.querySelector('#idUsuarioModal');
          if (inputId) inputId.value = idUsuario;
        });
      }
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>