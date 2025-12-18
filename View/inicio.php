<?php
require_once "../Controller/configurarSistemaC.php"; // <--- NUEVO
require_once "../Controller/alumnosRiesgoC.php";
session_start();

// Verificar si el usuario inició sesión
if (!isset($_SESSION['usuario']) || !isset($_SESSION['idRol'])) {
  header("Location: ../View/login.html");
  exit;
}
// Tomar datos de la sesión
$usuario = $_SESSION['usuario'];
$idRol = $_SESSION['idRol'];

// --- INICIO: Obtener el Modo de Asistencia (MOVIDO AQUÍ) ---
$controllerConfig = new ConfigurarSistemaC();
$configuracionActual = $controllerConfig->obtenerConfiguracion();
$modo_asistencia = $configuracionActual['modo_asistencia'] ?? 'presencial';
// --- INICIO: Detección de Riesgo Semanal para Alerta ---
$hay_alumnos_en_riesgo = false;
$r = null; // Inicializar en null

// === Función para traducir texto EN -> ES usando LibreTranslate (gratis) ===
function traducirAlEspanol($texto)
{
  // Verifica si cURL está disponible
  if (!function_exists('curl_init')) {
    return $texto; // Fallback si cURL no está disponible
  }

  // --- Configuración de la API de Traducción ---
  $url = "https://libretranslate.de/translate";

  // Los datos deben ser codificados como JSON para la API LibreTranslate.
  // NOTA: La API LibreTranslate generalmente espera JSON en el cuerpo
  // si se envía "Content-Type: application/json".
  // Si la API solo acepta 'application/x-www-form-urlencoded' (como en tu código original),
  // el array $data se debe pasar directamente a CURLOPT_POSTFIELDS.

  $data = [
    'q' => $texto,
    'source' => 'en',
    'target' => 'es',
    'format' => 'text'
  ];

  // --- Inicializar cURL ---
  $ch = curl_init($url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

  // Configurar POST y los datos
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data)); // Usamos http_build_query para application/x-www-form-urlencoded

  // Configurar encabezados
  curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/x-www-form-urlencoded", // Mantenemos el Content-Type original
    "User-Agent: Mozilla/5.0"
  ]);

  // Opcional: Aumentar el tiempo de espera si tarda mucho (5 segundos)
  curl_setopt($ch, CURLOPT_TIMEOUT, 5);

  $response = curl_exec($ch);
  $error = curl_error($ch);
  curl_close($ch);

  // --- Manejo de la Respuesta ---

  // 1. Manejar error de cURL
  if ($error) {
    // En un entorno de desarrollo, deberías registrar este error para ver el problema.
    // error_log("Error de cURL en traducción: " . $error); 
    return $texto; // Fallback si cURL falla
  }

  // 2. Decodificar la respuesta JSON
  $json = json_decode($response, true);

  // 3. Devolver el texto traducido o el original si hay error en el JSON
  // El formato de LibreTranslate es: {"translatedText": "..."}
  if (isset($json["translatedText"]) && $json["translatedText"] !== null) {
    return $json["translatedText"];
  }

  // 4. Si falla la traducción o el JSON no tiene el campo, devuelve el texto original
  return $texto;
}

// === La función mensajeAleatorio (sin cambios necesarios) ===
function mensajeAleatorio()
{
  // ... Tu código de mensajeAleatorio es correcto ...
  $apis = [
    "https://api.quotable.io/random", // Frases motivacionales
    "https://uselessfacts.jsph.pl/random.json?language=en", // Datos curiosos
    "https://v2.jokeapi.dev/joke/Any?type=single", // Chistes
    "https://riddles-api.vercel.app/random" // Acertijos
  ];

  $api = $apis[array_rand($apis)];
  // NOTA: Usar cURL para todas las peticiones es más robusto que @file_get_contents.
  // Aquí mantendremos @file_get_contents por simplicidad, pero se recomienda cURL.
  $json = @file_get_contents($api);

  if (!$json) {
    return "No se pudo cargar un mensaje. ¡Pero sigue adelante! 😄";
  }

  $data = json_decode($json, true);
  $texto = "";
  $autor = null;

  // === Detectamos el tipo de contenido automáticamente ===
  if (isset($data['content'])) {
    // Frases motivacionales
    $texto = $data['content'];
    $autor = $data['author'] ?? null;
  } elseif (isset($data['text'])) {
    // Datos curiosos
    $texto = $data['text'];
  } elseif (isset($data['joke'])) {
    // Chiste
    $texto = $data['joke'];
  } elseif (isset($data['riddle'])) {
    // Acertijo
    $texto = $data['riddle'];
  } else {
    $texto = "Hoy es un buen día para aprender algo nuevo 🚀";
  }

  // === Traducir siempre al español ===
  // La corrección clave está aquí:
  $textoTraducido = traducirAlEspanol($texto);

  // === Mostrar autor si existe ===
  if ($autor) {
    // NOTA: Idealmente, el autor también debería ser traducido si la API no lo hace,
    // pero lo dejaremos así para simplificar.
    return $textoTraducido . "<br><small class='text-muted'>— " . htmlspecialchars($autor) . "</small>";
  }

  return $textoTraducido;
}



try {
  // 1. Configurar la semana actual (igual que en alumnosRiesgo.php)
  date_default_timezone_set('America/Lima');
  $semana_actual = date('W'); // ¡Corregido!
  $year_actual = date('Y');

  // 2. Ejecutar las consultas
  $r = new RiesgoController();
  // NOTA: Solo necesitamos el conteo, no los datos completos en el inicio.
  // Aunque usaremos las funciones completas para simplificar la lógica.
  $riesgo_faltas = $r->faltasConsecutivas($year_actual, $semana_actual);
  $riesgo_tardanzas_consecutivas = $r->tardanzasConsecutivas($year_actual, $semana_actual);
  $riesgo_faltas_semanales = $r->faltasSemana($year_actual, $semana_actual);
  $riesgo_tardanzas_semanales = $r->tardanzasSemana($year_actual, $semana_actual);

  // 3. Establecer la bandera de riesgo si CUALQUIERA de las listas no está vacía
  if (
    !empty($riesgo_faltas) ||
    !empty($riesgo_tardanzas_consecutivas) ||
    !empty($riesgo_faltas_semanales) ||
    !empty($riesgo_tardanzas_semanales)
  ) {
    $hay_alumnos_en_riesgo = true;
  }
} catch (Throwable $e) {
  // Si hay un error de conexión, asumimos que no hay riesgo (o registramos el error)
  error_log("Error al detectar riesgo en inicio.php: " . $e->getMessage());
  $hay_alumnos_en_riesgo = false;
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Inicio - Sistema de Asistencia</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Hoja de estilos personalizada -->
  <link rel="stylesheet" href="../styles/inicio.css">
</head>

<body>
  <!-- Header -->
  <header class="d-flex justify-content-between align-items-center p-3">
    <div class="d-flex align-items-center">
      <h1 class="fs-4 m-0 fw-bold"><i class="bi bi-building me-2"></i>Sistema de Asistencia</h1>
      <span class="user-info ms-3">
        <i class="bi bi-person-circle me-1"></i>
        <?php echo htmlspecialchars($usuario); ?> -
        Rol: <span id="current-role"><?php echo $idRol; ?></span>
        <span class="role-badge" id="role-name"></span>
      </span>
    </div>

    <div class="dropdown">
      <button class="btn btn-light dropdown-toggle" type="button" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-person-gear me-1"></i> Opciones
      </button>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
        <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Ajustes</a></li>
        <li>
          <hr class="dropdown-divider">
        </li>
        <li><a class="dropdown-item" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión</a></li>
      </ul>
    </div>
  </header>

  <!-- Contenido principal -->
  <div class="main-container text-center">

    <!-- FRASE ALEATORIA BONITA
    <div class="frase-container fade-up" style="margin-bottom: 35px;">
      <div class="card shadow-sm border-0 p-4"
        style="max-width: 800px; margin: 0 auto; border-radius: 16px; background: #ffffff;">
        <h5 class="fw-bold text-secondary mb-2">
          <i class="bi bi-stars text-warning me-2"></i>Mensaje del día
        </h5>
        <p class="fs-5 text-muted fst-italic" id="fraseTexto">
          <?php echo mensajeAleatorio(); ?>
        </p>
      </div>
    </div> -->

    <div class="row g-4 justify-content-center">

      <!-- Fila 1 -->

      <div class="col-md-4 fade-up fade-delay-1" id="card-asistencia">
        <div class="card-circle" onclick="location.href='asistencia.php'">
          <i class="bi bi-person-check"></i>
          <h3>Asistencia del alumnado</h3>
        </div>
      </div>

      <div class="col-md-4 fade-up fade-delay-7 d-none" id="card-presencial">
        <div class="card-circle" onclick="location.href='tablaPresencial.php'" style="cursor:pointer;">
          <i class="bi bi-clipboard-check"></i>
          <h3>Asistencia por Clase<br>(Presencial)</h3>
        </div>
      </div>


      <div class="col-md-4 fade-up fade-delay-3" id="card-reportes">
        <div class="card-circle" onclick="location.href='reportes.php'">
          <i class="bi bi-bar-chart"></i>
          <h3>Reportes</h3>
        </div>
      </div>

      <div class="col-md-4 fade-up fade-delay-2">
        <div class="card-circle" onclick="location.href='gestionarAlumno.php'">
          <i class="bi bi-people"></i>
          <h3>Gestión de estudiantes</h3>
        </div>
      </div>

      <!-- Fila 2 -->
      <div class="col-md-4 fade-up fade-delay-4" id="card-exportar">
        <div class="card-circle" onclick="location.href='exportar.php'" style="cursor:pointer;">
          <i class="bi bi-file-earmark-arrow-down"></i>
          <h3>Exportar Resultados</h3>
        </div>
      </div>

      <div class="col-md-4 fade-up fade-delay-5" id="card-configuracion">
        <div class="card-circle" onclick="location.href='configurar.php'" style="cursor:pointer;">
          <i class="bi bi-gear"></i>
          <h3>Configuración</h3>
        </div>
      </div>

      <div class="col-md-4 fade-up fade-delay-6" id="card-irregularidades">
        <?php
        $clase_alerta = $hay_alumnos_en_riesgo ? ' card-alert-active' : '';
        ?>
        <div class="card-circle<?php echo $clase_alerta; ?>" onclick="location.href='alumnosRiesgo.php'" style="cursor:pointer;">
          <i class="bi bi-exclamation-triangle"></i>
          <h3>Alumnos en Riesgo</h3>
          <?php if ($hay_alumnos_en_riesgo): ?>
            <span class="badge bg-danger rounded-pill position-absolute top-0 end-0 mt-2 me-2 pulse-badge">¡ALERTA!</span>
          <?php endif; ?>
        </div>
      </div>

      <!-- NUEVA CARD: Registrar Alumno -->
      <div class="col-md-4 fade-up fade-delay-7" id="card-registrar-alumno">
        <div class="card-circle" onclick="location.href='registrarAlumno.php'" style="cursor:pointer;">
          <i class="bi bi-person-add"></i>
          <h3>Registrar/Eliminar Alumnos</h3>
        </div>
      </div>

      <div class="col-md-4 fade-up fade-delay-8" id="card-importar">
        <div class="card-circle" onclick="location.href='importar.php'" style="cursor:pointer;">
          <i class="bi bi-file-earmark-arrow-up"></i>
          <h3>Importar</h3>
        </div>
      </div>



    </div>
  </div>



  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    const idRol = <?php echo $idRol; ?>;
    const modoAsistencia = "<?php echo $modo_asistencia; ?>"; // <--- AHORA DISPONIBLE

    function aplicarPermisosPorRol(idRol) {
      // Resetear la visibilidad de todas las tarjetas antes de aplicar filtros por rol
      document.getElementById('card-asistencia').classList.remove('d-none');
      document.getElementById('card-reportes').classList.remove('d-none');
      document.getElementById('card-configuracion').classList.remove('d-none');
      document.getElementById('card-presencial').classList.remove('d-none'); // ✔ AGREGADO
      // La tarjeta de Alumnos en Riesgo ya está visible por defecto, no necesita reset.

      let roleName = '';
      let badgeClass = '';

      switch (idRol) {
        case 1:
          roleName = 'Administrador';
          badgeClass = 'badge-admin';
          // Admin ve todo
          break;
        case 2: // ROL DOCENTE
          roleName = 'Docente';
          badgeClass = 'badge-teacher';

          // Ocultar tarjetas administrativas y de gestión:
          document.getElementById('card-reportes').classList.add('d-none');
          document.getElementById('card-configuracion').classList.add('d-none');
          // Ocultar Gestión de estudiantes (ya que no tiene un ID en el HTML que me mostraste)
          const cardGestion = document.querySelector('div[onclick*="gestionarAlumno.php"]').closest('.col-md-4');
          if (cardGestion) cardGestion.classList.add('d-none');


          // Lógica de Asistencia: Visible SOLO en modo VIRTUAL
          if (modoAsistencia === 'virtual') {
            // Si es virtual, asegurar que se muestre.
            document.getElementById('card-asistencia').classList.remove('d-none');
          } else {
            // Si es presencial, asegurar que se oculte.
            document.getElementById('card-asistencia').classList.add('d-none');
          }

          // NUEVO: Módulo de asistencia por clase (solo presencial)
          if (modoAsistencia === 'presencial') {
            document.getElementById('card-presencial').classList.remove('d-none');
          } else {
            document.getElementById('card-presencial').classList.add('d-none');
          }

          break; // Fin de Docente
        case 3:
          roleName = 'Auxiliar';
          badgeClass = 'badge-aux';
          document.getElementById('card-configuracion').classList.add('d-none');
          // Ocultar Gestión de estudiantes para el Auxiliar
          const cardGestionAux = document.querySelector('div[onclick*="gestionarAlumno.php"]').closest('.col-md-4');
          if (cardGestionAux) cardGestionAux.classList.add('d-none');
          break;

        case 4: // ASUMIMOS ID DE ROL DOCENTE ES 4
          roleName = 'Docente';
          badgeClass = 'badge-teacher';

          // 🛑 DOCENTE: Ocultar todo por defecto, excepto la lógica de Asistencia
          document.getElementById('card-reportes').classList.add('d-none');
          document.getElementById('card-configuracion').classList.add('d-none');
          document.getElementById('card-configuracion').classList.add('d-none');
          // La tarjeta de riesgo y exportar deben estar visibles (si aplica a docentes)

          // Lógica específica para ASISTENCIA DEL ALUMNADO:
          if (modoAsistencia === 'presencial') {
            // Si es Docente Y Presencial: OCULTAR
            document.getElementById('card-asistencia').classList.add('d-none');
          } else {
            // Si es Docente Y Virtual: MOSTRAR
            // No se necesita hacer nada, ya que se quitó d-none al inicio.
          }
          break;

        default:
          roleName = 'Desconocido';
          badgeClass = 'badge-user';
      }

      const roleBadge = document.getElementById('role-name');
      roleBadge.textContent = roleName;
      roleBadge.className = 'role-badge ' + badgeClass;
    }

    document.addEventListener('DOMContentLoaded', () => {
      aplicarPermisosPorRol(idRol);
    });
  </script>
</body>

</html>