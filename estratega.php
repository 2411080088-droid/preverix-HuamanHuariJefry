<?php
session_start();

require_once __DIR__ . '/app/ai/Estratega.php';
require_once __DIR__ . '/app/models/Accion.php';
require_once __DIR__ . '/app/models/Expediente.php';
require_once __DIR__ . '/app/views/layout.php';

$mensaje = '';
$tipo = '';
$resultado = null;
$planData = $_SESSION['plan_r01_propuesta'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pregunta'])) {
    try {
        $resultado = (new Estratega())->preguntar(trim((string)$_POST['pregunta']));
        if ($resultado['ok']) {
            $_SESSION['plan_r01_propuesta'] = $resultado['data'];
            $planData = $resultado['data'];
            $mensaje = 'Plan generado y validado por código.';
            $tipo = 'success';
        } else {
            $mensaje = $resultado['mensaje'];
            $tipo = 'danger';
        }
    } catch (Throwable $e) {
        $mensaje = 'Error del agente: ' . $e->getMessage();
        $tipo = 'danger';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aceptar_plan'])) {
    $planData = $_SESSION['plan_r01_propuesta'] ?? null;
    if (!$planData) {
        $mensaje = 'No hay un plan válido para aceptar.';
        $tipo = 'danger';
    } else {
        $validador = new PlanR01Validator(Database::getReadOnlyConnection());
        $validacion = $validador->validar($planData);
        if (!$validacion['ok']) {
            $mensaje = 'El plan fue rechazado antes de guardar.';
            $tipo = 'danger';
        } else {
            $expediente = (new Expediente())->obtener();
            $guardado = (new Accion())->guardarPlanR01(
                (int)$expediente['id'],
                $planData['plan_r01']
            );
            if ($guardado['ok']) {
                $_SESSION['plan_r01_aceptado'] = $planData;
                $mensaje = $guardado['guardadas'] . ' acciones guardadas como pendientes.';
                $tipo = 'success';
            } else {
                $mensaje = 'No se pudo guardar el plan: ' . $guardado['mensaje'];
                $tipo = 'danger';
            }
        }
    }
}

layoutHead('P6 · Agente estratega R01', 'estratega');
?>

<div class="breadcrumb">PREVERIX <span>›</span> Agente estratega R01</div>

<div class="page-header">
    <div>
        <h1><span class="page-num">P6</span> Agente estratega R01</h1>
        <p class="page-desc">Consulta herramientas de solo lectura, propone el plan y deja que la persona confirme antes de guardar acciones.</p>
    </div>
    <?php if (!empty($_SESSION['plan_r01_aceptado'])): ?>
        <a href="reporte-r01.php" class="btn btn-primary">Ver reporte R01</a>
    <?php endif; ?>
</div>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipo ?>"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><h2>Chat con herramientas</h2></div>
    <form method="POST">
        <div class="form-group">
            <label>Pregunta</label>
            <textarea name="pregunta" placeholder="Ejemplo: ¿Por dónde debemos empezar para venderles FRP?" required><?= htmlspecialchars($_POST['pregunta'] ?? '') ?></textarea>
        </div>
        <div class="btn-group" style="margin-top:12px;">
            <button type="submit" class="btn btn-primary">Consultar al agente</button>
            <button type="submit" name="pregunta" value="Dame el plan R01 completo." class="btn btn-secondary">Dame el plan R01</button>
        </div>
    </form>
</div>

<?php if ($resultado && !$resultado['ok'] && !empty($resultado['errores'])): ?>
<div class="alert alert-danger">
    <strong>Plan rechazado:</strong>
    <ul style="padding-left:20px;">
        <?php foreach ($resultado['errores'] as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<?php if ($resultado && !empty($resultado['llamadas'])): ?>
<div class="card">
    <div class="card-header"><h2>Llamadas a herramientas</h2></div>
    <?php foreach ($resultado['llamadas'] as $llamada): ?>
        <div class="tool-call">
            <strong><?= htmlspecialchars($llamada['herramienta']) ?></strong>
            <code><?= htmlspecialchars(json_encode($llamada['argumentos'], JSON_UNESCAPED_UNICODE)) ?></code>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if ($planData): ?>
<div class="card">
    <div class="card-header"><h2>Respuesta del agente</h2></div>
    <p><?= htmlspecialchars($planData['respuesta'] ?? '') ?></p>
</div>

<div class="card">
    <div class="card-header"><h2>Plan R01 validado</h2></div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Paso</th><th>Acción</th><th>Cargo / canal</th>
                    <th>Pertinencia</th><th>Confianza</th><th>Citas</th>
                    <th>Verificación</th><th>Simulado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($planData['plan_r01'] as $paso): ?>
                    <tr>
                        <td><?= $paso['paso'] ?></td>
                        <td><?= htmlspecialchars($paso['accion']) ?></td>
                        <td><code><?= htmlspecialchars($paso['cargo_o_canal']) ?></code></td>
                        <td><?= htmlspecialchars($paso['pertinencia']) ?></td>
                        <td><code><?= htmlspecialchars($paso['confianza']) ?></code></td>
                        <td><?= htmlspecialchars(implode(', ', $paso['afirmaciones_citadas'])) ?></td>
                        <td><?= $paso['es_verificacion'] ? 'Sí' : 'No' ?></td>
                        <td><?= $paso['simulado'] ? 'Sí' : 'No' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="alert alert-warning"><?= htmlspecialchars($planData['advertencia']) ?></div>

    <form method="POST">
        <button type="submit" name="aceptar_plan" value="1" class="btn btn-primary">Aceptar plan y guardar acciones pendientes</button>
    </form>
</div>
<?php endif; ?>

<?php layoutFoot(); ?>
