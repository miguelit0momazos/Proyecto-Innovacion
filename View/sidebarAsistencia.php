<nav class="col-12 col-md-3 col-lg-2 sidebar p-3">
  <h5 class="filter-title mb-3 text-center text-primary">🎓 Filtros</h5>

  <div class="mb-3">
    <label for="grado" class="form-label fw-semibold">Grado:</label>
    <select class="form-select" id="grado">
      <option selected disabled>Seleccione grado</option>
      <option value="1">1°</option>
      <option value="2">2°</option>
      <option value="3">3°</option>
      <option value="4">4°</option>
      <option value="5">5°</option>
    </select>
  </div>

  <div class="mb-3">
    <label for="seccion" class="form-label fw-semibold">Sección:</label>
    <select class="form-select" id="seccion">
      <option selected disabled>Seleccione sección</option>
      <option value="A">A</option>
      <option value="B">B</option>
      <option value="C">C</option>
      <option value="D">D</option>
      <option value="E">E</option>
      <option value="F">F</option>
      <option value="G">G</option>
      <option value="H">H</option>
    </select>
  </div>

  <button id="btn-filtrar" class="btn btn-danger w-100 fw-semibold mb-3">Aplicar Filtro</button>

  <hr>

  <h6 class="text-center text-secondary fw-bold mb-2">📊 Asistencia</h6>
  <div class="text-center border-top pt-2 mt-2">
    <label for="turno" class="fw-bold me-2">Turno:</label>
    <select id="turno" class="form-select w-auto d-inline-block">
      <option value="mañana">Mañana (3° a 5°)</option>
      <option value="tarde">Tarde (1° a 2°)</option>
    </select>
  </div>

  <div class="resumen-asistencia">

    <!-- Bloques de la mañana: 3° a 5° -->
    <?php foreach ([3, 4, 5] as $grado): ?>
      <div class="grado mb-1 turno-manana" data-grado="<?= $grado ?>">
        <h6 class="fw-bold text-secondary"><?= $grado ?>°</h6>
        <?php foreach (['A','B','C','D','E','F','G','H'] as $seccion): ?>
          <p class="mb-0" data-seccion="<?= $seccion ?>">
            <?= $seccion ?>: <span class="valor">0-0</span>
          </p>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>

    <!-- Bloques de la tarde: 1° a 2° -->
    <?php foreach ([1, 2] as $grado): ?>
      <div class="grado mb-1 turno-tarde" data-grado="<?= $grado ?>">
        <h6 class="fw-bold text-secondary"><?= $grado ?>°</h6>
        <?php foreach (['A','B','C','D','E','F','G','H'] as $seccion): ?>
          <p class="mb-0" data-seccion="<?= $seccion ?>">
            <?= $seccion ?>: <span class="valor">0-0</span>
          </p>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>

  </div>
</nav>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const selectTurno = document.getElementById("turno");
  const bloquesGrado = document.querySelectorAll(".resumen-asistencia .grado");

  // MOSTRAR GRADOS SEGÚN TURNO
  function actualizarTurno() {
    const turno = selectTurno.value;

    bloquesGrado.forEach(bloque => {
      const gradoNumero = parseInt(bloque.dataset.grado);

      if (turno === "mañana") {
        bloque.style.display = (gradoNumero >= 3 && gradoNumero <= 5) ? "block" : "none";
      } else if (turno === "tarde") {
        bloque.style.display = (gradoNumero >= 1 && gradoNumero <= 2) ? "block" : "none";
      }
    });
  }

  // ACTUALIZAR RESUMEN
  function actualizarResumen() {
    fetch("../Controller/registroAsistenciasC.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "accion=resumen_diario"
    })
    .then(res => res.json())
    .then(data => {

      // Reiniciar valores
      document.querySelectorAll(".valor").forEach(span => {
        span.textContent = "0-0";
      });

      // data = [{grado: '3', seccion:'A', total_matriculados:30, presentes:25}]
      data.forEach(item => {

        const grado = parseInt(item.grado);
        const seccion = item.seccion.trim().toUpperCase();

        const bloque = document.querySelector(
          `.grado[data-grado="${grado}"] p[data-seccion="${seccion}"] .valor`
        );

        if (bloque) {
          bloque.textContent = `${item.total_matriculados}-${item.presentes}`;
        }
      });

    })
    .catch(err => console.error("Error actualizando resumen:", err));
  }

  // EJECUCIÓN INICIAL
  actualizarTurno();
  actualizarResumen();
  setInterval(actualizarResumen, 5000);

  selectTurno.addEventListener("change", actualizarTurno);
});
</script>
