<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../auditor/Auditor.php';

try {
    $resultado = (new Auditor())->auditar();
    echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'mensaje' => 'Error al ejecutar el auditor: ' . $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
}
