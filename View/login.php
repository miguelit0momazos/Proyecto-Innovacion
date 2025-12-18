<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Login - Sistema de Asistencia</title>
  <link rel="stylesheet" href="../styles/login.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

  <!-- CONTENEDOR LOGIN -->
  <div class="login-container">

    <img src="../img/logo.jpg" alt="Logo de la Institución Educativa" class="logo">

    <!-- Nombre de la institución -->
    <h1 class="school-name">I.E. MERCEDES CABELLO DE CARBONERA</h1>

    <!-- Logo institucional -->

    <h2>Sistema de Asistencia</h2>

    <form action="../Controller/loginController.php" method="POST">
      <input type="text" name="dni" placeholder="Usuario (DNI)" required>
      <input type="password" name="contraseña" placeholder="Contraseña" required>
      <button type="submit">Iniciar sesión</button>
    </form>

  </div>


  <!-- MODAL DE REGISTRO -->
  <div id="modalRegistro" class="modal">
    <div class="modal-content">
      <span class="close" id="closeModal">&times;</span>
      <h3>Registrar nuevo usuario</h3>

      <form action="../Controller/registroUsercontroller.php" method="POST">
        <label>DNI:</label>
        <input type="text" name="dni" required>

        <label>Nombre completo:</label>
        <input type="text" name="nombre" required>

        <label>Contraseña:</label>
        <input type="password" name="contraseña" required>

        <label>Rol:</label>
        <select name="idRol" required>
          <option value="">Seleccione...</option>
          <option value="1">Admin</option>
          <option value="2">Docente</option>
          <option value="3">Auxiliar</option>
        </select>

        <button type="submit" class="register-btn">Guardar</button>
      </form>
    </div>
  </div>

  <!-- Script del modal -->
  <script>
    const modal = document.getElementById("modalRegistro");
    const btnOpen = document.getElementById("openModal");
    const btnClose = document.getElementById("closeModal");

    btnOpen.onclick = () => modal.style.display = "block";
    btnClose.onclick = () => modal.style.display = "none";
    window.onclick = (event) => {
      if (event.target == modal) modal.style.display = "none";
    };
  </script>
</body>

</html>