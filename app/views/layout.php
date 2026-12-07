<?php
// Cabecera HTML reutilizable
function layoutHead(string $titulo): void { ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo) ?> — PREVERIX</title>
    <link rel="stylesheet" href="/preverix/app/css/estilos.css">
</head>
<body>
<nav>
    <span class="brand">PREVERIX</span>
    <a href="/preverix/index.php">Ficha</a>
    <a href="/preverix/directorio.php">Directorio</a>
    <a href="/preverix/evidencia.php">Evidencias</a>
    <a href="/preverix/afirmacion.php">Registrar / Corregir</a>
</nav>
<div class="container">
<?php }

function layoutFoot(): void { ?>
</div>
</body>
</html>
<?php }

// Helper: badge de estado evidencia
function badgeEvidencia(string $estado): string {
    $map = [
        'confirmado_cliente'       => ['confirmado',  'Confirmado por el cliente'],
        'declarado_profesional'    => ['declarado',   'Declarado por el profesional'],
        'corroborado_independiente'=> ['corroborado', 'Corroborado por fuentes independientes'],
        'reportado_tercero'        => ['reportado',   'Reportado por tercero'],
        'sugerido_preverix'        => ['sugerido',    'Sugerido por PREVERIX'],
        'pendiente_conflicto'      => ['pendiente',   'Pendiente o en conflicto'],
        'validado_usuario'         => ['validado',    'Validado por el usuario'],
    ];
    [$cls, $label] = $map[$estado] ?? ['pendiente', $estado];
    return "<span class=\"badge badge-{$cls}\">{$label}</span>";
}

// Helper: badge de vigencia
function badgeVigencia(string $estado): string {
    $map = [
        'vigente_con_evidencia' => ['vigente',       'Vigente'],
        'vigencia_pendiente'    => ['vig-pendiente',  'Vigencia pendiente'],
        'historico'             => ['historico',      'Histórico'],
    ];
    [$cls, $label] = $map[$estado] ?? ['vig-pendiente', $estado];
    return "<span class=\"badge badge-{$cls}\">{$label}</span>";
}
