<?php
// P3 — Detalle con evidencia de un cargo
require_once __DIR__ . '/app/models/Cargo.php';
require_once __DIR__ . '/app/models/Afirmacion.php';
require_once __DIR__ . '/app/views/layout.php';

$cargoModel     = new Cargo();
$afirmacionModel = new Afirmacion();

$cargoId = isset($_GET['cargo_id']) ? (int)$_GET['cargo_id'] : 0;
$cargo   = $cargoId ? $cargoModel->obtener($cargoId) : null;

if ($cargo) {
    $afirmaciones = $cargoModel->afirmaciones($cargoId);
    // Historial completo del primer atributo que tenga mas de una version
    $historial = [];
    foreach ($afirmaciones as $a) {
        $h = $afirmacionModel->listarHistorial($a['sujeto'], $a['atributo']);
        if (count($h) > 1) { $historial = $h; break; }
    }
}

layoutHead('Detalle con evidencia');
?>

<h1>P3 — Detalle con evidencia</h1>

<?php if (!$cargo): ?>
    <div class="alert alert-warning">
        Selecciona un cargo desde el <a href="directorio.php">Directorio</a>.
    </div>
<?php else: ?>

<!-- Datos del cargo -->
<div class="card">
    <h2>Cargo</h2>
    <table>
        <tr><th>Título original</th>
            <td><strong><?= htmlspecialchars($cargo['titulo_original']) ?></strong></td></tr>
        <tr><th>Idioma original</th>
            <td><?= strtoupper(htmlspecialchars($cargo['idioma_original'])) ?></td></tr>
        <tr><th>Traducción</th>
            <td><?= $cargo['traduccion'] ? htmlspecialchars($cargo['traduccion']) : '<em style="color:#aaa">—</em>' ?></td></tr>
        <tr><th>Familia funcional</th>
            <td><?= htmlspecialchars($cargo['familia_funcional']) ?></td></tr>
        <tr><th>Nivel</th>
            <td><?= htmlspecialchars($cargo['nivel']) ?></td></tr>
        <tr><th>Organización</th>
            <td><?= htmlspecialchars($cargo['organizacion']) ?></td></tr>
    </table>
</div>

<!-- Afirmaciones vigentes -->
<div class="card">
    <h2>Afirmaciones vigentes</h2>
    <?php if ($afirmaciones): ?>
    <table>
        <thead>
            <tr>
                <th>Atributo</th><th>Valor</th><th>Evidencia</th>
                <th>Vigencia</th><th>Fuente</th>
                <th>Fecha dato</th><th>Fecha consulta</th>
                <th>Ver historial</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($afirmaciones as $a): ?>
            <tr <?= $a['estado_evidencia']==='sugerido_preverix' ? 'style="background:#f5f5f5; font-style:italic"' : '' ?>>
                <td><?= htmlspecialchars($a['atributo']) ?></td>
                <td><?= htmlspecialchars($a['valor']) ?></td>
                <td><?= badgeEvidencia($a['estado_evidencia']) ?></td>
                <td><?= badgeVigencia($a['estado_vigencia']) ?></td>
                <td>
                    <a href="<?= htmlspecialchars($a['enlace_o_documento']) ?>"
                       target="_blank" rel="noopener">
                        <?= htmlspecialchars(substr($a['enlace_o_documento'], 0, 40)) ?>…
                    </a>
                </td>
                <td><?= $a['fecha_dato'] ?? '<em style="color:#aaa">—</em>' ?></td>
                <td><?= htmlspecialchars($a['fecha_consulta']) ?></td>
                <td>
                    <a href="evidencia.php?cargo_id=<?= $cargoId ?>&hist_sujeto=<?= urlencode($a['sujeto']) ?>&hist_attr=<?= urlencode($a['atributo']) ?>"
                       class="btn btn-warning btn-sm">Historial</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="color:#aaa">No hay afirmaciones vigentes para este cargo.</p>
    <?php endif; ?>
</div>

<!-- Historial de versiones (si se solicita) -->
<?php
$hSujeto = $_GET['hist_sujeto'] ?? null;
$hAttr   = $_GET['hist_attr']   ?? null;
if ($hSujeto && $hAttr):
    $historialSel = $afirmacionModel->listarHistorial($hSujeto, $hAttr);
?>
<div class="card">
    <h2>Historial de versiones: «<?= htmlspecialchars($hAttr) ?>»</h2>
    <table>
        <thead>
            <tr><th>Versión</th><th>Valor</th><th>Evidencia</th><th>Vigencia</th><th>Estado</th></tr>
        </thead>
        <tbody>
        <?php foreach ($historialSel as $h): ?>
            <tr class="<?= $h['es_historico'] ? 'historial-row' : '' ?>">
                <td><?= $h['version'] ?></td>
                <td><?= htmlspecialchars($h['valor']) ?></td>
                <td><?= badgeEvidencia($h['estado_evidencia']) ?></td>
                <td><?= badgeVigencia($h['estado_vigencia']) ?></td>
                <td><?= $h['es_historico'] ? '<em>Histórico</em>' : '<strong>Vigente</strong>' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php endif; ?>

<?php layoutFoot(); ?>
