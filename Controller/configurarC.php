<?php
require_once "../Models/registroUserModel.php";
require_once "../db/conexion.php";

class CrearUsuarioC {
    private $modelo;

    public function __construct() {
        $db = (new Conexion())->getConexion();
        $this->modelo = new UsuarioModel($db);
    }

    public function crearUsuario() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Tomamos los mismos nombres que en el formulario
            $dni = $_POST['dni'] ?? '';
            $nombre = $_POST['nombre'] ?? '';
            $contraseña = $_POST['contraseña'] ?? '';
            $idRol = $_POST['idRol'] ?? '';

            // Validar que los campos estén completos
            if (empty($dni) || empty($nombre) || empty($contraseña) || empty($idRol)) {
                return "<div class='alert alert-warning text-center mt-3'>⚠️ Completa todos los campos.</div>";
            }

            // Intentar registrar el usuario
            $resultado = $this->modelo->registrarUsuario($dni, $nombre, $contraseña, $idRol);

            if ($resultado === "duplicado") {
                return "<div class='alert alert-warning text-center mt-3'>⚠️ El usuario con ese DNI ya existe.</div>";
            } elseif ($resultado === "exito") {
                // ✅ Mostrar mensaje temporal y no redirigir
                return "<div class='alert alert-success text-center mt-3 mensaje-temporal'>✅ Usuario registrado correctamente.</div>";
            } else {
                return "<div class='alert alert-danger text-center mt-3'>❌ Error al registrar el usuario.</div>";
            }
        }
        return null;
    }

    
}
?>
