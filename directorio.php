<?php
require_once __DIR__ . '/app/models/Cargo.php';
require_once __DIR__ . '/app/views/layout.php';

$cargoModel = new Cargo();
$db         = Database::getConnection();

// Filtros activos
$filtroFamilia   = $_GET['familia']   ?? '';
$filtroNivel     = $_GET['nivel']     ?? '';
$filtroEvidencia = $_GET['evidencia'] ?? '';
$filtroVigencia  = $_GET['vigencia']  ?? '';
$quickFilter     = $_GET['qf']        ?? '';

if ($quickFilter === 'brechas') {
    $filtroFamilia = $filtroNivel = $filtroEvidencia = $filtroVigencia = '';
}

$cargos = $cargoModel->listar([
    'familia' => $filtroFamilia,
    'nivel'   => $filtroNivel,
]);

// Bug #5 corregido: aplicar filtro de evidencia y vigencia post-query
if ($filtroEvidencia || $filtroVigencia) {
    $db2 = Database::getConnection();
    $wh  = ['a.es_historico = 0'];
    $pr  = [];
    if ($filtroEvidencia) { $wh[] = 'a.estado_evidencia = ?'; $pr[] = $filtroEvidencia; }
    if ($filtroVigencia)  { $wh[] = 'a.estado_vigencia  = ?'; $pr[] = $filtroVigencia;  }
    $stmt = $db2->prepare(
        'SELECT DISTINCT a.sujeto FROM afirmaciones a WHERE ' . implode(' AND ', $wh)
    );
    $stmt->execute($pr);
    $sujetosConFiltro = array_column($stmt->fetchAll(), 'sujeto');
    $cargos = array_filter($cargos, fn($c) => in_array($c['titulo_original'], $sujetosConFiltro));
}

// Personas sin cargo
$sinCargo = $db->query(
    'SELECT p.* FROM personas p
     LEFT JOIN vinculos v ON v.persona_id = p.id AND v.cargo_id IS NOT NULL AND v.es_historico = 0
     WHERE v.id IS NULL'
)->fetchAll();

// Bug #9 corregido: filtrar cargos por sugerido
if ($quickFilter === 'sugerido') {
    $db3 = Database::getConnection();
    $stmt3 = $db3->query("SELECT DISTINCT sujeto FROM afirmaciones WHERE estado_evidencia='sugerido_preverix' AND es_historico=0");
    $sujetosSugeridos = array_column($stmt3->fetchAll(), 'sujeto');
    $cargos = array_filter($cargos, fn($c) => in_array($c['titulo_original'], $sujetosSugeridos));
}

layoutHead('P2 · Directorio', 'directorio');
?>

<div class="breadcrumb">PREVERIX <span>›</span> Directorio</div>

<div class="page-header">
    <div>
        <h1><span class="page-num">P2</span> Directorio</h1>
        <p class="page-desc">
            Lista los cargos y personas de Minera Las Bambas con el estado de evidencia y la vigencia de cada dato.
            Solo muestra versiones vigentes; el historial está en el detalle (P3).
        </p>
    </div>
</div>

<!-- Filtros rápidos -->
<div class="quick-filters">
    <a href="directorio.php?qf=brechas" class="qf-btn <?= $quickFilter==='brechas'  ? 'active' : '' ?>">
        🔍 Brechas: sin titular / sin cargo (V3)
    </a>
    <a href="directorio.php?qf=sugerido" class="qf-btn <?= $quickFilter==='sugerido' ? 'active' : '' ?>">
        💡 Hecho vs. sugerido (V5)
    </a>
    <?php if ($filtroFamilia || $filtroNivel || $filtroEvidencia || $filtroVigencia || $quickFilter): ?>
    <a href="directorio.php" class="qf-btn">✕ Quitar filtros</a>
    <?php endif; ?>
</div>

<?php if ($quickFilter === 'brechas'): ?>
<div class="alert alert-info">
    <strong>Vista de brechas.</strong> Solo se muestran los cargos sin titular y las personas sin cargo conocido (INV-3). Un vacío no demuestra que el dato no exista.
</div>
<?php elseif ($quickFilter === 'sugerido'): ?>
<div class="alert alert-warning">
    <strong>Vista hecho vs. sugerido.</strong> Se muestran cargos con al menos una afirmación marcada como «Sugerido por PREVERIX» — no son hechos verificados.
</div>
<?php endif; ?>

<!-- Panel de filtros avanzados -->
<div class="card">
    <div class="card-header">
        <h2>Filtros</h2>
        <small style="color:var(--gray-400)">Combinables · INV-5: siete estados de evidencia y tres valores de vigencia</small>
    </div>
    <form method="GET">
        <div class="filter-panel">
            <div class="filter-grid">
                <!-- Familia -->
                <div>
                    <span class="filter-label">Familia</span>
                    <div class="checkbox-list">
                        <label><input type="radio" name="familia" value="compras_bienes"  <?= $filtroFamilia==='compras_bienes'  ? 'checked' : '' ?>> Compras de bienes</label>
                        <label><input type="radio" name="familia" value="contratos"       <?= $filtroFamilia==='contratos'       ? 'checked' : '' ?>> Contratos</label>
                        <label><input type="radio" name="familia" value="usuario_tecnico" <?= $filtroFamilia==='usuario_tecnico' ? 'checked' : '' ?>> Usuario técnico</label>
                        <label><input type="radio" name="familia" value=""                <?= $filtroFamilia===''               ? 'checked' : '' ?>> Todas</label>
                    </div>
                </div>
                <!-- Nivel -->
                <div>
                    <span class="filter-label">Nivel</span>
                    <div class="checkbox-list">
                        <label><input type="radio" name="nivel" value="gerencia"    <?= $filtroNivel==='gerencia'    ? 'checked' : '' ?>> Gerencia</label>
                        <label><input type="radio" name="nivel" value="jefatura"    <?= $filtroNivel==='jefatura'    ? 'checked' : '' ?>> Jefatura / Superintendencia</label>
                        <label><input type="radio" name="nivel" value="profesional" <?= $filtroNivel==='profesional' ? 'checked' : '' ?>> Profesional</label>
                        <label><input type="radio" name="nivel" value=""            <?= $filtroNivel===''            ? 'checked' : '' ?>> Todos</label>
                    </div>
                </div>
                <!-- Estado evidencia — Bug #6 corregido: name agregado -->
                <div>
                    <span class="filter-label">Estado de evidencia</span>
                    <div class="checkbox-list">
                        <label><input type="radio" name="evidencia" value="confirmado_cliente"        <?= $filtroEvidencia==='confirmado_cliente'        ? 'checked':'' ?>> Confirmado por el cliente</label>
                        <label><input type="radio" name="evidencia" value="declarado_profesional"     <?= $filtroEvidencia==='declarado_profesional'     ? 'checked':'' ?>> Declarado por profesional</label>
                        <label><input type="radio" name="evidencia" value="corroborado_independiente" <?= $filtroEvidencia==='corroborado_independiente'  ? 'checked':'' ?>> Corroborado independiente</label>
                        <label><input type="radio" name="evidencia" value="reportado_tercero"         <?= $filtroEvidencia==='reportado_tercero'         ? 'checked':'' ?>> Reportado por tercero</label>
                        <label><input type="radio" name="evidencia" value="sugerido_preverix"         <?= $filtroEvidencia==='sugerido_preverix'         ? 'checked':'' ?>> Sugerido por PREVERIX</label>
                        <label><input type="radio" name="evidencia" value="pendiente_conflicto"       <?= $filtroEvidencia==='pendiente_conflicto'       ? 'checked':'' ?>> Pendiente o en conflicto</label>
                        <label><input type="radio" name="evidencia" value="validado_usuario"          <?= $filtroEvidencia==='validado_usuario'          ? 'checked':'' ?>> Validado por el usuario</label>
                        <label><input type="radio" name="evidencia" value=""                          <?= $filtroEvidencia===''                         ? 'checked':'' ?>> Todos</label>
                    </div>
                </div>
                <!-- Vigencia — Bug #6 corregido: name agregado -->
                <div>
                    <span class="filter-label">Vigencia del dato</span>
                    <div class="checkbox-list">
                        <label><input type="radio" name="vigencia" value="vigente_con_evidencia" <?= $filtroVigencia==='vigente_con_evidencia' ? 'checked':'' ?>> Vigente</label>
                        <label><input type="radio" name="vigencia" value="vigencia_pendiente"    <?= $filtroVigencia==='vigencia_pendiente'    ? 'checked':'' ?>> Vigencia pendiente</label>
                        <label><input type="radio" name="vigencia" value="historico"             <?= $filtroVigencia==='historico'             ? 'checked':'' ?>> Dato histórico</label>
                        <label><input type="radio" name="vigencia" value=""                      <?= $filtroVigencia===''                     ? 'checked':'' ?>> Todos</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Aplicar filtros</button>
            <a href="directorio.php" class="btn btn-secondary">Quitar filtros</a>
            <?php if ($filtroFamilia || $filtroNivel || $filtroEvidencia || $filtroVigencia): ?>
                <span style="font-size:12px; color:var(--accent); font-weight:600;">Filtro activo.</span>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Tabla de cargos -->
<?php
$cargosVis = $cargos;
if ($quickFilter === 'brechas') {
    $cargosVis = array_filter($cargos, fn($c) => empty($c['titular']));
}
?>
<div class="card">
    <div class="card-header">
        <h2>Cargos (<?= count($cargosVis) ?>)</h2>
        <small style="color:var(--gray-400)">INV-2: título original y traducción separados · INV-3: un cargo puede existir sin titular</small>
    </div>
    <div class="info-panel">
        <strong>Nota:</strong> Las filas en gris cursiva son inferencias marcadas como «Sugerido por PREVERIX».
        Las etiquetas <span class="tag-simulado">Simulado</span> indican registros con identificador DEMO-.
    </div>
    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Título original</th>
                <th>Idioma</th>
                <th>Traducción</th>
                <th>Familia</th>
                <th>Nivel</th>
                <th>Titular</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($cargosVis as $c): ?>
            <tr>
                <td><strong><?= htmlspecialchars($c['titulo_original']) ?></strong></td>
                <td><span class="badge badge-declarado"><?= strtoupper(htmlspecialchars($c['idioma_original'])) ?></span></td>
                <td><?= $c['traduccion'] ? htmlspecialchars($c['traduccion']) : '<span style="color:var(--gray-400)">—</span>' ?></td>
                <td><?= htmlspecialchars(str_replace('_', ' ', $c['familia_funcional'])) ?></td>
                <td><?= htmlspecialchars($c['nivel']) ?></td>
                <td>
                    <?php if ($c['titular']): ?>
                        <?= htmlspecialchars($c['titular']) ?>
                        <?php if ($c['titular_simulado']): ?>
                            <span class="tag-simulado">Simulado</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span style="color:var(--gray-400); font-style:italic;">Sin titular</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="evidencia.php?cargo_id=<?= $c['id'] ?>" class="btn btn-primary btn-xs">Ver evidencia</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$cargosVis): ?>
            <tr><td colspan="7" style="text-align:center; color:var(--gray-400); padding:24px;">No hay cargos con esos filtros.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<!-- Personas sin cargo — Bug #10 corregido: solo en vista brechas -->
<?php if ($quickFilter === 'brechas' && $sinCargo): ?>
<div class="card">
    <div class="card-header">
        <h2>Personas sin cargo documentado (<?= count($sinCargo) ?>)</h2>
        <small style="color:var(--gray-400)">INV-3: una persona puede existir sin cargo conocido</small>
    </div>
    <div class="table-wrapper">
    <table>
        <thead><tr><th>Código</th><th>Nombre</th><th>Estado</th></tr></thead>
        <tbody>
        <?php foreach ($sinCargo as $p): ?>
            <tr>
                <td><code style="font-size:12px;"><?= htmlspecialchars($p['codigo_persona']) ?></code></td>
                <td><?= htmlspecialchars($p['nombre_ficticio']) ?> <span class="tag-simulado">Simulado</span></td>
                <td><?= badgeEvidencia('pendiente_conflicto') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php endif; ?>

<?php layoutFoot(); ?>
