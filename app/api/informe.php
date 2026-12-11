<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../models/Expediente.php';
require_once __DIR__ . '/../models/Informe.php';

try {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'mensaje' => 'JSON inválido.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $texto = trim((string)($input['texto'] ?? $input['resumen'] ?? ''));
    if ($texto === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'mensaje' => 'El texto del informe es obligatorio.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if (mb_strlen($texto) > 1000) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'mensaje' => 'El informe no puede superar 1000 caracteres.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $expediente = (new Expediente())->obtener();
    if (!$expediente) {
        http_response_code(409);
        echo json_encode(['ok' => false, 'mensaje' => 'No existe expediente activo.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $id = (new Informe())->guardar((int)$expediente['id'], $texto);
    echo json_encode([
        'ok' => true,
        'id' => $id,
        'texto' => $texto,
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'mensaje' => 'Error al guardar el informe: ' . $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
}
