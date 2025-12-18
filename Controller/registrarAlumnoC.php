<?php
require_once "../models/registrarAlumnoM.php";

class registrarAlumnoC {

    public function procesarRegistro() {

        require "../config/conexion.php";
        $model = new registrarAlumnoM($conexion);

        // Datos comunes
        $grado     = $_POST["grado"];
        $seccion   = $_POST["seccion"];
        $periodo   = $_POST["periodo"];

        $alumnos   = $_POST["alumnos"]; // array de alumnos de la tabla

        $resultados = [];

        foreach ($alumnos as $a) {

            $dni       = $a["dni"];
            $nom       = $a["nombres"];
            $ape       = $a["apellidos"];
            $fnac      = $a["fnac"];
            $sexo      = $a["sexo"];
            $cel       = $a["celular"];

            // 1. ¿Existe en newusuario?
            if (!$model->alumnoExiste($dni)) {
                $model->registrarEnUsuarios($dni, $nom, $ape, $fnac, $sexo, $cel);
                $resultados[] = "Alumno $dni registrado en NEWUSUARIO ✔";
            }

            // 2. ¿Ya está matriculado?
            if ($model->estaMatriculado($dni, $periodo)) {
                $resultados[] = "⚠ El alumno $dni YA estaba matriculado";
                continue;
            }

            // 3. Registrar matrícula
            $model->registrarMatricula($dni, $grado, $seccion, $periodo);
            $resultados[] = "Matrícula del alumno $dni registrada ✔";
        }

        // Guardar respuesta para la vista
        $_SESSION["mensaje_registro"] = $resultados;
        header("Location: ../views/gestionarAlumno.php");
    }
}
?>
