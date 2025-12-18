<?php
require_once "../db/conexion.php";
require_once "../Models/gestionarUsuariosM.php";
require_once "../Models/cursosM.php";

class GestionarUsuariosC
{
    private $modelo;
    private $modelCursos;

    public function __construct()
    {
        $db = (new Conexion())->getConexion();
        $this->modelo = new GestionarUsuariosM($db);
        $this->modelCursos = new CursosM($db);
    }

    public function listarUsuarios()
    {
        return $this->modelo->obtenerUsuarios();

        // Asegúrate que $this->modelCursos está definido en el __construct
        foreach ($usuarios as &$u) {
            // obtenerCursosDocente debe devolver un array de ids: [1,4,7]
            $u['cursos_asignados'] = $this->modelCursos->obtenerCursosDocente($u['idUsuario']);
        }

        return $usuarios;
    }

    public function listarCursos()
    {
        return $this->modelCursos->obtenerCursos();
    }

    public function editarUsuario($datos)
    {
        $idUsuario = $datos['idUsuario'];
        $nombre = $datos['nombre'];
        $dni = $datos['dni'];
        $idRol = $datos['idRol'];
        $estado = $datos['estado'];
        $contraseña = !empty($datos['contraseña']) ? $datos['contraseña'] : null;

        // Actualiza usuario
        $resultado = $this->modelo->actualizarUsuario(
            $idUsuario,
            $nombre,
            $dni,
            $idRol,
            $estado,
            $contraseña
        );

        // Si es docente
        if ($idRol == 2) {

            // Eliminar cursos actuales
            $this->modelCursos->eliminarCursosDocente($idUsuario);

            // Si envió cursos
            if (isset($datos['cursos']) && is_array($datos['cursos'])) {
                foreach ($datos['cursos'] as $curso) {
                    $this->modelCursos->asignarCursoDocente($idUsuario, $curso);
                }
            }
        }

        return $resultado;
    }

    public function desactivarUsuario($idUsuario)
    {
        return $this->modelo->desactivarUsuario($idUsuario);
    }

    public function eliminarUsuario($idUsuario)
    {
        return $this->modelo->eliminarUsuario($idUsuario);
    }
}
