<?php
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../auditor/Auditor.php';
require_once __DIR__ . '/../auditor/PlanR01Validator.php';

class Estratega {
    private PDO $db;
    private string $apiKey;
    private string $modelo;
    private string $apiUrl;

    public function __construct(?PDO $db = null) {
        $this->db = $db ?? Database::getReadOnlyConnection();
        $this->apiKey = $this->leerEnv('GEMINI_API_KEY');
        $this->modelo = $this->leerEnv('GEMINI_MODEL') ?: 'gemini-3.5-flash-lite';
        $this->apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/'
            . $this->modelo . ':generateContent';
    }

    public function preguntar(string $pregunta): array {
        $pregunta = trim($pregunta);
        if ($pregunta === '') {
            return ['ok' => false, 'mensaje' => 'La pregunta es obligatoria.', 'llamadas' => []];
        }
        if ($this->apiKey === '') {
            return [
                'ok' => false,
                'mensaje' => 'Falta GEMINI_API_KEY en .env.',
                'llamadas' => [],
            ];
        }

        $prompt = $this->leerPrompt();
        $contents = [
            [
                'role' => 'user',
                'parts' => [['text' => $prompt . "\n\nPregunta del usuario:\n" . $pregunta]],
            ],
        ];
        $llamadas = [];
        $reintentosValidacion = 0;

        for ($intento = 0; $intento < 20; $intento++) {
            $respuesta = $this->llamarGemini($contents);
            if (!$respuesta['ok']) {
                return [
                    'ok' => false,
                    'mensaje' => $respuesta['mensaje'],
                    'llamadas' => $llamadas,
                ];
            }

            $parts = $respuesta['parts'];
            $functionCalls = [];
            $textParts = [];
            foreach ($parts as $part) {
                if (isset($part['functionCall'])) {
                    $functionCalls[] = $part['functionCall'];
                } elseif (isset($part['text'])) {
                    $textParts[] = $part['text'];
                }
            }

            if ($functionCalls) {
                $contents[] = [
                    'role' => 'model',
                    'parts' => $this->normalizarPartesModelo($parts),
                ];
                $responses = [];
                foreach ($functionCalls as $functionCall) {
                    $nombre = (string)($functionCall['name'] ?? '');
                    $argumentos = $functionCall['args'] ?? [];
                    if (!is_array($argumentos)) {
                        $argumentos = [];
                    }
                    $llamadas[] = [
                        'herramienta' => $nombre,
                        'argumentos' => $argumentos,
                    ];
                    try {
                        $resultado = $this->ejecutarHerramienta($nombre, $argumentos);
                    } catch (Throwable $e) {
                        $resultado = ['error' => $e->getMessage()];
                    }
                    $responses[] = [
                        'functionResponse' => [
                            'name' => $nombre,
                            'response' => ['result' => $resultado],
                        ],
                    ];
                }
                $contents[] = ['role' => 'user', 'parts' => $responses];
                continue;
            }

            $texto = trim(implode("\n", $textParts));
            if ($texto === '') {
                return [
                    'ok' => false,
                    'mensaje' => 'Gemini no devolvió texto final.',
                    'llamadas' => $llamadas,
                ];
            }

            $data = $this->extraerJson($texto);
            if ($data === null) {
                return [
                    'ok' => false,
                    'mensaje' => 'Gemini devolvió JSON inválido.',
                    'llamadas' => $llamadas,
                ];
            }

            $data = $this->normalizarPlan($data);
            $validacion = (new PlanR01Validator($this->db))->validar($data);
            if (!$validacion['ok']) {
                if ($reintentosValidacion === 0) {
                    $contents[] = ['role' => 'model', 'parts' => $parts];
                    $contents[] = [
                        'role' => 'user',
                        'parts' => [[
                            'text' => 'La validación de código rechazó el plan: '
                                . implode(' ', $validacion['errores'])
                                . '. Corrige el JSON completo y vuelve a enviarlo.',
                        ]],
                    ];
                    $reintentosValidacion++;
                    continue;
                }
                return [
                    'ok' => false,
                    'mensaje' => 'La propuesta fue rechazada por la validación de código.',
                    'errores' => $validacion['errores'],
                    'llamadas' => $llamadas,
                ];
            }

            return [
                'ok' => true,
                'data' => $data,
                'llamadas' => $llamadas,
            ];
        }

        return [
            'ok' => false,
            'mensaje' => 'Gemini excedió el límite de llamadas a herramientas.',
            'llamadas' => $llamadas,
        ];
    }

    private function llamarGemini(array $contents): array {
        $body = json_encode([
            'contents' => $contents,
            'tools' => [
                ['functionDeclarations' => $this->declaracionesHerramientas()],
            ],
            'generationConfig' => [
                'temperature' => 0.2,
                'responseMimeType' => 'application/json',
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        $ch = curl_init($this->apiUrl . '?key=' . urlencode($this->apiKey));
        if ($ch === false) {
            throw new RuntimeException('No se pudo iniciar curl.');
        }
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT => 45,
        ]);
        $respuesta = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error !== '') {
            return ['ok' => false, 'mensaje' => 'Error de conexión con Gemini: ' . $error];
        }
        if ($httpCode < 200 || $httpCode >= 300) {
            return [
                'ok' => false,
                'mensaje' => 'Gemini devolvió HTTP ' . $httpCode . ': ' . substr((string)$respuesta, 0, 300),
            ];
        }

        try {
            $decoded = json_decode((string)$respuesta, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            return ['ok' => false, 'mensaje' => 'Gemini devolvió JSON inválido.'];
        }

        $parts = $decoded['candidates'][0]['content']['parts'] ?? null;
        if (!is_array($parts)) {
            $detalle = $decoded['error']['message'] ?? 'Respuesta sin contenido';
            return ['ok' => false, 'mensaje' => 'Gemini no devolvió partes válidas: ' . $detalle];
        }
        return ['ok' => true, 'parts' => $parts];
    }

    private function ejecutarHerramienta(string $nombre, array $args): array {
        return match ($nombre) {
            'buscar_cargos' => $this->buscarCargos(
                (string)($args['familia'] ?? ''),
                (string)($args['nivel'] ?? ''),
                (bool)($args['solo_sin_titular'] ?? false)
            ),
            'ver_afirmaciones' => $this->verAfirmaciones((string)($args['codigo'] ?? '')),
            'ver_vacios' => (new Auditor($this->db))->auditar(),
            'ver_expediente' => $this->verExpediente(),
            default => throw new InvalidArgumentException('Herramienta desconocida: ' . $nombre),
        };
    }

    private function normalizarPartesModelo(array $parts): array {
        foreach ($parts as &$part) {
            if (!isset($part['functionCall'])) {
                continue;
            }
            $functionCall = $part['functionCall'];
            $args = $functionCall['args'] ?? [];
            if (!is_array($args) || $args === []) {
                $functionCall['args'] = new stdClass();
            } else {
                $functionCall['args'] = $args;
            }
            $part['functionCall'] = $functionCall;
        }
        unset($part);
        return $parts;
    }

    private function normalizarPlan(array $data): array {
        if (!isset($data['plan_r01']) || !is_array($data['plan_r01'])) {
            return $data;
        }
        foreach ($data['plan_r01'] as &$paso) {
            if (!is_array($paso) || !array_key_exists('es_verificacion', $paso)) {
                continue;
            }
            $paso['es_verificacion'] = in_array(
                $paso['confianza'] ?? null,
                ['sugerido_preverix', 'pendiente_conflicto'],
                true
            );
        }
        unset($paso);
        return $data;
    }

    private function buscarCargos(string $familia, string $nivel, bool $soloSinTitular): array {
        $familias = ['compras_bienes', 'contratos', 'usuario_tecnico'];
        $niveles = ['gerencia', 'jefatura', 'profesional'];
        if ($familia !== '' && !in_array($familia, $familias, true)) {
            throw new InvalidArgumentException('Familia inválida.');
        }
        if ($nivel !== '' && !in_array($nivel, $niveles, true)) {
            throw new InvalidArgumentException('Nivel inválido.');
        }

        $where = ['1=1'];
        $params = [];
        if ($familia !== '') {
            $where[] = 'c.familia_funcional = ?';
            $params[] = $familia;
        }
        if ($nivel !== '') {
            $where[] = 'c.nivel = ?';
            $params[] = $nivel;
        }

        $stmt = $this->db->prepare(
            'SELECT c.id, c.titulo_original, c.idioma_original, c.traduccion,
                    c.familia_funcional, c.nivel,
                    p.nombre_ficticio AS titular, p.codigo_persona,
                    p.es_simulada AS titular_simulado
             FROM cargos c
             LEFT JOIN (
                 SELECT cargo_id, persona_id FROM vinculos
                 WHERE es_historico = 0 GROUP BY cargo_id
             ) v ON v.cargo_id = c.id
             LEFT JOIN personas p ON p.id = v.persona_id
             WHERE ' . implode(' AND ', $where) . '
             ORDER BY c.familia_funcional, c.nivel, c.id'
        );
        $stmt->execute($params);
        $cargos = $stmt->fetchAll();
        foreach ($cargos as &$cargo) {
            $cargo['codigo'] = 'CARGO-' . $cargo['id'];
            $cargo['estado'] = $cargo['titular'] ? 'con_titular' : 'sin_titular';
        }
        unset($cargo);
        if ($soloSinTitular) {
            $cargos = array_values(array_filter(
                $cargos,
                fn(array $cargo): bool => empty($cargo['titular'])
            ));
        }
        return $cargos;
    }

    private function verAfirmaciones(string $codigo): array {
        $codigo = trim($codigo);
        $sujetos = [$codigo];
        if (preg_match('/^CARGO-(\d+)$/', $codigo, $match)) {
            $stmt = $this->db->prepare(
                'SELECT c.titulo_original, p.codigo_persona
                 FROM cargos c
                 LEFT JOIN (
                     SELECT cargo_id, persona_id FROM vinculos
                     WHERE es_historico = 0 GROUP BY cargo_id
                 ) v ON v.cargo_id = c.id
                 LEFT JOIN personas p ON p.id = v.persona_id
                 WHERE c.id = ?'
            );
            $stmt->execute([(int)$match[1]]);
            $cargo = $stmt->fetch();
            if ($cargo) {
                $sujetos = [$cargo['titulo_original'], $cargo['codigo_persona']];
            }
        }

        $where = [];
        $params = [];
        foreach ($sujetos as $sujeto) {
            if ($sujeto !== null && $sujeto !== '') {
                $where[] = '(a.sujeto = ? OR a.sujeto LIKE ?)';
                $params[] = $sujeto;
                $params[] = '%' . $sujeto . '%';
            }
        }
        if (!$where) {
            return [];
        }

        $stmt = $this->db->prepare(
            'SELECT a.id, a.sujeto, a.atributo, a.valor,
                    a.estado_evidencia, a.estado_vigencia, a.version,
                    f.enlace_o_documento, f.fecha_dato, f.fecha_consulta,
                    f.tipo_fuente, f.es_simulada AS fuente_simulada
             FROM afirmaciones a
             JOIN fuentes f ON f.id = a.fuente_id
             WHERE a.es_historico = 0
               AND a.estado_vigencia <> \'historico\'
               AND (' . implode(' OR ', $where) . ')
             ORDER BY a.atributo'
        );
        $stmt->execute($params);
        $afirmaciones = $stmt->fetchAll();
        foreach ($afirmaciones as &$afirmacion) {
            $afirmacion['codigo'] = 'AF-' . $afirmacion['id'];
        }
        unset($afirmacion);
        return $afirmaciones;
    }

    private function verExpediente(): array {
        $stmt = $this->db->query(
            'SELECT e.id, e.oferta_proveedor, e.ruta_activa, e.hito_exito,
                    e.profundidad, e.modo_operacion, e.formato_reporte,
                    o.nombre_comercial, o.dominio_oficial
             FROM expedientes e
             JOIN organizaciones o ON o.id = e.organizacion_id
             ORDER BY e.id LIMIT 1'
        );
        $expediente = $stmt->fetch();
        if (!$expediente) {
            return ['error' => 'No existe expediente'];
        }

        $stmt = $this->db->prepare(
            'SELECT id, descripcion, canal, responsable, fecha_prevista, estado
             FROM acciones WHERE expediente_id = ? ORDER BY id LIMIT 6'
        );
        $stmt->execute([(int)$expediente['id']]);
        $expediente['acciones_r01'] = $stmt->fetchAll();
        return $expediente;
    }

    private function declaracionesHerramientas(): array {
        return [
            [
                'name' => 'buscar_cargos',
                'description' => 'Busca cargos por familia, nivel y titularidad.',
                'parameters' => [
                    'type' => 'object',
                    'properties' => [
                        'familia' => [
                            'type' => 'string',
                            'enum' => ['compras_bienes', 'contratos', 'usuario_tecnico'],
                        ],
                        'nivel' => [
                            'type' => 'string',
                            'enum' => ['gerencia', 'jefatura', 'profesional'],
                        ],
                        'solo_sin_titular' => ['type' => 'boolean'],
                    ],
                ],
            ],
            [
                'name' => 'ver_afirmaciones',
                'description' => 'Devuelve afirmaciones vigentes de un cargo o persona.',
                'parameters' => [
                    'type' => 'object',
                    'properties' => [
                        'codigo' => ['type' => 'string'],
                    ],
                    'required' => ['codigo'],
                ],
            ],
            [
                'name' => 'ver_vacios',
                'description' => 'Devuelve el resultado determinista del auditor de vacíos.',
                'parameters' => ['type' => 'object', 'properties' => new stdClass()],
            ],
            [
                'name' => 'ver_expediente',
                'description' => 'Devuelve la ficha del caso y las acciones R01.',
                'parameters' => ['type' => 'object', 'properties' => new stdClass()],
            ],
        ];
    }

    private function extraerJson(string $texto): ?array {
        $texto = trim($texto);
        $texto = preg_replace('/^```(?:json)?\s*/i', '', $texto) ?? $texto;
        $texto = preg_replace('/\s*```$/', '', $texto) ?? $texto;
        try {
            $data = json_decode($texto, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return null;
        }
        return is_array($data) ? $data : null;
    }

    private function leerPrompt(): string {
        $ruta = __DIR__ . '/../../prompts/estratega_v1.md';
        if (!is_file($ruta)) {
            throw new RuntimeException('No existe prompts/estratega_v1.md.');
        }
        $prompt = file_get_contents($ruta);
        if ($prompt === false) {
            throw new RuntimeException('No se pudo leer prompts/estratega_v1.md.');
        }
        return $prompt;
    }

    private function leerEnv(string $clave): string {
        $env = __DIR__ . '/../../.env';
        if (is_file($env)) {
            foreach (file($env, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linea) {
                $linea = trim($linea);
                if ($linea === '' || str_starts_with($linea, '#')) {
                    continue;
                }
                [$nombre, $valor] = array_pad(explode('=', $linea, 2), 2, '');
                if (trim($nombre) === $clave) {
                    return trim($valor);
                }
            }
        }
        return getenv($clave) ?: '';
    }
}
