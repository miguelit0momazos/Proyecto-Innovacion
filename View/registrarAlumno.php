<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Alumnos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* ENCABEZADO ROJO DEGRADÉ */
        .header-degrade {
            background: linear-gradient(90deg, #8b0000, #cc0000);
            color: white;
            padding: 18px;
            display: flex;
            /* Añadido para alinear el botón y el título */
            align-items: center;
            /* Centrar verticalmente */
            justify-content: center;
            /* Centrar horizontalmente */
            position: relative;
            /* Para posicionar el botón */
        }

        /* Estilo para el botón de volver dentro del encabezado */
        .header-degrade .btn-volver {
            position: absolute;
            left: 15px;
        }

        .tab-content {
            margin-top: 25px;
        }

        .card {
            border-radius: 12px;
        }

        .table input {
            width: 100%;
            padding: 6px;
        }

        .btn-add {
            background: #198754;
            color: white;
        }

        .btn-remove {
            background: #dc3545;
            color: white;
        }
    </style>
</head>

<body class="bg-light">

    <header class="header-degrade">
        <a href="inicio.php" class="btn btn-light btn-sm btn-volver">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
            </svg>
            Volver
        </a>
        <h2 class="mb-0">Movimientos de Alumnado</h2>
    </header>

    <div class="container mt-4">

        <div id="mensaje-alerta"></div>

        <form id="formReg" method="POST">

            <ul class="nav nav-tabs" id="tabAlumnos">
                <li class="nav-item">
                    <button type="button" class="nav-link active" data-bs-toggle="tab" data-bs-target="#registrar">Registrar alumnos</button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#inactivos">Alumnos inactivos</button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#eliminar">Eliminar alumno</button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#mover">Mover alumno</button>
                </li>
            </ul>


            <div class="tab-content">

                <div class="tab-pane fade show active" id="registrar">
                    <div class="card p-4">

                        <h4 class="mb-3">Registrar alumnos</h4>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label">Grado:</label>
                                <select name="grado" class="form-select">
                                    <option>1</option>
                                    <option>2</option>
                                    <option>3</option>
                                    <option>4</option>
                                    <option>5</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Sección:</label>
                                <select name="seccion" class="form-select">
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

                            <div class="col-md-4">
                                <label class="form-label">Año académico:</label>
                                <input type="number" name="periodo" class="form-control" value="2025">
                            </div>
                        </div>

                        <table class="table table-bordered align-middle" id="tablaAlumnos">
                            <thead class="table-secondary">
                                <tr>
                                    <th>DNI</th>
                                    <th>Nombres</th>
                                    <th>Apellidos</th>
                                    <th>F. Nac.</th>
                                    <th>Sexo</th>
                                    <th>Tel. Apoderado</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody id="bodyAlumnos">
                                <tr>
                                    <td><input name="dni[]" type="text" class="form-control dni"></td>
                                    <td><input name="nombres[]" type="text" class="form-control"></td>
                                    <td><input name="apellidos[]" type="text" class="form-control"></td>
                                    <td><input name="fnac[]" type="date" class="form-control"></td>
                                    <td>
                                        <select name="sexo[]" class="form-select">
                                            <option>M</option>
                                            <option>F</option>
                                        </select>
                                    </td>
                                    <td><input name="celular[]" type="text" class="form-control"></td>
                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm" onclick="removerFila(this)">X</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <button type="button" class="btn btn-success mb-3" onclick="agregarFila()">+ Añadir alumno</button>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary px-4">Guardar alumnos</button>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="inactivos">
                    <div class="card p-4">
                        <h4 class="mb-3">Alumnos inactivos</h4>
                        <input type="text" class="form-control mb-3" placeholder="Buscar por DNI o nombre...">

                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>DNI</th>
                                    <th>Nombre</th>
                                    <th>Grado/Sección</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody id="listaInactivos">
                                <tr>
                                    <td>---</td>
                                    <td>---</td>
                                    <td>---</td>
                                    <td><button type="button" class="btn btn-success btn-sm">Reactivar</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="eliminar" role="tabpanel" aria-labelledby="eliminar-tab">
                    <div class="card p-4">
                        <h4 class="mb-3">Gestión de Eliminación de Alumnos</h4>

                        <ul class="nav nav-pills mb-4" id="eliminarPills" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pill-individual-tab" data-bs-toggle="pill" data-bs-target="#pill-individual" type="button" role="tab" aria-controls="pill-individual" aria-selected="true">
                                    <i class="bi bi-person-x me-2"></i>Eliminación Individual
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pill-masiva-tab" data-bs-toggle="pill" data-bs-target="#pill-masiva" type="button" role="tab" aria-controls="pill-masiva" aria-selected="false">
                                    <i class="bi bi-person-x-fill me-2"></i>Egreso Masivo (Fin de Año) 🎓
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="eliminarPillsContent">

                            <div class="tab-pane fade show active" id="pill-individual" role="tabpanel" aria-labelledby="pill-individual-tab">
                                <p class="text-muted">Busque y elimine un alumno de forma permanente del sistema.</p>
                                <input type="text" class="form-control mb-3" placeholder="Buscar alumno por DNI o Nombre...">

                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>DNI</th>
                                                <th>Nombre</th>
                                                <th>Grado/Sección</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>---</td>
                                                <td>---</td>
                                                <td>---</td>
                                                <td><button type="button" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Eliminar</button></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="pill-masiva" role="tabpanel" aria-labelledby="pill-masiva-tab">
                                <p class="text-muted">Vacía un grado (ej. 5to) al finalizar el año. **Todos los alumnos se seleccionarán por defecto**; solo desmarque a aquellos que repiten el año.</p>

                                <div class="row mb-4 align-items-end">
                                    <div class="col-md-4">
                                        <label for="selectGradoEgresar" class="form-label">Grado/Sección a Egresar</label>
                                        <select class="form-select" id="selectGradoEgresar">
                                            <option value="">-- Seleccione Grado --</option>
                                            <option value="5A">5to "A"</option>
                                            <option value="5B">5to "B"</option>
                                            <option value="5B">5to "C"</option>
                                            <option value="5B">5to "D"</option>
                                            <option value="5B">5to "E"</option>
                                            <option value="5B">5to "F"</option>
                                            <option value="5B">5to "G"</option>
                                            <option value="5B">5to "H"</option>
                                           
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <button id="btnCargarAlumnosEgresar" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i> Cargar Lista</button>
                                    </div>
                                    <div class="col-md-5 text-end">
                                        <button id="btnSeleccionarTodos" class="btn btn-sm btn-outline-secondary me-2"><i class="bi bi-check-all me-1"></i> Seleccionar Todos</button>
                                        <button id="btnDesmarcarTodos" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x-circle me-1"></i> Desmarcar Repetidores</button>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th style="width: 5%;"><i class="bi bi-check-lg"></i></th>
                                                <th style="width: 25%;">DNI</th>
                                                <th style="width: 50%;">Nombre Completo</th>
                                                <th style="width: 20%;">Grado Actual</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbodyAlumnosEgresar">
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">Seleccione un grado y haga click en "Cargar Lista".</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <hr>

                                <div class="d-grid gap-2">
                                    <button id="btnConfirmarEgreso" class="btn btn-danger btn-lg" disabled>
                                        <i class="bi bi-trash me-2"></i> Confirmar Egreso/Eliminación de (<span id="countEgresar">0</span>) Alumnos
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="mover">
                    <div class="card p-4">
                        <h4 class="mb-3">Mover alumno de sección</h4>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">DNI del alumno a mover:</label>
                                <input type="text" class="form-control" placeholder="Ingrese DNI">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Alumno (se llenará automáticamente):</label>
                                <input type="text" class="form-control" disabled value="[Nombre del alumno]">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Mover al Grado:</label>
                                <select name="grado-nuevo" class="form-select">
                                    <option>1</option>
                                    <option>2</option>
                                    <option>3</option>
                                    <option>4</option>
                                    <option>5</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Mover a la Sección:</label>
                                <select name="seccion-nueva" class="form-select">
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
                        </div>

                        <div class="text-end">
                            <button type="button" class="btn btn-warning px-4">Mover alumno</button>
                        </div>

                    </div>
                </div>
            </div>

        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function mensaje(texto, tipo) { // Corregido: tipo debe ser el segundo argumento.
            const cont = document.getElementById("mensaje-alerta");

            const clase = tipo === "success" ?
                "alert alert-success" :
                "alert alert-danger";

            cont.innerHTML = `
                <div class="${clase} alert-dismissible fade show" role="alert">
                    ${texto}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;

            // 🎯 Se borra automáticamente a los 3 segundos
            setTimeout(() => {
                const alertElement = cont.querySelector('.alert');
                if (alertElement) {
                    new bootstrap.Alert(alertElement).close(); // Usar la función de Bootstrap para el cierre
                }
            }, 3000);
        }


        // Añadir fila
        function agregarFila() {
            const tr = `
            <tr>
                <td><input name="dni[]" type="text" class="form-control dni"></td>
                <td><input name="nombres[]" type="text" class="form-control"></td>
                <td><input name="apellidos[]" type="text" class="form-control"></td>
                <td><input name="fnac[]" type="date" class="form-control"></td>
                <td>
                    <select name="sexo[]" class="form-select">
                        <option>M</option><option>F</option>
                    </select>
                </td>
                <td><input name="celular[]" type="text" class="form-control"></td>
                <td><button type="button" class="btn btn-danger btn-sm" onclick="removerFila(this)">X</button></td>
            </tr>`;
            document.getElementById("bodyAlumnos").insertAdjacentHTML("beforeend", tr);
        }

        // Eliminar fila
        function removerFila(btn) {
            btn.closest("tr").remove();
        }

        // Validación solo al enviar
        document.getElementById("formReg").addEventListener("submit", function(event) {
            event.preventDefault(); // Evita el envío real del formulario para la demostración

            const dnis = document.querySelectorAll("#registrar .dni"); // Solo validar DNIs del tab activo

            for (let dni of dnis) {
                if (dni.value.trim().length !== 8) {
                    mensaje("Cada DNI debe tener exactamente 8 dígitos", "danger");
                    return;
                }
            }

            // Si la validación pasa:
            mensaje("✔ Alumnos registrados correctamente", "success");

            // MUY IMPORTANTE: para enviar el formulario real, descomentar la línea de abajo y comentar event.preventDefault()
            // this.submit();
        });
    </script>
</body>

</html>