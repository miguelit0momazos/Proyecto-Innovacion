<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Exportar Resultados de Asistencia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../styles/exportar.css" rel="stylesheet">

</head>

<body>
  <header class="d-flex justify-content-between align-items-center p-3" style="background: linear-gradient(90deg,#b4000f,#d32f2f); color:white;">
    <div class="d-flex align-items-center">
      <button onclick="location.href='inicio.php'" class="btn btn-light btn-sm me-3">⬅ Regresar</button>
      <span class="title fw-semibold">📤 Exportar Resultados de Asistencia</span>
    </div>
    <div class="dropdown">
      <button class="btn btn-light dropdown-toggle" type="button" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
        👤 Usuario
      </button>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
        <li><a class="dropdown-item" href="#">⚙ Ajustes</a></li>
        <li><a class="dropdown-item" href="#">🔒 Cerrar sesión</a></li>
      </ul>
    </div>
  </header>

  <div class="container-fluid">
    <div class="row">
      <nav class="col-md-2 sidebar">
        <h5>Opciones</h5>
        <a href="asistencia.php">📋 Lista de Asistencias</a>
        <a href="reportes.php">📊 Informes</a>
        <a href="exportar.php" class="active">📤 Exportar Resultados</a>
      </nav>

      <main class="col-md-10">
        <div class="export-card p-3 shadow-sm rounded-3 border mb-4">
          <h5 class="fw-semibold mb-3">🎯 Filtro de Asistencias Mensuales</h5>
          <div class="row g-3 align-items-end">
            <div class="col-md-3">
              <label for="grado" class="form-label">Grado</label>
              <select id="grado" class="form-select">
                <option selected disabled>Seleccionar grado</option>
                <option>1º</option>
                <option>2º</option>
                <option>3º</option>
                <option>4º</option>
                <option>5º</option>
              </select>
            </div>
            <div class="col-md-3">
              <label for="seccion" class="form-label">Sección</label>
              <select id="seccion" class="form-select">
                <option selected disabled>Seleccionar sección</option>
                <option>A</option>
                <option>B</option>
                <option>C</option>
                <option>D</option>
                <option>E</option>
                <option>F</option>
                <option>G</option>
                <option>H</option>
              </select>
            </div>
            <div class="col-md-3">
              <label for="mes" class="form-label">Mes</label>
              <input type="month" id="mes" class="form-control">
            </div>
            <div class="col-md-3 d-grid">
              <button id="btnAplicar" class="btn btn-danger fw-semibold mt-2">🔍 Aplicar</button>
            </div>
          </div>
        </div>

        <!-- Formulario oculto para exportar -->
        <form id="formExportar" method="POST" action="../Controller/exportarC.php" target="iframeDescarga">
          <input type="hidden" name="grado">
          <input type="hidden" name="seccion">
          <input type="hidden" name="mes">
          <input type="hidden" name="exportar">
        </form>

        <!-- Iframe oculto para manejar descargas sin abrir pestañas -->
        <iframe id="iframeDescarga" name="iframeDescarga" style="display:none;"></iframe>

        <div class="d-flex gap-2 mb-3">
          <button type="button" class="btn btn-primary btn-export-pdf">📄 Exportar PDF</button>
          <button type="button" class="btn btn-success btn-export-excel">📊 Exportar Excel</button>
        </div>


        <div class="export-card" id="tablaAsistencias">
          <h5 class="fw-semibold mb-3" id="tituloMes">👁 Vista Previa de Asistencias</h5>

          <div class="leyenda-asistencia">
            <span><span class="icono icono-p"></span> P = Presente</span>
            <span><span class="icono icono-t"></span> T = Tardanza</span>
            <span><span class="icono icono-i"></span> I = Inasistencia</span>
            <span><span class="icono icono-f"></span> F = Feriado</span>
          </div>

          <div class="table-responsive mt-3">
            <table id="tabladatos" class="table table-bordered align-middle text-center">
              <thead>
                <tr id="cabeceraDias"></tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    document.addEventListener("DOMContentLoaded", () => {

      // ==========================
      // FUNCIONES AUXILIARES
      // ==========================
      const mapEstado = e => {
        if (!e) return '';
        switch (e.toLowerCase()) {
          case 'temprano':
            return 'P';
          case 'tarde':
            return 'T';
          case 'falta':
            return 'I';
          case 'feriado':
            return 'F';
          default:
            return '';
        }
      };

      const diasLectivos = (anio, mes) => {
        const dias = [];
        const numDias = new Date(anio, mes, 0).getDate();
        for (let d = 1; d <= numDias; d++) {
          const fecha = new Date(anio, mes - 1, d);
          const diaSemana = fecha.getDay();
          if (diaSemana !== 0 && diaSemana !== 6) dias.push(d);
        }
        return dias;
      };

      // ==========================
      // BOTÓN APLICAR FILTRO
      // ==========================
      document.getElementById('btnAplicar').addEventListener('click', function() {
        let grado = document.getElementById('grado').value.replace('º', '');
        const seccion = document.getElementById('seccion').value;
        const mes = document.getElementById('mes').value;

        if (!grado || !seccion || !mes) {
          alert('Selecciona grado, sección y mes');
          return;
        }

        const formExportar = document.getElementById('formExportar');
        formExportar.querySelector('input[name="grado"]').value = grado;
        formExportar.querySelector('input[name="seccion"]').value = seccion;
        formExportar.querySelector('input[name="mes"]').value = mes;

        fetch('../Controller/exportarC.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `grado=${grado}&seccion=${seccion}&mes=${mes}`
          })
          .then(res => res.json())
          .then(data => {
            const tbody = document.querySelector('#tabladatos tbody');
            const thead = document.getElementById('cabeceraDias');
            tbody.innerHTML = '';
            thead.innerHTML = '';

            if (!Array.isArray(data) || data.length === 0 || data.error) {
              tbody.innerHTML = `<tr><td colspan="35" class="text-muted">No hay registros de asistencia para el mes seleccionado.</td></tr>`;
              document.getElementById('tituloMes').innerText = `👁 Vista Previa de Asistencias`;
              return;
            }

            const [anio, mesNum] = mes.split('-').map(Number);
            const dias = diasLectivos(anio, mesNum);

            thead.insertAdjacentHTML('beforeend', `<th>N°</th><th>DNI</th><th>A. Paterno</th><th>A. Materno</th><th>Nombres</th>`);
            dias.forEach(d => thead.insertAdjacentHTML('beforeend', `<th>${d}</th>`));

            const estudiantes = {};
            data.forEach(a => {
              if (!estudiantes[a.dni]) {
                estudiantes[a.dni] = {
                  dni: a.dni,
                  apellidopat: a.apellidopat,
                  apellidomat: a.apellidomat,
                  nombre: a.nombres,
                  estados: {}
                };
              }
              const fechaAsistencia = new Date(a.fecha + 'T00:00:00');
              const dia = fechaAsistencia.getDate();
              const diaSemana = fechaAsistencia.getDay();
              if (diaSemana !== 0 && diaSemana !== 6) estudiantes[a.dni].estados[dia] = mapEstado(a.estado_asistencia);
            });

            let numeroLista = 1;
            Object.values(estudiantes).forEach(est => {
              let fila = `<tr>
          <td>${numeroLista++}</td>
          <td>${est.dni}</td>
          <td>${est.apellidopat}</td>
          <td>${est.apellidomat}</td>
          <td>${est.nombre}</td>`;
              dias.forEach(d => {
                const estado = est.estados[d] || '';
                fila += `<td class="${estado ? 'estado-'+estado : ''}">${estado}</td>`;
              });
              fila += `</tr>`;
              tbody.insertAdjacentHTML('beforeend', fila);
            });

            document.getElementById('tituloMes').innerText = `👁 Vista Previa de Asistencias - ${anio}-${mesNum}`;
          })
          .catch(err => {
            console.error('Error al procesar la solicitud o datos:', err);
            document.querySelector('#tabladatos tbody').innerHTML = '<tr><td colspan="35" class="text-danger">Error al cargar los datos.</td></tr>';
          });
      });

      // ==========================
      // EXPORTAR PDF / EXCEL
      // ==========================
      const btnPdf = document.querySelector('.btn-export-pdf');
      const btnExcel = document.querySelector('.btn-export-excel');

      btnPdf.addEventListener('click', () => {
        const form = document.getElementById('formExportar');
        const grado = form.querySelector('input[name="grado"]').value;
        const seccion = form.querySelector('input[name="seccion"]').value;
        const mes = form.querySelector('input[name="mes"]').value;

        if (!grado || !seccion || !mes) {
          alert("Primero genera la vista previa usando el botón 'Aplicar'");
          return;
        }

        form.querySelector('input[name="exportar"]').value = "pdf";
        form.submit();

        form.removeAttribute('target');
  form.submit();
      });

      btnExcel.addEventListener('click', () => {
        const form = document.getElementById('formExportar');
        const grado = form.querySelector('input[name="grado"]').value;
        const seccion = form.querySelector('input[name="seccion"]').value;
        const mes = form.querySelector('input[name="mes"]').value;

        if (!grado || !seccion || !mes) {
          alert("Primero genera la vista previa usando el botón 'Aplicar'");
          return;
        }

        form.querySelector('input[name="exportar"]').value = "excel";
        form.submit();
      });

    });
  </script>



</body>

</html>