<?php
require_once __DIR__ . '/app/auditor/Auditor.php';
require_once __DIR__ . '/app/models/Cargo.php';
require_once __DIR__ . '/app/views/layout.php';

$auditoria = (new Auditor())->auditar();
$cargoModel = new Cargo();
$cargosPorCelda = [];
foreach ($cargoModel->listar() as $cargo) {
    $cargosPorCelda[$cargo['familia_funcional']][$cargo['nivel']][] = $cargo['titulo_original'];
}
$familias = ['compras_bienes', 'contratos', 'usuario_tecnico'];
$niveles = ['gerencia', 'jefatura', 'profesional'];
$familiaSeleccionada = $_GET['familia'] ?? '';
$nivelSeleccionado = $_GET['nivel'] ?? '';
$detalle = [];

if (in_array($familiaSeleccionada, $familias, true)
    && in_array($nivelSeleccionado, $niveles, true)) {
    $detalle = $cargoModel->listar([
        'familia' => $familiaSeleccionada,
        'nivel' => $nivelSeleccionado,
    ]);
    foreach ($detalle as &$cargo) {
        $cargo['afirmaciones'] = $cargoModel->afirmaciones((int)$cargo['id']);
    }
    unset($cargo);
}

$celdas = [];
foreach ($auditoria['celdas'] as $celda) {
    $celdas[$celda['familia']][$celda['nivel']] = $celda;
}

layoutHead('P5 · Mapa familia × nivel', 'mapa');
?>

<div class="breadcrumb">PREVERIX <span>›</span> Mapa familia × nivel</div>

<div class="page-header">
    <div>
        <h1><span class="page-num">P5</span> Mapa familia × nivel</h1>
        <p class="page-desc">Cada celda muestra sus cargos registrados. Haz clic para revisar sus afirmaciones y fuentes.</p>
    </div>
</div>

<?php if ($auditoria['sin_vacios']): ?>
<div class="alert alert-warning"><?= htmlspecialchars($auditoria['mensaje_cierre']) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><h2>Mapa 3 × 3</h2></div>
    <div class="matrix-scroll">
        <table class="matrix-table">
            <thead>
                <tr>
                    <th>Familia / Nivel</th>
                    <?php foreach ($niveles as $nivel): ?>
                        <th><?= htmlspecialchars(ucfirst($nivel)) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($familias as $familia): ?>
                    <tr>
                        <th><?= htmlspecialchars(str_replace('_', ' ', ucfirst($familia))) ?></th>
                        <?php foreach ($niveles as $nivel): ?>
                            <?php $celda = $celdas[$familia][$nivel]; ?>
                            <td>
                                <a class="matrix-cell matrix-<?= htmlspecialchars($celda['estado']) ?>"
                                   href="?familia=<?= urlencode($familia) ?>&nivel=<?= urlencode($nivel) ?>">
                                    <strong><?= htmlspecialchars($celda['motivo']) ?></strong>
                                    <span><?= $celda['cargos'] ?> cargos · <?= $celda['afirmaciones'] ?> afirmaciones</span>
                                    <?php if (!empty($cargosPorCelda[$familia][$nivel])): ?>
                                        <ul class="matrix-role-list">
                                            <?php foreach ($cargosPorCelda[$familia][$nivel] as $titulo): ?>
                                                <li><?= htmlspecialchars($titulo) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                    <?php if ($celda['simulado']): ?>
                                        <span class="tag-simulado">Simulado</span>
                                    <?php endif; ?>
                                </a>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2>Vacíos detectados</h2></div>
    <?php if ($auditoria['vacios']): ?>
        <ul class="gap-list">
            <?php foreach ($auditoria['vacios'] as $vacio): ?>
                <li>
                    <strong><?= htmlspecialchars($vacio['celda']) ?>:</strong>
                    <?= htmlspecialchars($vacio['motivo']) ?>.
                    <?= htmlspecialchars($vacio['tarea_correctiva']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p><?= htmlspecialchars($auditoria['mensaje_cierre']) ?></p>
    <?php endif; ?>
</div>

<?php if ($detalle): ?>
<div class="card">
    <div class="card-header">
        <h2>Detalle: <?= htmlspecialchars(str_replace('_', ' ', $familiaSeleccionada)) ?> / <?= htmlspecialchars($nivelSeleccionado) ?></h2>
    </div>
    <?php foreach ($detalle as $cargo): ?>
        <div class="detail-block">
            <div>
                <strong><?= htmlspecialchars($cargo['titulo_original']) ?></strong>
                <?php if ($cargo['titular_simulado']): ?><span class="tag-simulado">Simulado</span><?php endif; ?>
                <small><?= htmlspecialchars($cargo['titular'] ?? 'Sin titular') ?></small>
            </div>
            <a class="btn btn-secondary btn-sm" href="evidencia.php?cargo_id=<?= $cargo['id'] ?>">Ver P3</a>
            <?php if ($cargo['afirmaciones']): ?>
                <ul>
                    <?php foreach ($cargo['afirmaciones'] as $afirmacion): ?>
                        <li>
                            <code>AF-<?= $afirmacion['id'] ?></code>
                            <?= htmlspecialchars($afirmacion['atributo']) ?>:
                            <?= htmlspecialchars($afirmacion['valor']) ?>
                            <?= badgeEvidencia($afirmacion['estado_evidencia']) ?>
                            <?php if ($afirmacion['fuente_simulada']): ?><span class="tag-simulado">Simulado</span><?php endif; ?>
                            · <a href="<?= htmlspecialchars($afirmacion['enlace_o_documento'], ENT_QUOTES, 'UTF-8') ?>"
                                 target="_blank" rel="noopener noreferrer">Ver fuente</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="muted">Sin afirmaciones vigentes.</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php layoutFoot(); ?>
