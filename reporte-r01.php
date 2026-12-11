<?php
session_start();

require_once __DIR__ . '/app/auditor/Auditor.php';
require_once __DIR__ . '/app/models/Expediente.php';
require_once __DIR__ . '/app/models/Informe.php';
require_once __DIR__ . '/app/views/layout.php';

$expediente = (new Expediente())->obtener();
$auditoria = (new Auditor())->auditar();
$planData = $_SESSION['plan_r01_aceptado'] ?? null;
$informes = $expediente ? (new Informe())->listar((int)$expediente['id']) : [];

$celdas = [];
foreach ($auditoria['celdas'] as $celda) {
    $celdas[$celda['familia']][$celda['nivel']] = $celda;
}

layoutHead('P7 · Reporte R01', 'reporte');
?>

<div class="report-actions">
    <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir / Guardar como PDF</button>
</div>

<div class="report-page">
    <div class="report-heading">
        <h1>Reporte R01 · PREVERIX</h1>
        <p>Ficha, mapa, vacíos, plan aceptado y advertencia.</p>
    </div>

    <?php if ($expediente): ?>
    <section>
        <h2>Ficha del caso</h2>
        <dl class="report-ficha">
            <dt>Cliente</dt><dd><?= htmlspecialchars($expediente['nombre_comercial']) ?></dd>
            <dt>Oferta</dt><dd><?= htmlspecialchars($expediente['oferta_proveedor']) ?></dd>
            <dt>Ruta</dt><dd><?= htmlspecialchars($expediente['ruta_activa']) ?></dd>
            <dt>Objetivo</dt><dd><?= htmlspecialchars($expediente['hito_exito']) ?></dd>
        </dl>
    </section>
    <?php endif; ?>

    <section>
        <h2>Mapa familia × nivel</h2>
        <table class="report-matrix">
            <thead><tr><th>Familia</th><th>Gerencia</th><th>Jefatura</th><th>Profesional</th></tr></thead>
            <tbody>
                <?php foreach (['compras_bienes', 'contratos', 'usuario_tecnico'] as $familia): ?>
                    <tr>
                        <th><?= htmlspecialchars(str_replace('_', ' ', $familia)) ?></th>
                        <?php foreach (['gerencia', 'jefatura', 'profesional'] as $nivel): ?>
                            <?php $celda = $celdas[$familia][$nivel]; ?>
                            <td class="matrix-<?= htmlspecialchars($celda['estado']) ?>">
                                <?= htmlspecialchars($celda['motivo']) ?><br>
                                <?= $celda['cargos'] ?> cargos / <?= $celda['afirmaciones'] ?> afirmaciones
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Vacíos</h2>
        <?php if ($auditoria['vacios']): ?>
            <ul>
                <?php foreach ($auditoria['vacios'] as $vacio): ?>
                    <li><strong><?= htmlspecialchars($vacio['celda']) ?>:</strong> <?= htmlspecialchars($vacio['motivo']) ?> — <?= htmlspecialchars($vacio['tarea_correctiva']) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p><?= htmlspecialchars($auditoria['mensaje_cierre']) ?></p>
        <?php endif; ?>
    </section>

    <section>
        <h2>Plan aceptado</h2>
        <?php if ($planData): ?>
            <table>
                <thead><tr><th>Paso</th><th>Acción</th><th>Cargo / canal</th><th>Pertinencia</th><th>Confianza</th><th>Citas</th></tr></thead>
                <tbody>
                    <?php foreach ($planData['plan_r01'] as $paso): ?>
                        <tr>
                            <td><?= $paso['paso'] ?></td>
                            <td><?= htmlspecialchars($paso['accion']) ?></td>
                            <td><?= htmlspecialchars($paso['cargo_o_canal']) ?></td>
                            <td><?= htmlspecialchars($paso['pertinencia']) ?></td>
                            <td><?= htmlspecialchars($paso['confianza']) ?></td>
                            <td><?= htmlspecialchars(implode(', ', $paso['afirmaciones_citadas'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p class="report-warning"><?= htmlspecialchars($planData['advertencia']) ?></p>
        <?php else: ?>
            <div class="alert alert-warning">No hay plan aceptado en esta sesión.</div>
        <?php endif; ?>
    </section>

    <section>
        <h2>Informes automáticos n8n</h2>
        <?php if ($informes): ?>
            <?php foreach ($informes as $informe): ?>
                <article class="report-informe">
                    <small><?= htmlspecialchars($informe['creado_en']) ?></small>
                    <p><?= nl2br(htmlspecialchars($informe['texto'])) ?></p>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No hay informes automatizados guardados.</p>
        <?php endif; ?>
    </section>
</div>

<?php layoutFoot(); ?>
