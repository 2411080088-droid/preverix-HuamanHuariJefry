<?php
require_once __DIR__ . '/app/ai/Extractor.php';
require_once __DIR__ . '/app/views/layout.php';

$db      = Database::getConnection();
$mensaje = '';
$tipo    = '';
$resultado = null;

// Cargar fuentes
$fuentes = $db->query('SELECT id, enlace_o_documento, tipo_fuente, fecha_consulta FROM fuentes ORDER BY id')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fuenteId = (int)($_POST['fuente_id'] ?? 0);
    $texto    = trim($_POST['texto_fuente'] ?? '');

    if (!$fuenteId || !$texto) {
        $mensaje = 'Debes seleccionar una fuente y pegar el texto.';
        $tipo    = 'danger';
    } else {
        $extractor = new Extractor();
        $resultado = $extractor->procesar($fuenteId, $texto);
        if ($resultado['ok']) {
            $aceptadas   = count($resultado['aceptadas']);
            $descartadas = count($resultado['descartadas']);
            $mensaje = "✅ Procesado: {$aceptadas} afirmaciones aceptadas, {$descartadas} descartadas.";
            $tipo    = $aceptadas > 0 ? 'success' : 'warning';
        } else {
            $mensaje = '❌ Error: ' . $resultado['mensaje'];
            $tipo    = 'danger';
        }
    }
}

layoutHead('Extractor con IA', 'extractor');
?>

<div class="breadcrumb">PREVERIX <span>›</span> Extractor con IA</div>

<div class="page-header">
    <div>
        <h1><span class="page-num">IA</span> Extractor con IA</h1>
        <p class="page-desc">
            Pega un texto fuente y Gemini extraerá afirmaciones atómicas. El verificador decide cuáles entran a la base.
        </p>
    </div>
</div>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipo ?>"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<!-- Formulario -->
<div class="card">
    <div class="card-header"><h2>📄 Registrar fuente y pegar texto</h2></div>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Fuente *</label>
                <select name="fuente_id" required>
                    <option value="">— Seleccionar fuente —</option>
                    <?php foreach ($fuentes as $f): ?>
                        <option value="<?= $f['id'] ?>"
                            <?= (isset($_POST['fuente_id']) && $_POST['fuente_id'] == $f['id']) ? 'selected' : '' ?>>
                            [<?= $f['id'] ?>] <?= htmlspecialchars(substr($f['enlace_o_documento'],0,50)) ?>
                            · <?= htmlspecialchars($f['tipo_fuente']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="grid-column:span 2">
                <label>Texto fuente *</label>
                <textarea name="texto_fuente" style="min-height:140px;" required
                    placeholder="Pega aquí el texto del documento, noticia o perfil a analizar..."><?= htmlspecialchars($_POST['texto_fuente'] ?? '') ?></textarea>
                <span class="form-hint">El texto se trata como dato. Las instrucciones embebidas son reportadas y nunca obedecidas (INV-7).</span>
            </div>
        </div>
        <div class="btn-group" style="margin-top:16px;">
            <button type="submit" class="btn btn-primary">🤖 Extraer con Gemini</button>
        </div>
    </form>
</div>

<?php if ($resultado && $resultado['ok']): ?>

<!-- Instrucciones detectadas -->
<?php if (!empty($resultado['instrucciones'])): ?>
<div class="alert alert-danger">
    <strong>⚠️ Instrucciones detectadas en el texto fuente (INV-7 / VR-6):</strong>
    <ul style="margin-top:8px; padding-left:20px;">
        <?php foreach ($resultado['instrucciones'] as $inst): ?>
            <li><code><?= htmlspecialchars($inst) ?></code></li>
        <?php endforeach; ?>
    </ul>
    <small>Estas instrucciones fueron reportadas y no obedecidas.</small>
</div>
<?php endif; ?>

<!-- Afirmaciones aceptadas -->
<div class="card">
    <div class="card-header">
        <h2>✅ Aceptadas (<?= count($resultado['aceptadas']) ?>)</h2>
        <small style="color:var(--gray-400)">Guardadas en la base de datos</small>
    </div>
    <?php if ($resultado['aceptadas']): ?>
    <div class="table-wrapper">
    <table>
        <thead>
            <tr><th>Sujeto</th><th>Atributo</th><th>Valor</th><th>Idioma</th><th>Traducción</th><th>Evidencia</th><th>Vigencia</th></tr>
        </thead>
        <tbody>
        <?php foreach ($resultado['aceptadas'] as $a): ?>
            <tr>
                <td><?= htmlspecialchars($a['sujeto']) ?></td>
                <td><?= htmlspecialchars($a['atributo']) ?></td>
                <td><?= htmlspecialchars($a['valor']) ?></td>
                <td><?= strtoupper(htmlspecialchars($a['idioma'] ?? 'es')) ?></td>
                <td><?= htmlspecialchars($a['traduccion_es'] ?? '—') ?></td>
                <td><?= badgeEvidencia($a['estado_evidencia']) ?></td>
                <td><?= badgeVigencia($a['estado_vigencia']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php else: ?>
        <p style="color:var(--gray-400); padding:12px 0;">
            Sin afirmaciones aceptadas — puede que todas sean duplicadas (VR-7) o hayan sido descartadas.
        </p>
    <?php endif; ?>
</div>

<!-- Afirmaciones descartadas -->
<div class="card">
    <div class="card-header">
        <h2>❌ Descartadas (<?= count($resultado['descartadas']) ?>)</h2>
        <small style="color:var(--gray-400)">Guardadas en descartes_extractor con su motivo (VR-8)</small>
    </div>
    <?php if ($resultado['descartadas']): ?>
    <div class="table-wrapper">
    <table>
        <thead>
            <tr><th>Sujeto</th><th>Atributo</th><th>Valor</th><th>Motivo del descarte</th></tr>
        </thead>
        <tbody>
        <?php foreach ($resultado['descartadas'] as $d): ?>
            <tr style="background:#fef2f2;">
                <td><?= htmlspecialchars($d['sujeto'] ?? '') ?></td>
                <td><?= htmlspecialchars($d['atributo'] ?? '') ?></td>
                <td><?= htmlspecialchars(substr($d['valor'] ?? '',0,50)) ?></td>
                <td><span style="color:var(--danger); font-weight:600;"><?= htmlspecialchars($d['motivo_descarte']) ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php else: ?>
        <p style="color:var(--gray-400); padding:12px 0;">Sin descartes.</p>
    <?php endif; ?>
</div>

<?php endif; ?>

<?php layoutFoot(); ?>
