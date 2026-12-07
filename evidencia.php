<?php
require_once __DIR__ . '/app/models/Cargo.php';
require_once __DIR__ . '/app/models/Afirmacion.php';
require_once __DIR__ . '/app/views/layout.php';

$cargoModel      = new Cargo();
$afirmacionModel = new Afirmacion();

$cargoId = isset($_GET['cargo_id']) ? (int)$_GET['cargo_id'] : 0;
$cargo   = $cargoId ? $cargoModel->obtener($cargoId) : null;
$afirmaciones = [];
if ($cargo) {
    $afirmaciones = $cargoModel->afirmaciones($cargoId);
}

$hSujeto = $_GET['hist_sujeto'] ?? null;
$hAttr   = $_GET['hist_attr']   ?? null;
$historialSel = ($hSujeto && $hAttr) ? $afirmacionModel->listarHistorial($hSujeto, $hAttr) : [];

layoutHead('P3 · Detalle con evidencia', 'evidencia');
?>

<div class="breadcrumb">
    PREVERIX <span>›</span>
    <a href="directorio.php">Directorio</a> <span>›</span>
    <?= $cargo ? htmlspecialchars($cargo['titulo_original']) : 'Detalle' ?>
</div>

<div class="page-header">
    <div>
        <h1><span class="page-num">P3</span> Detalle con evidencia</h1>
        <p class="page-desc">Muestra las afirmaciones de un cargo atributo por atributo, con fuente, fechas e historial de versiones.</p>
    </div>
    <?php if ($cargo): ?>
    <a href="afirmacion.php" class="btn btn-primary">➕ Nueva afirmación</a>
    <?php endif; ?>
</div>

<?php if (!$cargo): ?>
    <div class="alert alert-info">
        Selecciona un cargo desde el <a href="directorio.php"><strong>Directorio</strong></a> para ver su evidencia.
    </div>

<?php else: ?>

<!-- Datos del cargo -->
<div class="card">
    <div class="card-header">
        <h2>📋 Cargo</h2>
        <span class="badge badge-<?= $cargo['idioma_original'] === 'en' ? 'declarado' : 'confirmado' ?>">
            <?= strtoupper($cargo['idioma_original']) ?>
        </span>
    </div>
    <div class="detail-grid">
        <div class="detail-label">Título original</div>
        <div class="detail-value"><strong><?= htmlspecialchars($cargo['titulo_original']) ?></strong></div>
        <div class="detail-label">Idioma original</div>
        <div class="detail-value"><?= strtoupper(htmlspecialchars($cargo['idioma_original'])) ?></div>
        <div class="detail-label">Traducción</div>
        <div class="detail-value"><?= $cargo['traduccion'] ? htmlspecialchars($cargo['traduccion']) : '<span style="color:var(--gray-400)">—</span>' ?></div>
        <div class="detail-label">Familia funcional</div>
        <div class="detail-value"><?= htmlspecialchars(str_replace('_',' ',$cargo['familia_funcional'])) ?></div>
        <div class="detail-label">Nivel</div>
        <div class="detail-value"><?= htmlspecialchars($cargo['nivel']) ?></div>
        <div class="detail-label">Organización</div>
        <div class="detail-value"><?= htmlspecialchars($cargo['organizacion']) ?></div>
    </div>
</div>

<!-- Afirmaciones vigentes -->
<div class="card">
    <div class="card-header">
        <h2>📌 Afirmaciones vigentes (<?= count($afirmaciones) ?>)</h2>
        <small style="color:var(--gray-400)">Solo se muestran versiones con es_historico = 0</small>
    </div>
    <?php if ($afirmaciones): ?>
    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Atributo</th>
                <th>Valor</th>
                <th>Evidencia</th>
                <th>Vigencia</th>
                <th>Fuente</th>
                <th>Fecha dato</th>
                <th>Fecha consulta</th>
                <th>Ver historial</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($afirmaciones as $a): ?>
            <tr style="<?= $a['estado_evidencia']==='sugerido_preverix' ? 'background:#f8fafc;font-style:italic;' : '' ?>">
                <td><strong><?= htmlspecialchars($a['atributo']) ?></strong></td>
                <td><?= htmlspecialchars(substr($a['valor'],0,60)) ?><?= strlen($a['valor'])>60 ? '…' : '' ?></td>
                <td><?= badgeEvidencia($a['estado_evidencia']) ?></td>
                <td><?= badgeVigencia($a['estado_vigencia']) ?></td>
                <td style="max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                    <a href="<?= htmlspecialchars($a['enlace_o_documento']) ?>" target="_blank" rel="noopener" title="<?= htmlspecialchars($a['enlace_o_documento']) ?>">
                        <?= htmlspecialchars(substr($a['enlace_o_documento'],0,35)) ?>…
                    </a>
                </td>
                <td><?= $a['fecha_dato'] ?? '<span style="color:var(--gray-400)">—</span>' ?></td>
                <td><?= htmlspecialchars($a['fecha_consulta']) ?></td>
                <td>
                    <a href="evidencia.php?cargo_id=<?= $cargoId ?>&hist_sujeto=<?= urlencode($a['sujeto']) ?>&hist_attr=<?= urlencode($a['atributo']) ?>"
                       class="btn btn-warning btn-xs">Historial</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php else: ?>
        <p style="color:var(--gray-400); padding:16px 0;">No hay afirmaciones vigentes para este cargo.</p>
    <?php endif; ?>
</div>

<!-- Historial de versiones -->
<?php if ($historialSel): ?>
<div class="card">
    <div class="card-header">
        <h2>🕐 Historial de versiones: «<?= htmlspecialchars($hAttr) ?>»</h2>
        <small style="color:var(--gray-400)">INV-6: una corrección no sobrescribe, crea una versión nueva</small>
    </div>
    <div class="table-wrapper">
    <table>
        <thead>
            <tr><th>Versión</th><th>Valor</th><th>Evidencia</th><th>Vigencia</th><th>Estado</th></tr>
        </thead>
        <tbody>
        <?php foreach ($historialSel as $h): ?>
            <tr class="<?= $h['es_historico'] ? 'history-row' : '' ?>">
                <td><strong>v<?= $h['version'] ?></strong></td>
                <td><?= htmlspecialchars($h['valor']) ?></td>
                <td><?= badgeEvidencia($h['estado_evidencia']) ?></td>
                <td><?= badgeVigencia($h['estado_vigencia']) ?></td>
                <td>
                    <?php if ($h['es_historico']): ?>
                        <span style="color:var(--gray-400); font-size:12px;">Histórico</span>
                    <?php else: ?>
                        <span style="color:var(--success); font-weight:600; font-size:12px;">✓ Vigente</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php endif; ?>

<?php endif; ?>

<?php layoutFoot(); ?>
