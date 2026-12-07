<?php
// P1 — Ficha de expediente
require_once __DIR__ . '/app/models/Expediente.php';
require_once __DIR__ . '/app/views/layout.php';

$expedienteModel = new Expediente();
$mensaje = '';
$tipo    = '';

// Guardar o actualizar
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

$exp   = $expedienteModel->obtener();
$orgs  = $expedienteModel->listarOrganizaciones();

layoutHead('Ficha de Expediente');
?>

<h1>P1 — Ficha del Expediente</h1>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipo ?>"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<?php if ($exp): ?>
<!-- Vista de detalle -->
<div class="card">
    <h2>Cliente objetivo</h2>
    <table>
        <tr><th>Razón social</th><td><?= htmlspecialchars($exp['razon_social']) ?></td></tr>
        <tr><th>Nombre comercial</th><td><?= htmlspecialchars($exp['nombre_comercial']) ?></td></tr>
        <tr><th>Dominio oficial</th><td><?= htmlspecialchars($exp['dominio_oficial']) ?></td></tr>
        <tr><th>Oferta del proveedor</th><td><?= htmlspecialchars($exp['oferta_proveedor']) ?></td></tr>
        <tr><th>Ruta activa</th><td><strong><?= htmlspecialchars($exp['ruta_activa']) ?></strong></td></tr>
        <tr><th>Hito de éxito</th><td><?= htmlspecialchars($exp['hito_exito']) ?></td></tr>
        <tr><th>Profundidad</th><td><?= htmlspecialchars($exp['profundidad']) ?></td></tr>
        <tr><th>Modo de operación</th><td><?= htmlspecialchars($exp['modo_operacion']) ?></td></tr>
        <tr><th>Formato de reporte</th><td><?= htmlspecialchars($exp['formato_reporte']) ?></td></tr>
    </table>
</div>
<?php endif; ?>

<!-- Formulario crear/editar -->
<div class="card">
    <h2><?= $exp ? 'Editar expediente' : 'Crear expediente' ?></h2>
    <form method="POST">
        <?php if (!$exp): ?>
        <div class="form-group">
            <label>Organización *</label>
            <select name="organizacion_id" required>
                <?php foreach ($orgs as $o): ?>
                    <option value="<?= $o['id'] ?>"><?= htmlspecialchars($o['nombre_comercial']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>
        <div class="form-group">
            <label>Oferta del proveedor *</label>
            <input type="text" name="oferta_proveedor"
                   value="<?= htmlspecialchars($exp['oferta_proveedor'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Ruta activa *</label>
            <select name="ruta_activa">
                <option value="R00" <?= ($exp['ruta_activa'] ?? '') === 'R00' ? 'selected' : '' ?>>R00</option>
                <option value="R01" <?= ($exp['ruta_activa'] ?? '') === 'R01' ? 'selected' : '' ?>>R01</option>
            </select>
        </div>
        <div class="form-group">
            <label>Hito de éxito *</label>
            <textarea name="hito_exito"><?= htmlspecialchars($exp['hito_exito'] ?? '') ?></textarea>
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
        <button type="submit" class="btn btn-primary">
            <?= $exp ? 'Actualizar expediente' : 'Crear expediente' ?>
        </button>
    </form>
</div>

<?php layoutFoot(); ?>
