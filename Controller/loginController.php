<?php
require_once "../db/conexion.php";
require_once "../Models/loginModel.php";
require_once "../Controller/AuditoriaC.php"; // <- Importamos tu controlador de auditoría

session_start();
$mensaje = "";

// Crear conexión
$database = new Conexion();
$conexion = $database->getConexion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dni = $_POST['dni'] ?? '';
    $contraseña = $_POST['contraseña'] ?? '';

    $modelo = new UsuarioModel($conexion);
    $usuario = $modelo->obtenerUsuarioPorDNI($dni); // obtener datos del usuario

    if ($usuario && password_verify($contraseña, $usuario['contraseña'])) {
        // Guardar datos en sesión
        $_SESSION['usuario'] = $usuario['nombre'];
        $_SESSION['idRol'] = $usuario['idRol']; // <- rol guardado para mostrar/ocultar elementos

        // 🔹 Registrar inicio de sesión exitoso en auditoría
        $auditoria = new AuditoriaC();
        $auditoria->registrarSesionExitosa($usuario['nombre']);

        // Redirigir al inicio
        header("Location: ../View/inicio.php");
        exit;
    } else {
        // Guardar mensaje de error en sesión para mostrarlo en la vista
        $_SESSION['error_login'] = "❌ Usuario o contraseña incorrectos";
        header("Location: ../View/login.php");
        exit;
    }
}
