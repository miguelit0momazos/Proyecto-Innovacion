<?php
require_once "../db/conexion.php";
require_once "../Models/registroUserModel.php";

class RegistroController {
    private $modelo;

    public function __construct($db) {
        $this->modelo = new UsuarioModel($db);
    }

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dni = $_POST['dni'];
            $nombre = $_POST['nombre'];
            $clave = $_POST['contraseña'];
            $idRol = $_POST['idRol'];

            if ($this->modelo->registrarUsuario($dni, $nombre, $clave, $idRol)) {
                echo "<script>alert('✅ Usuario registrado correctamente'); window.location='../View/login.php';</script>";
            } else {
                echo "<script>alert('❌ Error al registrar el usuario'); window.location='../View/login.php';</script>";
            }
        }
    }
}

// 🔹 Crear la conexión y ejecutar el controlador
$database = new Conexion();
$db = $database->getConexion();

$controller = new RegistroController($db);
$controller->registrar();
?>
