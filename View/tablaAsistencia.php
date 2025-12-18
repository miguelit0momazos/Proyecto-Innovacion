<div class="table-container" id="tabla-asistencias">
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>DNI</th>
                    <th>Grado</th>
                    <th>Sección</th>
                    <th>Periodo</th>
                    <th>Hora</th>
                    <th>Fecha</th>
                    <th>Modalidad</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody id="tablaAsistenciasBody">
                <?php if (!empty($listaAsistencias['data']) && is_array($listaAsistencias['data'])): ?>
                    <?php foreach ($listaAsistencias['data'] as $a): ?>
                        <tr>
                            <td><?= htmlspecialchars($a['dniestudiante'] ?? '') ?></td>
                            <td><?= htmlspecialchars($a['grado'] ?? '') ?></td>
                            <td><?= htmlspecialchars($a['seccion'] ?? '') ?></td>
                            <td><?= htmlspecialchars($a['periodo'] ?? '') ?></td>
                            <td><?= htmlspecialchars($a['hora'] ?? '') ?></td>
                            <td><?= htmlspecialchars($a['fecha'] ?? '') ?></td>
                            <td><?= htmlspecialchars($a['modalidad'] ?? 'Presencial') ?></td>
                            <td class="<?php
                                            // Lógica de clase para el estado
                                            echo ($a['estado_asistencia'] ?? '') == 'Tarde'
                                                ? 'estado-tardanza'
                                                : (($a['estado_asistencia'] ?? '') == 'Presente' || ($a['estado_asistencia'] ?? '') == 'Temprano'
                                                    ? 'estado-presente'
                                                    : '');
                                        ?>">
                                <?= htmlspecialchars($a['estado_asistencia'] ?? '') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">No hay registros de asistencia aún</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>