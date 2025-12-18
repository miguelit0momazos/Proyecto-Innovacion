<?php

require_once "../Models/reportesM.php";



class ReportesC

{

    private $model;



    public function __construct($conexion)

    {

        $this->model = new ReportesM($conexion);

    }



    /**

     * Total de estudiantes asistidos hoy (NO afectado por filtros)

     */

    public function obtenerTotalAsistenciasHoy()

    {

        return $this->model->getTotalAsistenciasHoy();

    }

    // --- FUNCIÓN AUXILIAR PARA CALCULAR RANGO DE FECHAS ---

    /**

     * Calcula el rango de fechas (inicio y fin) basado en el filtro aplicado.

     * Prioriza la búsqueda semanal sobre la diaria.

     * Es pública para ser llamada directamente desde la vista.

     * @return array{'inicio': string, 'fin': string} | null

     */

    public function calcularRangoFechas()

    {

        $semana_param = $_GET['semana'] ?? null;

        $fecha_dia_param = $_GET['fecha_dia'] ?? null;

        $hoy = date('Y-m-d');

        // 1. PRIORIDAD: Filtro Semanal (YYYY-W##)

        if (!empty($semana_param)) {

            list($year, $week) = explode('-W', $semana_param);

            // Calculamos el Lunes de esa semana (día 1)

            $fecha_inicio = date('Y-m-d', strtotime("{$year}W{$week}1"));

           

            // Calculamos el Viernes de esa semana (día 5)

            $fecha_fin = date('Y-m-d', strtotime("{$year}W{$week}5"));



            return ['inicio' => $fecha_inicio, 'fin' => $fecha_fin];

        }

        // 2. SEGUNDA PRIORIDAD: Filtro Diario

        if (!empty($fecha_dia_param)) {

            // La fecha de inicio y fin es el mismo día.

            return ['inicio' => $fecha_dia_param, 'fin' => $fecha_dia_param];

        }

        // 3. POR DEFECTO: Si no hay filtro de fecha, devolvemos null.

        return null;

    }


    // --- FUNCIONES DE OBTENCIÓN ACTUALIZADAS PARA USAR RANGO ---



    /**

     * Resumen de asistencias según los filtros aplicados.

     */

    public function obtenerResumenAsistencias($rango_fechas)

    {

        $grado = $_GET['grado'] ?? null;

        $seccion = $_GET['seccion'] ?? null;

        $hoy = date('Y-m-d'); // Definir $hoy dentro del ámbito



        // CORRECCIÓN DE WARNINGS: Usar $hoy como fallback si $rango_fechas es null

        $fecha_inicio = $rango_fechas['inicio'] ?? $hoy;

        $fecha_fin = $rango_fechas['fin'] ?? $hoy;



        // Llama al modelo con el nuevo formato de rango

        return $this->model->getResumenAsistencias($fecha_inicio, $fecha_fin, $grado, $seccion);

    }



    /**

     * Listado de asistencias según los filtros aplicados.

     * Elige entre listado detallado (diario) o listado pivotado (semanal).

     */

    public function obtenerListadoAsistencias($rango_fechas)

    {

        $grado = $_GET['grado'] ?? null;

        $seccion = $_GET['seccion'] ?? null;

        $hoy = date('Y-m-d');

       

        // Usar $hoy como fallback si $rango_fechas es null (aunque la vista debe evitar este caso)

        $fecha_inicio = $rango_fechas['inicio'] ?? $hoy;

        $fecha_fin = $rango_fechas['fin'] ?? $hoy;



        // Determinar si el filtro es para un solo día (MODO DIARIO) o un rango (MODO SEMANAL)

        $es_modo_semanal = ($fecha_inicio !== $fecha_fin);



        if ($es_modo_semanal) {

            // ⭐ CLAVE: Modo semanal, usamos la función PIVOTADA (1 fila por alumno)

            // Asegúrate de que esta es la función que agregaste a ReportesM.php

            return $this->model->getListadoAsistenciasPivotado($fecha_inicio, $fecha_fin, $grado, $seccion);

        } else {

            // ⭐ CLAVE: Modo diario, usamos la función DETALLADA (1 fila por asistencia)

            // Esta función debe ser la que ya tenías antes.

            return $this->model->getListadoAsistencias($fecha_inicio, $fecha_fin, $grado, $seccion);

        }

    }

}