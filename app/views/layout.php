<?php
function layoutHead(string $titulo, string $paginaActiva = ''): void {
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    $pages = [
        'ficha'      => ['url' => '/index.php',      'label' => 'P1 · Expediente'],
        'directorio' => ['url' => '/directorio.php',  'label' => 'P2 · Directorio'],
        'evidencia'  => ['url' => '/evidencia.php',   'label' => 'P3 · Detalle con evidencia'],
        'afirmacion' => ['url' => '/afirmacion.php',  'label' => 'P4 · Registrar / Corregir'],
        'extractor'  => ['url' => '/extractor.php',   'label' => '🤖 Extractor IA'],
        'mapa'       => ['url' => '/mapa.php',        'label' => 'P5 · Mapa'],
        'estratega'  => ['url' => '/estratega.php',   'label' => 'P6 · Estratega R01'],
        'reporte'    => ['url' => '/reporte-r01.php', 'label' => 'P7 · Reporte R01'],
    ];
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo) ?> | PREVERIX</title>
    <link rel="stylesheet" href="<?= $base ?>/app/css/estilos.css">
</head>
<body>
<nav>
    <div class="nav-brand">
        <span class="logo">PREVERIX</span>
        <span class="tagline">Inteligencia de proveedores</span>
    </div>
    <?php foreach ($pages as $key => $p): ?>
        <a href="<?= $base . $p['url'] ?>" class="<?= $paginaActiva === $key ? 'active' : '' ?>">
            <?= htmlspecialchars($p['label']) ?>
        </a>
    <?php endforeach; ?>
</nav>
<div class="container">
<?php }

function layoutFoot(): void { ?>
</div>
</body>
</html>
<?php }

function badgeEvidencia(string $estado): string {
    $map = [
        'confirmado_cliente'        => ['confirmado',  'Confirmado por el cliente'],
        'declarado_profesional'     => ['declarado',   'Declarado por el profesional'],
        'corroborado_independiente' => ['corroborado', 'Corroborado por fuentes independientes'],
        'reportado_tercero'         => ['reportado',   'Reportado por tercero'],
        'sugerido_preverix'         => ['sugerido',    'Sugerido por PREVERIX'],
        'pendiente_conflicto'       => ['pendiente',   'Pendiente o en conflicto'],
        'validado_usuario'          => ['validado',    'Validado por el usuario'],
    ];
    [$cls, $label] = $map[$estado] ?? ['pendiente', $estado];
    return "<span class=\"badge badge-{$cls}\">" . htmlspecialchars($label) . "</span>";
}

function badgeVigencia(string $estado): string {
    $map = [
        'vigente_con_evidencia' => ['vigente',       'Vigente'],
        'vigencia_pendiente'    => ['vig-pendiente',  'Vigencia pendiente'],
        'historico'             => ['historico',      'Histórico'],
    ];
    [$cls, $label] = $map[$estado] ?? ['vig-pendiente', $estado];
    return "<span class=\"badge badge-{$cls}\">{$label}</span>";
}
