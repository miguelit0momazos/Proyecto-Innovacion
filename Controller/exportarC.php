<?php
require_once "../db/conexion.php";
require_once "../Models/exportarM.php";


// Detectar si la solicitud es exportación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['exportar'])) {

    $grado = $_POST['grado'] ?? '';
    $seccion = $_POST['seccion'] ?? '';
    $mes = $_POST['mes'] ?? '';
    $tipo = $_POST['exportar']; // pdf | excel

    if (!$grado || !$seccion || !$mes) {
        die("Faltan parámetros para exportar.");
    }

    $db = (new Conexion())->getConexion();
    $modelo = new ExportarM($db);

    // Obtener la data
    $datos = $modelo->obtenerAsistenciasPorMes($grado, $seccion, $mes);

    if ($tipo === "pdf") {
        require "../libs/fpdf/fpdf.php";
    
        // --- FUNCIONES AUXILIARES ---
        // Mapear estado a código corto
        function mapEstado($estado) {
            $estado = strtolower($estado);
            return match($estado) {
                'temprano' => 'P',
                'tarde' => 'T',
                'falta' => 'I',
                'feriado' => 'F',
                default => '',
            };
        }
    
        // Obtener días lectivos del mes
        list($anio, $mesNum) = explode('-', $mes);
        $anio = (int)$anio;
        $mesNum = (int)$mesNum;
        $diasLectivos = [];
        $numDias = cal_days_in_month(CAL_GREGORIAN, $mesNum, $anio);
        for ($d = 1; $d <= $numDias; $d++) {
            $fecha = strtotime("$anio-$mesNum-$d");
            $diaSemana = date('w', $fecha); // 0=Dom, 6=Sáb
            if ($diaSemana != 0 && $diaSemana != 6) {
                $diasLectivos[] = $d;
            }
        }
    
        // Agrupar por estudiante
        $estudiantes = [];
        foreach ($datos as $fila) {
            $dni = $fila['dni'];
            if (!isset($estudiantes[$dni])) {
                $estudiantes[$dni] = [
                    'dni' => $dni,
                    'apellidopat' => $fila['apellidopat'],
                    'apellidomat' => $fila['apellidomat'],
                    'nombres' => $fila['nombres'],
                    'estados' => []
                ];
            }
            $dia = (int)date('d', strtotime($fila['fecha']));
            $estudiantes[$dni]['estados'][$dia] = mapEstado($fila['estado_asistencia']);
        }
    
        // --- CREAR PDF ---
        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, "Reporte de Asistencias - $grado $seccion - $mes", 0, 1, 'C');
    
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(10, 7, 'N°', 1);
        $pdf->Cell(25, 7, 'DNI', 1);
        $pdf->Cell(35, 7, 'A. Paterno', 1);
        $pdf->Cell(35, 7, 'A. Materno', 1);
        $pdf->Cell(40, 7, 'Nombres', 1);
    
        foreach ($diasLectivos as $d) {
            $pdf->Cell(7, 7, $d, 1);
        }
        $pdf->Ln();
    
        $pdf->SetFont('Arial', '', 7);
        $n = 1;
        foreach ($estudiantes as $est) {
            $pdf->Cell(10, 6, $n++, 1);
            $pdf->Cell(25, 6, $est['dni'], 1);
            $pdf->Cell(35, 6, $est['apellidopat'], 1);
            $pdf->Cell(35, 6, $est['apellidomat'], 1);
            $pdf->Cell(40, 6, $est['nombres'], 1);
    
            foreach ($diasLectivos as $d) {
                $estado = $est['estados'][$d] ?? '';
                $pdf->Cell(7, 6, $estado, 1, 0, 'C');
            }
            $pdf->Ln();
        }
    
        $pdf->Output("I", "Asistencias-$grado$seccion-$mes.pdf");
        exit;
    }
    

    if ($tipo === "excel") {
        // --- EXPORTAR EXCEL CON DIAS LECTIVOS ---
        header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
        header("Content-Disposition: attachment; filename=Asistencias-$grado$seccion-$mes.xls");
        header("Pragma: no-cache");
        header("Expires: 0");
    
        // Función para mapear estado
        function mapEstado($e) {
            if (!$e) return '';
            switch (strtolower($e)) {
                case 'temprano': return 'P';
                case 'tarde': return 'T';
                case 'falta': return 'I';
                case 'feriado': return 'F';
                default: return '';
            }
        }
    
        // Obtener días lectivos del mes
        list($anio, $mesNum) = explode('-', $mes);
        $dias = [];
        $numDias = cal_days_in_month(CAL_GREGORIAN, $mesNum, $anio);
        for ($d = 1; $d <= $numDias; $d++) {
            $fecha = mktime(0, 0, 0, $mesNum, $d, $anio);
            $diaSemana = date('w', $fecha); // 0=Dom, 6=Sab
            if ($diaSemana != 0 && $diaSemana != 6) $dias[] = $d;
        }
    
        // Agrupar datos por estudiante
        $estudiantes = [];
        foreach ($datos as $fila) {
            if (!isset($estudiantes[$fila['dni']])) {
                $estudiantes[$fila['dni']] = [
                    'dni' => $fila['dni'],
                    'apellidopat' => $fila['apellidopat'],
                    'apellidomat' => $fila['apellidomat'],
                    'nombres' => $fila['nombres'],
                    'estados' => []
                ];
            }
            $dia = (int)date('d', strtotime($fila['fecha']));
            $diaSemana = date('w', strtotime($fila['fecha']));
            if ($diaSemana != 0 && $diaSemana != 6) {
                $estudiantes[$fila['dni']]['estados'][$dia] = mapEstado($fila['estado_asistencia']);
            }
        }
    
        // Construir tabla
        echo "<table border='1'>";
        echo "<tr><th>N°</th><th>DNI</th><th>Apellido Paterno</th><th>Apellido Materno</th><th>Nombres</th>";
        foreach ($dias as $d) echo "<th>$d</th>";
        echo "</tr>";
    
        $num = 1;
        foreach ($estudiantes as $est) {
            echo "<tr>";
            echo "<td>$num</td>";
            echo "<td>{$est['dni']}</td>";
            echo "<td>{$est['apellidopat']}</td>";
            echo "<td>{$est['apellidomat']}</td>";
            echo "<td>{$est['nombres']}</td>";
            foreach ($dias as $d) {
                $estado = $est['estados'][$d] ?? '';
                echo "<td>$estado</td>";
            }
            echo "</tr>";
            $num++;
        }
        echo "</table>";
        exit;
    }
    
    die("Tipo de exportación inválido.");
}

// --------------------------------------------------------------
// 🔵 SI NO ES EXPORTACIÓN: flujo original para la vista previa
// --------------------------------------------------------------

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $grado = $_POST['grado'] ?? '';
    $seccion = $_POST['seccion'] ?? '';
    $mes = $_POST['mes'] ?? '';

    if ($grado && $seccion && $mes) {
        $db = (new Conexion())->getConexion();
        $modelo = new ExportarM($db);
        $datos = $modelo->obtenerAsistenciasPorMes($grado, $seccion, $mes);
        echo json_encode($datos);
    } else {
        echo json_encode([]);
    }
}
?>
