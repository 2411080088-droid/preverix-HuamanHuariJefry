<?php
// P4 — Registrar o corregir afirmacion
require_once __DIR__ . '/app/models/Afirmacion.php';
require_once __DIR__ . '/app/views/layout.php';

$model   = new Afirmacion();
$db      = Database::getConnection();
$mensaje = '';
$tipo    = '';

// Cargar fuentes para el selector
$fuentes = $db->query('SELECT id, enlace_o_documento, fecha_consulta FROM fuentes ORDER BY id')->fetchAll();

// Cargar afirmaciones vigentes para corrección
$vigentes = $model->listarVigentes();

// POST: registrar nueva
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    if ($_POST['accion'] === 'nueva') {
        // INV-1: validación en la capa de aplicación
        if (empty($_POST['fuente_id'])) {
            $mensaje = 'Error: fuente_id es obligatorio. Afirmación rechazada (INV-1).';
            $tipo    = 'danger';
        } elseif (empty($_POST['sujeto']) || empty($_POST['atributo']) || empty($_POST['valor'])) {
            $mensaje = 'Error: sujeto, atributo y valor son obligatorios.';
            $tipo    = 'danger';
        } else {
            $res = $model->crear($_POST);
            $mensaje = $res['ok'] ? 'Afirmación registrada (ID: ' . $res['id'] . ').' : $res['mensaje'];
            $tipo    = $res['ok'] ? 'success' : 'danger';
        }
    } elseif ($_POST['accion'] === 'corregir') {
        // INV-6: corregir crea nueva versión
        $id  = (int)($_POST['afirmacion_id'] ?? 0);
        $res = $model->corregir($id, $_POST);
        $mensaje = $res['ok'] ? 'Afirmación corregida. Nueva versión ID: ' . $res['nuevo_id'] . '.' : $res['mensaje'];
        $tipo    = $res['ok'] ? 'success' : 'danger';
    }
    // Recargar lista tras operación
    $vigentes = $model->listarVigentes();
}

layoutHead('Registrar / Corregir afirmación');
?>

<h1>P4 — Registrar o corregir afirmación</h1>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipo ?>"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<!-- Formulario: nueva afirmacion -->
<div class="card">
    <h2>Registrar nueva afirmación</h2>
    <form method="POST">
        <input type="hidden" name="accion" value="nueva">
        <div class="form-group">
            <label>Fuente * <small style="color:#888">(requerido — INV-1)</small></label>
            <select name="fuente_id" required>
                <option value="">— Seleccionar fuente —</option>
                <?php foreach ($fuentes as $f): ?>
                    <option value="<?= $f['id'] ?>">
                        [<?= $f['id'] ?>] <?= htmlspecialchars(substr($f['enlace_o_documento'], 0, 60)) ?>
                        (consultado: <?= htmlspecialchars($f['fecha_consulta']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Sujeto *</label>
            <input type="text" name="sujeto" placeholder="Ej: Minera Las Bambas" required>
        </div>
        <div class="form-group">
            <label>Atributo *</label>
            <input type="text" name="atributo" placeholder="Ej: portal_proveedores" required>
        </div>
        <div class="form-group">
            <label>Valor *</label>
            <input type="text" name="valor" required>
        </div>
        <div class="form-group">
            <label>Texto literal <small style="color:#888">(fragmento exacto de la fuente)</small></label>
            <textarea name="texto_literal" placeholder="Pega aquí el fragmento literal de la fuente..."></textarea>
        </div>
        <div class="form-group">
            <label>Estado de evidencia</label>
            <select name="estado_evidencia">
                <option value="pendiente_conflicto">Pendiente o en conflicto</option>
                <option value="confirmado_cliente">Confirmado por el cliente</option>
                <option value="declarado_profesional">Declarado por el profesional</option>
                <option value="corroborado_independiente">Corroborado por fuentes independientes</option>
                <option value="reportado_tercero">Reportado por tercero</option>
                <option value="sugerido_preverix">Sugerido por PREVERIX</option>
                <option value="validado_usuario">Validado por el usuario</option>
            </select>
        </div>
        <div class="form-group">
            <label>Estado de vigencia</label>
            <select name="estado_vigencia">
                <option value="vigencia_pendiente">Vigencia pendiente</option>
                <option value="vigente_con_evidencia">Vigente con evidencia</option>
                <option value="historico">Histórico</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Guardar afirmación</button>
    </form>
</div>

<!-- Formulario: corregir afirmacion existente (INV-6) -->
<div class="card">
    <h2>Corregir afirmación existente <small style="color:#888">(crea nueva versión — INV-6)</small></h2>
    <form method="POST">
        <input type="hidden" name="accion" value="corregir">
        <div class="form-group">
            <label>Afirmación a corregir *</label>
            <select name="afirmacion_id" required>
                <option value="">— Seleccionar —</option>
                <?php foreach ($vigentes as $a): ?>
                    <option value="<?= $a['id'] ?>">
                        [<?= $a['id'] ?>] <?= htmlspecialchars($a['sujeto']) ?>
                        · <?= htmlspecialchars($a['atributo']) ?>
                        = «<?= htmlspecialchars(substr($a['valor'], 0, 40)) ?>»
                        (v<?= $a['version'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Nuevo valor *</label>
            <input type="text" name="valor" required>
        </div>
        <div class="form-group">
            <label>Nuevo estado de evidencia</label>
            <select name="estado_evidencia">
                <option value="pendiente_conflicto">Pendiente o en conflicto</option>
                <option value="confirmado_cliente">Confirmado por el cliente</option>
                <option value="declarado_profesional">Declarado por el profesional</option>
                <option value="corroborado_independiente">Corroborado por fuentes independientes</option>
                <option value="reportado_tercero">Reportado por tercero</option>
                <option value="sugerido_preverix">Sugerido por PREVERIX</option>
                <option value="validado_usuario">Validado por el usuario</option>
            </select>
        </div>
        <div class="form-group">
            <label>Nuevo estado de vigencia</label>
            <select name="estado_vigencia">
                <option value="vigente_con_evidencia">Vigente con evidencia</option>
                <option value="vigencia_pendiente">Vigencia pendiente</option>
                <option value="historico">Histórico</option>
            </select>
        </div>
        <button type="submit" class="btn btn-warning">Corregir (crear versión nueva)</button>
    </form>
</div>

<!-- Tabla de afirmaciones vigentes -->
<div class="card">
    <h2>Afirmaciones vigentes en la base</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>Sujeto</th><th>Atributo</th><th>Valor</th>
                <th>Evidencia</th><th>Vigencia</th><th>Ver</th></tr>
        </thead>
        <tbody>
        <?php foreach ($vigentes as $a): ?>
            <tr <?= $a['estado_evidencia']==='sugerido_preverix' ? 'style="background:#f5f5f5;font-style:italic"':'' ?>>
                <td><?= $a['id'] ?></td>
                <td><?= htmlspecialchars($a['sujeto']) ?></td>
                <td><?= htmlspecialchars($a['atributo']) ?></td>
                <td><?= htmlspecialchars(substr($a['valor'], 0, 50)) ?></td>
                <td><?= badgeEvidencia($a['estado_evidencia']) ?></td>
                <td><?= badgeVigencia($a['estado_vigencia']) ?></td>
                <td>
                    <a href="evidencia.php?hist_sujeto=<?= urlencode($a['sujeto']) ?>&hist_attr=<?= urlencode($a['atributo']) ?>"
                       class="btn btn-warning btn-sm">Historial</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php layoutFoot(); ?>
