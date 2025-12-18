<div id="interfaz-toma-asistencia-virtual" class="card shadow-lg border-0 p-4 mb-4 bg-light">

    <div class="d-flex align-items-center mb-4">
        <h4 class="card-title fw-bold text-dark me-3">
            <i class="bi bi-calendar-check me-2"></i> Registro de Asistencia Manual
        </h4>
        <span class="badge bg-primary fs-6">MODO VIRTUAL</span>
    </div>

    <p class="text-secondary small border-bottom pb-3">Seleccione el grupo para tomar la asistencia del día. La lista se precarga con **Presente**.</p>

    <form id="formRegistroLote" method="POST">
        <input type="hidden" name="modalidad_lote" value="virtual">
        <input type="hidden" name="fecha_lote" value="<?= date('Y-m-d') ?>">


        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <label for="filtroGradoVirtual" class="form-label fw-semibold text-muted">Grado:</label>
                <select class="form-select" id="filtroGradoVirtual" name="grado_lote">
                    <option selected disabled>Grado</option>
                    <option value="1">1°</option>
                    <option value="2">2°</option>
                    <option value="3">3°</option>
                    <option value="4">4°</option>
                    <option value="5">5°</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filtroSeccionVirtual" class="form-label fw-semibold text-muted">Sección:</label>
                <select class="form-select" id="filtroSeccionVirtual" name="seccion_lote">
                    <option selected disabled>Sección</option>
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
            <div class="col-md-3 d-flex align-items-end">
                <button type="button" id="btnBuscarAlumnosVirtual" class="btn btn-primary w-100 fw-bold">
                    <i class="bi bi-search me-1"></i> Cargar Lista de Alumnos
                </button>
            </div>
        </div>

        <hr class="my-3">

        <div id="tablaAsistenciaVirtualContainer">

            <div class="alert alert-info text-center py-2 shadow-sm d-none" id="mensajeInicialVirtual">
                Utilice los filtros superiores para cargar la lista de alumnos.
            </div>

            <div id="resultadoAsistenciaVirtual" >

                <h5 class="mb-3 text-dark">
                    <span id="grupoSeleccionadoHeader" class="badge bg-secondary me-2">Grupo de Prueba</span> - Registro Manual
                </h5>

                <div class="table-responsive">
                    <table class="table table-hover table-sm align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th style="width: 15%;">DNI</th>
                                <th>Apellidos y Nombres</th>
                                <th style="width: 25%;">Estado del Día</th>
                                <th style="width: 10%;">Hora</th>
                            </tr>
                        </thead>
                        <tbody id="listaAlumnosVirtualBody">
                            
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 text-end">
                    <button type="submit" id="btnGuardarAsistenciaLote" class="btn btn-success fw-bold btn-lg shadow">
                        <i class="bi bi-save me-2"></i> Guardar Asistencia de Lote
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">