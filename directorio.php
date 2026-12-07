<?php
// P2 — Directorio de cargos y personas
require_once __DIR__ . '/app/models/Cargo.php';
require_once __DIR__ . '/app/views/layout.php';

$cargoModel = new Cargo();
$filtros    = [
    'familia' => $_GET['familia'] ?? '',
    'nivel'   => $_GET['nivel']   ?? '',
];
$cargos = $cargoModel->listar($filtros);

layoutHead('Directorio');
?>

<h1>P2 — Directorio de cargos</h1>

<!-- Filtros -->
<div class="card filtros">
    <form method="GET" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
        <div>
            <label>Familia funcional</label><br>
            <select name="familia">
                <option value="">Todas</option>
                <option value="compras_bienes"  <?= $filtros['familia']==='compras_bienes'  ?'selected':'' ?>>Compras de bienes</option>
                <option value="contratos"       <?= $filtros['familia']==='contratos'       ?'selected':'' ?>>Contratos</option>
                <option value="usuario_tecnico" <?= $filtros['familia']==='usuario_tecnico' ?'selected':'' ?>>Usuario técnico</option>
            </select>
        </div>
        <div>
            <label>Nivel</label><br>
            <select name="nivel">
                <option value="">Todos</option>
                <option value="gerencia"    <?= $filtros['nivel']==='gerencia'    ?'selected':'' ?>>Gerencia</option>
                <option value="jefatura"    <?= $filtros['nivel']==='jefatura'    ?'selected':'' ?>>Jefatura / Superintendencia</option>
                <option value="profesional" <?= $filtros['nivel']==='profesional' ?'selected':'' ?>>Profesional</option>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Filtrar</button>
            <a href="directorio.php" class="btn btn-warning" style="margin-left:6px;">Limpiar</a>
        </div>
    </form>
</div>

<!-- Tabla de cargos -->
<div class="card">
    <table>
        <thead>
            <tr>
                <th>Título original</th>
                <th>Idioma</th>
                <th>Traducción</th>
                <th>Familia</th>
                <th>Nivel</th>
                <th>Titular</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($cargos as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['titulo_original']) ?></td>
                <td><?= strtoupper(htmlspecialchars($c['idioma_original'])) ?></td>
                <td><?= $c['traduccion'] ? htmlspecialchars($c['traduccion']) : '<em style="color:#aaa">—</em>' ?></td>
                <td><?= htmlspecialchars($c['familia_funcional']) ?></td>
                <td><?= htmlspecialchars($c['nivel']) ?></td>
                <td>
                    <?php if ($c['titular']): ?>
                        <?= htmlspecialchars($c['titular']) ?>
                        <?php if ($c['titular_simulado']): ?>
                            <span class="tag-simulado">Simulado</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <em style="color:#aaa">Sin titular</em>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="evidencia.php?cargo_id=<?= $c['id'] ?>" class="btn btn-primary btn-sm">Ver evidencia</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$cargos): ?>
            <tr><td colspan="7" style="text-align:center; color:#aaa;">No hay cargos con esos filtros.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Personas sin cargo (para prueba V3) -->
<?php
$db = \Database::getConnection();
$sinCargo = $db->query(
    'SELECT p.* FROM personas p
     LEFT JOIN vinculos v ON v.persona_id = p.id AND v.cargo_id IS NOT NULL AND v.es_historico = 0
     WHERE v.id IS NULL'
)->fetchAll();
?>
<?php if ($sinCargo): ?>
<div class="card">
    <h2>Personas sin cargo documentado</h2>
    <table>
        <thead><tr><th>Código</th><th>Nombre</th><th>Estado</th></tr></thead>
        <tbody>
        <?php foreach ($sinCargo as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['codigo_persona']) ?></td>
                <td><?= htmlspecialchars($p['nombre_ficticio']) ?>
                    <span class="tag-simulado">Simulado</span></td>
                <td><?= badgeEvidencia('pendiente_conflicto') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php layoutFoot(); ?>
