<?php
require_once __DIR__ . '/app/models/Afirmacion.php';
require_once __DIR__ . '/app/views/layout.php';

$model   = new Afirmacion();
$db      = Database::getConnection();
$mensaje = '';
$tipo    = '';

$fuentes  = $db->query('SELECT id, enlace_o_documento, fecha_consulta FROM fuentes ORDER BY id')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    if ($_POST['accion'] === 'nueva') {
        $fuenteId = filter_var(
            $_POST['fuente_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        if ($fuenteId === false) {
            $mensaje = '❌ Error INV-1: fuente_id es obligatorio. Afirmación rechazada y motivo registrado en bitácora.';
            $tipo    = 'danger';
            // Registrar en bitacora
            try {
                $dbErr = Database::getConnection();
                $dbErr->prepare("INSERT INTO bitacora_errores (tipo, mensaje, contexto) VALUES (?,?,?)")
                      ->execute(['INV-1', 'Afirmacion rechazada: fuente_id ausente', json_encode($_POST)]);
            } catch(Exception $e) {}
        } elseif (empty($_POST['sujeto']) || empty($_POST['atributo']) || empty($_POST['valor'])) {
            $mensaje = 'Error: sujeto, atributo y valor son obligatorios.';
            $tipo    = 'danger';
        } else {
            $_POST['fuente_id'] = $fuenteId;
            $res = $model->crear($_POST);
            $mensaje = $res['ok'] ? '✅ Afirmación registrada (ID: ' . $res['id'] . ').' : $res['mensaje'];
            $tipo    = $res['ok'] ? 'success' : 'danger';
        }
    } elseif ($_POST['accion'] === 'corregir') {
        $id  = (int)($_POST['afirmacion_id'] ?? 0);
        $res = $model->corregir($id, $_POST);
        $mensaje = $res['ok'] ? '✅ Afirmación corregida. Nueva versión ID: ' . $res['nuevo_id'] . '.' : $res['mensaje'];
        $tipo    = $res['ok'] ? 'success' : 'danger';
    }
    // recarga vigentes solo tras POST
    $vigentes = $model->listarVigentes();
}

// carga inicial de vigentes (una sola vez)
$vigentes = $model->listarVigentes();

layoutHead('P4 · Registrar / Corregir', 'afirmacion');
?>

<div class="breadcrumb">PREVERIX <span>›</span> Registrar / Corregir afirmación</div>

<div class="page-header">
    <div>
        <h1><span class="page-num">P4</span> Registrar o corregir afirmación</h1>
        <p class="page-desc">
            Registra una nueva afirmación con fuente obligatoria (INV-1), o corrige una existente
            generando una versión nueva sin borrar la anterior (INV-6).
        </p>
    </div>
</div>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipo ?>"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

<!-- Registrar nueva -->
<div class="card">
    <div class="card-header">
        <h2>➕ Nueva afirmación</h2>
        <span class="badge badge-confirmado" style="font-size:10px;">INV-1</span>
    </div>
    <div class="alert alert-info" style="font-size:12px;">
        La fuente es <strong>obligatoria</strong>. Sin fuente_id, la afirmación es rechazada tanto aquí como en la base de datos.
    </div>
    <form method="POST">
        <input type="hidden" name="accion" value="nueva">
        <div class="form-grid cols-1">
            <div class="form-group">
                <label>Fuente * <span style="color:var(--danger);">(obligatorio — INV-1)</span></label>
                <select name="fuente_id" required>
                    <option value="">— Seleccionar fuente —</option>
                    <?php foreach ($fuentes as $f): ?>
                        <option value="<?= $f['id'] ?>">
                            [<?= $f['id'] ?>] <?= htmlspecialchars(substr($f['enlace_o_documento'], 0, 55)) ?>
                            · <?= htmlspecialchars($f['fecha_consulta']) ?>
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
                <label>Texto literal <span style="color:var(--gray-400);">(fragmento exacto de la fuente)</span></label>
                <textarea name="texto_literal" placeholder="Pega aquí el fragmento literal..."></textarea>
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
        </div>
        <div style="margin-top:16px;">
            <button type="submit" class="btn btn-primary">💾 Guardar afirmación</button>
        </div>
    </form>
</div>

<!-- Corregir existente -->
<div class="card">
    <div class="card-header">
        <h2>✏️ Corregir afirmación existente</h2>
        <span class="badge badge-reportado" style="font-size:10px;">INV-6</span>
    </div>
    <div class="alert alert-warning" style="font-size:12px;">
        Una corrección <strong>no sobrescribe</strong> el valor anterior. Crea una versión nueva y deja la anterior como histórico (INV-6).
    </div>
    <form method="POST">
        <input type="hidden" name="accion" value="corregir">
        <div class="form-grid cols-1">
            <div class="form-group">
                <label>Afirmación a corregir *</label>
                <select name="afirmacion_id" required>
                    <option value="">— Seleccionar —</option>
                    <?php foreach ($vigentes as $a): ?>
                        <option value="<?= $a['id'] ?>">
                            [<?= $a['id'] ?>] <?= htmlspecialchars($a['sujeto']) ?> · <?= htmlspecialchars($a['atributo']) ?>
                            = «<?= htmlspecialchars(substr($a['valor'],0,35)) ?>» (v<?= $a['version'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Nuevo valor *</label>
                <input type="text" name="valor" required>
            </div>
            <!-- Bug #7 corregido: selector de fuente en corrección -->
            <div class="form-group">
                <label>Nueva fuente <span style="color:var(--gray-400);">(opcional — mantiene la original si no se cambia)</span></label>
                <select name="fuente_id">
                    <option value="">— Mantener fuente original —</option>
                    <?php foreach ($fuentes as $f): ?>
                        <option value="<?= $f['id'] ?>">
                            [<?= $f['id'] ?>] <?= htmlspecialchars(substr($f['enlace_o_documento'], 0, 50)) ?>
                            · <?= htmlspecialchars($f['fecha_consulta']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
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
        </div>
        <div style="margin-top:16px;">
            <button type="submit" class="btn btn-warning">🔄 Corregir (crear versión nueva)</button>
        </div>
    </form>
</div>

</div>

<!-- Tabla de afirmaciones vigentes -->
<div class="card">
    <div class="card-header">
        <h2>📋 Afirmaciones vigentes en la base (<?= count($vigentes) ?>)</h2>
    </div>
    <div class="table-wrapper">
    <table>
        <thead>
            <tr><th>ID</th><th>Sujeto</th><th>Atributo</th><th>Valor</th><th>Evidencia</th><th>Vigencia</th><th>Ver</th></tr>
        </thead>
        <tbody>
        <?php foreach ($vigentes as $a): ?>
            <tr style="<?= $a['estado_evidencia']==='sugerido_preverix' ? 'background:#f8fafc;font-style:italic;' : '' ?>">
                <td><?= $a['id'] ?></td>
                <td><?= htmlspecialchars($a['sujeto']) ?></td>
                <td><?= htmlspecialchars($a['atributo']) ?></td>
                <td><?= htmlspecialchars(substr($a['valor'],0,45)) ?><?= strlen($a['valor'])>45?'…':'' ?></td>
                <td><?= badgeEvidencia($a['estado_evidencia']) ?></td>
                <td><?= badgeVigencia($a['estado_vigencia']) ?></td>
                <td>
                    <a href="evidencia.php?hist_sujeto=<?= urlencode($a['sujeto']) ?>&hist_attr=<?= urlencode($a['atributo']) ?>"
                       class="btn btn-secondary btn-xs">Historial</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>

<?php layoutFoot(); ?>
