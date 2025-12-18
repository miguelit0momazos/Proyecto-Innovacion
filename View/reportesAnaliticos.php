<style>
    /* --- Estilos de soporte para los ejemplos --- */
    .icon-circle {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 20px;
    }

    /* Card small value */
    .kpi-value {
        font-size: 1.5rem;
        font-weight: 700;
    }

    .kpi-sub {
        color: #6c757d;
        font-size: .875rem;
    }

    /* Mini bars */
    .mini-bar {
        height: 10px;
        border-radius: 6px;
        background: linear-gradient(90deg, rgba(13, 110, 253, 0.9), rgba(102, 160, 255, 0.9));
    }

    /* Placeholder for svg charts */
    .chart-box {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Ranking table */
    .ranking-table td,
    .ranking-table th {
        vertical-align: middle;
    }

    /* Small helper */
    .small-muted {
        color: #6c757d;
        font-size: .85rem;
    }

    /* Responsive spacing for icons */
    .icon-circle i {
        font-size: 18px;
    }

    /* Accent background tokens */
    .bg-primary-subtle {
        background: rgba(13, 110, 253, 0.08);
    }

    .bg-warning-subtle {
        background: rgba(255, 193, 7, 0.08);
    }

    .bg-danger-subtle {
        background: rgba(220, 53, 69, 0.06);
    }

    .bg-info-subtle {
        background: rgba(13, 202, 240, 0.06);
    }

    .bg-success-subtle {
        background: rgba(25, 135, 84, 0.06);
    }

    .bg-dark-subtle {
        background: rgba(33, 37, 41, 0.04);
    }

    .card-explanation {
        font-size: .9rem;
        color: #495057;
        margin-bottom: 8px;
    }
</style>

<div class="container-fluid">

    <!-- TÍTULO GENERAL -->
    <div class="mb-4">
        
        <h3 class="fw-bold mb-1">Reporte Analítico General</h3>
        <p class="text-secondary">Resumen consolidado de desempeño, puntualidad e inasistencias. (Datos de ejemplo)</p>
    </div>

    <!-- SECCIÓN 1: INDICADORES -->
    <div class="row g-4">

        <!-- PROMEDIO DE INGRESO -->
        <div class="col-md-4">
            <div class="card border-0 shadow-lg p-4 rounded-4 h-100">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-circle bg-primary-subtle text-primary me-3">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Promedio de Hora de Ingreso</h6>
                        <div class="small-muted">Promedio general de ingreso (última semana)</div>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="kpi-value">07:35 <small class="text-muted">AM</small></div>
                        <div class="kpi-sub">Tardanza promedio (entre tardíos): <strong>8 min</strong></div>
                    </div>

                    <!-- mini sparkline (SVG) -->
                    <div style="width:140px; height:70px;">
                        <svg viewBox="0 0 140 70" width="140" height="70" preserveAspectRatio="none">
                            <polyline points="0,48 20,42 40,36 60,30 80,28 100,32 120,24 140,22"
                                fill="none" stroke="#0d6efd" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" opacity="0.9" />
                        </svg>
                    </div>
                </div>

                <div class="mt-3 card-explanation">Interpretación: la hora promedio muestra si la mayoría llega antes o después del inicio.</div>
            </div>
        </div>

        <!-- SALÓN CON MÁS TARDANZAS -->
        <div class="col-md-4">
            <div class="card border-0 shadow-lg p-4 rounded-4 h-100">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-circle bg-warning-subtle text-warning me-3">
                        <i class="bi bi-exclamation-circle"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Salón con Mayor Tardanzas</h6>
                        <div class="small-muted">Top 3 aulas esta semana</div>
                    </div>
                </div>

                <!-- listado con mini barras -->
                <div class="mb-2">
                    <div class="d-flex justify-content-between mb-2">
                        <div><strong>3°B</strong> <span class="small-muted ms-2">(12 tardanzas)</span></div>
                        <div style="width:40%">
                            <div class="mini-bar" style="width:90%"></div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <div><strong>2°A</strong> <span class="small-muted ms-2">(9 tardanzas)</span></div>
                        <div style="width:40%">
                            <div class="mini-bar" style="width:65%"></div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <div><strong>4°C</strong> <span class="small-muted ms-2">(7 tardanzas)</span></div>
                        <div style="width:40%">
                            <div class="mini-bar" style="width:50%"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-2 card-explanation">Sugerencia: contactar a profesores responsables de 3°B y 2°A.</div>
            </div>
        </div>

        <!-- SALÓN CON MÁS FALTAS -->
        <div class="col-md-4">
            <div class="card border-0 shadow-lg p-4 rounded-4 h-100">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-circle bg-danger-subtle text-danger me-3">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Salón con Mayor Faltas</h6>
                        <div class="small-muted">Top 3 aulas (semana)</div>
                    </div>
                </div>

                <div class="mb-2">
                    <div class="d-flex justify-content-between mb-2">
                        <div><strong>5°A</strong> <span class="small-muted ms-2">(5 faltas)</span></div>
                        <div style="width:40%">
                            <div class="mini-bar" style="background: linear-gradient(90deg,#dc3545,#ff6b6b); width:75%"></div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <div><strong>1°C</strong> <span class="small-muted ms-2">(3 faltas)</span></div>
                        <div style="width:40%">
                            <div class="mini-bar" style="background: linear-gradient(90deg,#dc3545,#ff6b6b); width:45%"></div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <div><strong>2°B</strong> <span class="small-muted ms-2">(2 faltas)</span></div>
                        <div style="width:40%">
                            <div class="mini-bar" style="background: linear-gradient(90deg,#dc3545,#ff6b6b); width:30%"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-2 card-explanation">Acción sugerida: revisar registros y justificar faltas cuando corresponda.</div>
            </div>
        </div>

    </div> <!-- /row -->

    <!-- SECCIÓN 2: GRÁFICOS -->
    <div class="row g-4 mt-1">

        <!-- TARDANZAS VS FALTAS (pie) -->
        <div class="col-md-6">
            <div class="card border-0 shadow-lg p-4 rounded-4 h-100">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-circle bg-info-subtle text-info me-3">
                        <i class="bi bi-pie-chart"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Tardanzas vs Faltas (General)</h6>
                        <div class="small-muted">Distribución porcentual (última semana)</div>
                    </div>
                </div>

                <div class="d-flex align-items-center">
                    <!-- Pie chart SVG (ejemplo: 70% presente/tardanza split) -->
                    <div style="width:160px; height:160px; flex:0 0 160px;">
                        <svg viewBox="0 0 32 32" width="160" height="160">
                            <!-- background circle -->
                            <circle r="16" cx="16" cy="16" fill="#f6f8fb"></circle>
                            <!-- slice: faltas 15% -->
                            <circle r="16" cx="16" cy="16" fill="transparent" stroke="#dc3545" stroke-width="32"
                                stroke-dasharray="15 85" stroke-dashoffset="25"></circle>
                            <!-- slice: tardanzas 25% -->
                            <circle r="16" cx="16" cy="16" fill="transparent" stroke="#ffc107" stroke-width="32"
                                stroke-dasharray="25 75" stroke-dashoffset="-15"></circle>
                        </svg>
                    </div>

                    <div class="ms-3">
                        <div class="mb-2"><strong>Presente:</strong> 75%</div>
                        <div class="mb-2"><strong>Tardanzas:</strong> 10% <span class="small-muted"> (Ej: 25 registros)</span></div>
                        <div><strong>Faltas:</strong> 15% <span class="small-muted"> (Ej: 12 registros)</span></div>
                    </div>
                </div>

                <div class="mt-3 card-explanation">Notas: las proporciones ayudan a ver si los problemas son tardanzas o ausencias.</div>
            </div>
        </div>

        <!-- COMPARACIÓN MENSUAL POR SALÓN (SIN JS) -->
        <!-- COMPARACIÓN MENSUAL POR SALÓN (CLARO Y ENTENDIBLE) -->
<div class="col-md-6">
    <div class="card border-0 shadow-lg p-4 rounded-4 h-100">

        <div class="d-flex align-items-center mb-3">
            <div class="icon-circle bg-success-subtle text-success me-3">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <h6 class="fw-bold mb-0">Comparación Mensual por Salón</h6>
        </div>

        <p class="text-muted small">
            Asistencia general del mes pasado vs este mes.
        </p>

        <!-- SALÓN 1 -->
        <div class="p-3 rounded-3 mb-3" style="background:#f8f9fa;">
            <div class="d-flex justify-content-between">
                <strong>1°A</strong>
                <span class="text-danger fw-bold">
                    <i class="bi bi-arrow-down"></i> -3%
                </span>
            </div>
            <div class="small text-muted">Octubre: 92% → Noviembre: 89%</div>
        </div>

        <!-- SALÓN 2 -->
        <div class="p-3 rounded-3 mb-3" style="background:#f8f9fa;">
            <div class="d-flex justify-content-between">
                <strong>1°B</strong>
                <span class="text-success fw-bold">
                    <i class="bi bi-arrow-up"></i> +5%
                </span>
            </div>
            <div class="small text-muted">Octubre: 88% → Noviembre: 93%</div>
        </div>

        <!-- SALÓN 3 -->
        <div class="p-3 rounded-3 mb-3" style="background:#f8f9fa;">
            <div class="d-flex justify-content-between">
                <strong>1°C</strong>
                <span class="text-danger fw-bold">
                    <i class="bi bi-arrow-down"></i> -4%
                </span>
            </div>
            <div class="small text-muted">Octubre: 91% → Noviembre: 87%</div>
        </div>

    </div>
</div>

    </div> <!-- /row -->

    <!-- SECCIÓN 3: RANKING -->
    <div class="row g-4 mt-1">
        <div class="col-md-12">
            <div class="card border-0 shadow-lg p-4 rounded-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-circle bg-dark-subtle text-dark me-3">
                        <i class="bi bi-trophy"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Ranking de Salones</h6>
                        <div class="small-muted">Clasificación según puntualidad (puntaje 0-100)</div>
                    </div>
                </div>

                <!-- Tabla de ranking (ejemplo) -->
                <div class="table-responsive">
                    <table class="table table-borderless ranking-table">
                        <thead>
                            <tr>
                                <th style="width:5%;">#</th>
                                <th>Salón</th>
                                <th class="text-end">Puntaje</th>
                                <th style="width:35%"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td><strong>3°C</strong>
                                    <div class="small-muted">Grado 3 sección C</div>
                                </td>
                                <td class="text-end"><strong>94</strong></td>
                                <td>
                                    <div class="mini-bar" style="width:90%"></div>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td><strong>1°A</strong>
                                    <div class="small-muted">Grado 1 sección A</div>
                                </td>
                                <td class="text-end"><strong>91</strong></td>
                                <td>
                                    <div class="mini-bar" style="width:86%"></div>
                                </td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td><strong>2°B</strong>
                                    <div class="small-muted">Grado 2 sección B</div>
                                </td>
                                <td class="text-end"><strong>85</strong></td>
                                <td>
                                    <div class="mini-bar" style="width:80%"></div>
                                </td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td><strong>4°D</strong>
                                    <div class="small-muted">Grado 4 sección D</div>
                                </td>
                                <td class="text-end"><strong>74</strong></td>
                                <td>
                                    <div class="mini-bar" style="width:70%"></div>
                                </td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td><strong>5°A</strong>
                                    <div class="small-muted">Grado 5 sección A</div>
                                </td>
                                <td class="text-end"><strong>62</strong></td>
                                <td>
                                    <div class="mini-bar" style="width:60%"></div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 card-explanation">Consejo: reconocer a los salones mejor posicionados y acompañar a los que están bajos.</div>
            </div>
        </div>
    </div>

</div>