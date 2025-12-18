<?php
require_once "../db/conexion.php";
require_once "../Models/registroAsistencia.php";

class RegistroAsistenciasC
{
    private $modelo;

    public function __construct()
    {
        $db = (new Conexion())->getConexion();
        $this->modelo = new RegistroAsistencias($db);
    }

    // =====================================================================
    //          MÉTODOS DEL MODO PRESENCIAL (Escaneo de Códigos)
    // =====================================================================

    public function procesarAsistencia()
    {
        $mensaje = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['codigo'])) {
            $codigo = trim($_POST['codigo']);
            $alumno = $this->modelo->buscarAlumno($codigo); // Busca por DNI o Código

            if ($alumno) {
                // El registro de asistencia ya incluye la modalidad 'presencial' y hora actual
                $resultado = $this->modelo->registrarAsistencia($alumno['idmatricula']);

                switch ($resultado) {
                    case "registrado":
                        $mensaje = "✅ Asistencia registrada correctamente.";
                        break;
                    case "ya_registrado":
                        $mensaje = "⚠️ Este alumno ya registró asistencia hoy.";
                        break;
                    case "error":
                        $mensaje = "❌ Ocurrió un error al registrar la asistencia.";
                        break;
                    default:
                        $mensaje = "⚠️ No se pudo procesar la asistencia.";
                }
            } else {
                $mensaje = "❌ No se encontró un alumno con ese código.";
            }
        }

        // Retorna la lista completa o filtrada de asistencias históricas
        $asistencias = $this->modelo->listarAsistencias();
        return ["data" => $asistencias, "msg" => $mensaje];
    }

    // 🔹 Obtener asistencias filtradas por grado y sección (Historial)
    public function obtenerAsistenciasPorGradoYSeccion()
    {
        $grado = $_POST['grado'] ?? '';
        $seccion = $_POST['seccion'] ?? '';

        if (empty($grado) || empty($seccion)) {
            return ['status' => 'error', 'msg' => 'Debe seleccionar grado y sección.', 'datos' => []];
        }

        $resultado = $this->modelo->listarAsistenciasPorGradoYSeccion($grado, $seccion);

        if (empty($resultado)) {
            return ['status' => 'info', 'msg' => 'No se encontraron asistencias para este grupo.', 'datos' => []];
        }

        return ['status' => 'success', 'msg' => '', 'datos' => $resultado];
    }

    // =====================================================================
    //          MÉTODOS DEL MODO VIRTUAL (Registro Manual por Lote)
    // =====================================================================

    // 🔹 Paso 1: Cargar la lista de alumnos de un grupo (para la tabla de registro)
    public function cargarAlumnosPorGrupo()
    {
        $grado = $_POST['grado'] ?? '';
        $seccion = $_POST['seccion'] ?? '';

        if (empty($grado) || empty($seccion)) {
            // Se asume que este método existe en tu Modelo para buscar alumnos por matrícula/grupo
            return ['status' => 'error', 'msg' => 'Faltan filtros.', 'datos' => []];
        }

        // Asumiendo que existe un método en el modelo para obtener la lista de alumnos
        // Nota: El modelo debe devolver: idmatricula, dni, nombres, apellidos
        $alumnos = $this->modelo->obtenerAlumnosPorGrupo($grado, $seccion);

        if (empty($alumnos)) {
            return ['status' => 'info', 'msg' => 'No se encontraron alumnos en este grupo.', 'datos' => []];
        }

        return ['status' => 'success', 'msg' => '', 'datos' => $alumnos];
    }

    // 🔹 Paso 2: Registrar la asistencia por lote (Guardar formulario)
    public function registrarAsistenciaPorLote()
    {
        // 1. Validar la existencia de los datos clave del lote
        if (!isset($_POST['asistencias'], $_POST['fecha_lote'], $_POST['modalidad_lote'])) {
            return ['status' => 'error', 'msg' => 'Datos de lote incompletos.'];
        }

        $datosLote = [
            'fecha'     => $_POST['fecha_lote'],
            'modalidad' => $_POST['modalidad_lote'], // Será 'virtual'
            'asistencias' => $_POST['asistencias']
        ];

        // 2. Llamar al Modelo para la inserción masiva (el modelo debe manejar la inserción/validación)
        // Debes crear el método 'insertarLoteDeAsistencias' en tu Modelo
        $resultado = $this->modelo->insertarLoteDeAsistencias($datosLote);

        if ($resultado['status'] === 'success') {
            return ['status' => 'success', 'msg' => "✅ Asistencias registradas: {$resultado['count']} alumnos."];
        } else {
            return ['status' => 'error', 'msg' => "❌ Error al guardar el lote. Detalles: {$resultado['msg']}"];
        }
    }

    /*public function mostrarResumenAsistencia()
    {
        $resumen = $this->modelo->obtenerResumenAsistenciaDiaria();
        include '../View/tuVistaResumen.php';
    }*/

    // 🔹 Obtener resumen diario para AJAX
    public function obtenerResumenAsistenciaAjax()
    {
        $resumen = $this->modelo->obtenerResumenAsistenciaDiaria();
        header('Content-Type: application/json');
        echo json_encode($resumen);
        exit;
    }
}

// =====================================================================
//      PUNTO DE ENTRADA ÚNICO (Para peticiones AJAX)
// =====================================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new RegistroAsistenciasC();
    $accion = $_POST['accion'] ?? '';
    $resultado = [];

    // --- LÓGICA MODO VIRTUAL (AJAX) ---
    if ($accion === 'cargar_alumnos') {
        $resultado = $controller->cargarAlumnosPorGrupo();
    } 
    elseif (isset($_POST['modalidad_lote']) && $_POST['modalidad_lote'] === 'virtual') {
        $resultado = $controller->registrarAsistenciaPorLote();
    }

    // --- NUEVO: Resumen de asistencia para el sidebar ---
    elseif ($accion === 'resumen_diario') {
        $controller->obtenerResumenAsistenciaAjax(); 
        exit; // IMPORTANTE
    }

    // --- LÓGICA MODO PRESENCIAL (AJAX) ---
    elseif (isset($_POST['seccion'])) {
        $resultado = $controller->obtenerAsistenciasPorGradoYSeccion();
    }

    // --- Respuesta general ---
    if (!empty($resultado)) {
        header('Content-Type: application/json');
        echo json_encode($resultado);
        exit;
    }
}


// Nota: La función 'procesarAsistencia()' (escaneo presencial)
// es llamada desde asistencia.php directamente y no necesita AJAX aquí.