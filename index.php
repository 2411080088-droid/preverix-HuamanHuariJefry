<?php
require_once __DIR__ . '/app/models/Expediente.php';
require_once __DIR__ . '/app/views/layout.php';

$expedienteModel = new Expediente();
$mensaje = '';
$tipo    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $campos = ['oferta_proveedor','ruta_activa','hito_exito','profundidad','modo_operacion','formato_reporte'];
    foreach ($campos as $c) {
        if (empty($_POST[$c])) {
            $mensaje = "El campo «{$c}» es obligatorio.";
            $tipo    = 'danger';
            break;
        }
    }
    if (!$mensaje) {
        $existente = $expedienteModel->obtener();
        if ($existente) {
            $expedienteModel->actualizar($existente['id'], $_POST);
            $mensaje = 'Expediente actualizado correctamente.';
        } else {
            $expedienteModel->crear($_POST);
            $mensaje = 'Expediente creado correctamente.';
        }
        $tipo = 'success';
    }
}

$exp  = $expedienteModel->obtener();
$orgs = $expedienteModel->listarOrganizaciones();

layoutHead('P1 · Ficha de Expediente', 'ficha');
?>

<div class="breadcrumb">PREVERIX <span>›</span> <?= $exp ? htmlspecialchars($exp['nombre_comercial']) : 'Sin expediente' ?></div>

<div class="page-header">
    <div>
        <h1><span class="page-num">P1</span> Ficha de expediente</h1>
        <p class="page-desc">Registra y edita los datos del expediente activo: cliente, oferta, ruta y objetivos.</p>
    </div>
    <?php if ($exp): ?>
    <div class="ruta-badge">
        Ruta activa: <strong><?= htmlspecialchars($exp['ruta_activa']) ?></strong>
    </div>
    <?php endif; ?>
</div>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipo ?>"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<?php if ($exp): ?>
<!-- Tarjeta resumen -->
<div class="summary-card">
    <div class="sc-title"><?= htmlspecialchars($exp['nombre_comercial']) ?></div>
    <div class="sc-desc"><?= htmlspecialchars($exp['oferta_proveedor']) ?></div>
    <div class="sc-grid">
        <div class="sc-item"><label>Ruta</label><span><?= htmlspecialchars($exp['ruta_activa']) ?></span></div>
        <div class="sc-item"><label>Profundidad</label><span><?= htmlspecialchars($exp['profundidad']) ?></span></div>
        <div class="sc-item"><label>Modo</label><span><?= htmlspecialchars($exp['modo_operacion']) ?></span></div>
        <div class="sc-item"><label>Reporte</label><span><?= htmlspecialchars($exp['formato_reporte']) ?></span></div>
    </div>
</div>
<?php endif; ?>

<!-- Formulario -->
<div class="card">
    <div class="card-header">
        <h2><?= $exp ? '✏️ Editar expediente' : '➕ Crear expediente' ?></h2>
    </div>

    <form method="POST">
        <?php if (!$exp): ?>
        <div class="form-grid">
            <div class="form-group" style="grid-column:span 2">
                <label>Organización *</label>
                <select name="organizacion_id" required>
                    <?php foreach ($orgs as $o): ?>
                        <option value="<?= $o['id'] ?>"><?= htmlspecialchars($o['nombre_comercial']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-group" style="grid-column:span 2">
                <label>Oferta del proveedor *</label>
                <input type="text" name="oferta_proveedor"
                       value="<?= htmlspecialchars($exp['oferta_proveedor'] ?? '') ?>" required>
                <span class="form-hint">Describe brevemente los productos o servicios que ofreces.</span>
            </div>

            <div class="form-group" style="grid-column:span 2">
                <label>Hito de éxito *</label>
                <textarea name="hito_exito"><?= htmlspecialchars($exp['hito_exito'] ?? '') ?></textarea>
                <span class="form-hint">R00: cargo o canal identificado. R01: primera RFQ recibida por vía oficial.</span>
            </div>

            <div class="form-group">
                <label>Ruta activa *</label>
                <select name="ruta_activa">
                    <option value="R00" <?= ($exp['ruta_activa'] ?? '') === 'R00' ? 'selected' : '' ?>>R00 · Conocer la organización</option>
                    <option value="R01" <?= ($exp['ruta_activa'] ?? '') === 'R01' ? 'selected' : '' ?>>R01 · Conseguir primera cotización</option>
                </select>
            </div>

            <div class="form-group">
                <label>Profundidad *</label>
                <select name="profundidad">
                    <option value="estandar"  <?= ($exp['profundidad'] ?? '') === 'estandar'  ? 'selected' : '' ?>>Estándar</option>
                    <option value="ampliada"  <?= ($exp['profundidad'] ?? '') === 'ampliada'  ? 'selected' : '' ?>>Ampliada</option>
                </select>
            </div>

            <div class="form-group">
                <label>Modo de operación *</label>
                <select name="modo_operacion">
                    <option value="desde_cero"  <?= ($exp['modo_operacion'] ?? '') === 'desde_cero'  ? 'selected' : '' ?>>Desde cero</option>
                    <option value="continuidad" <?= ($exp['modo_operacion'] ?? '') === 'continuidad' ? 'selected' : '' ?>>Continuidad</option>
                </select>
            </div>

            <div class="form-group">
                <label>Formato de reporte *</label>
                <select name="formato_reporte">
                    <option value="pdf_json" <?= ($exp['formato_reporte'] ?? '') === 'pdf_json' ? 'selected' : '' ?>>PDF + JSON</option>
                    <option value="pdf"      <?= ($exp['formato_reporte'] ?? '') === 'pdf'      ? 'selected' : '' ?>>PDF</option>
                    <option value="json"     <?= ($exp['formato_reporte'] ?? '') === 'json'     ? 'selected' : '' ?>>JSON</option>
                </select>
            </div>
        </div>

        <div class="btn-group" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary">
                <?= $exp ? '💾 Guardar cambios' : '➕ Crear expediente' ?>
            </button>
            <?php if ($exp): ?>
            <a href="directorio.php" class="btn btn-secondary">Ver directorio →</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php layoutFoot(); ?>
