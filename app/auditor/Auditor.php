<?php
require_once __DIR__ . '/../models/Database.php';

class Auditor {
    private PDO $db;

    public function __construct(?PDO $db = null) {
        $this->db = $db ?? Database::getConnection();
    }

    public function auditar(?int $expedienteId = null): array {
        if ($expedienteId === null) {
            $expedienteId = (int)$this->db->query(
                'SELECT id FROM expedientes ORDER BY id LIMIT 1'
            )->fetchColumn();
        }

        if ($expedienteId <= 0) {
            throw new RuntimeException('No existe un expediente para auditar.');
        }

        $stmt = $this->db->prepare(
            'SELECT familia_funcional, nivel, aplica, consulta_es, consulta_en
             FROM celdas_matriz
             WHERE expediente_id = ?
             ORDER BY FIELD(familia_funcional, "compras_bienes", "contratos", "usuario_tecnico"),
                      FIELD(nivel, "gerencia", "jefatura", "profesional")'
        );
        $stmt->execute([$expedienteId]);
        $matriz = $stmt->fetchAll();

        $celdas = [];
        $vacios = [];

        foreach ($matriz as $celda) {
            $familia = $celda['familia_funcional'];
            $nivel = $celda['nivel'];
            $cargos = $this->obtenerCargos($familia, $nivel);
            $afirmaciones = $this->obtenerAfirmaciones($familia, $nivel);

            if ((int)$celda['aplica'] === 0) {
                $estado = 'no_aplica';
                $motivo = 'No aplica';
            } else {
                [$estado, $motivo] = $this->clasificar($afirmaciones);
            }

            $resultado = [
                'celda' => $familia . ' / ' . $nivel,
                'familia' => $familia,
                'nivel' => $nivel,
                'estado' => $estado,
                'motivo' => $motivo,
                'cargos' => count($cargos),
                'afirmaciones' => count($afirmaciones),
                'simulado' => $this->hayRegistroSimulado($cargos, $afirmaciones),
            ];

            if (in_array($estado, ['sin_evidencia', 'solo_sugerida', 'evidencia_parcial'], true)) {
                $resultado['tarea_correctiva'] = $this->crearTarea(
                    $familia,
                    $nivel,
                    $celda['consulta_es'],
                    $celda['consulta_en']
                );
                $vacios[] = [
                    'celda' => $resultado['celda'],
                    'familia' => $familia,
                    'nivel' => $nivel,
                    'estado' => $estado,
                    'motivo' => $motivo,
                    'tarea_correctiva' => $resultado['tarea_correctiva'],
                ];
            }

            $celdas[] = $resultado;
        }

        $sinVacios = count($vacios) === 0;
        return [
            'expediente_id' => $expedienteId,
            'cobertura_total' => false,
            'celdas' => $celdas,
            'vacios' => $vacios,
            'sin_vacios' => $sinVacios,
            'mensaje_cierre' => self::mensajeCierre($sinVacios),
        ];
    }

    public static function mensajeCierre(bool $sinVacios): ?string {
        return $sinVacios
            ? 'Sin vacíos detectados en las fuentes registradas; esto no prueba que no existan otros cargos'
            : null;
    }

    private function obtenerCargos(string $familia, string $nivel): array {
        $stmt = $this->db->prepare(
            'SELECT c.id, c.titulo_original, c.traduccion,
                    p.es_simulada AS titular_simulado
             FROM cargos c
             LEFT JOIN (
                 SELECT cargo_id, persona_id
                 FROM vinculos
                 WHERE es_historico = 0
                 GROUP BY cargo_id
             ) v ON v.cargo_id = c.id
             LEFT JOIN personas p ON p.id = v.persona_id
             WHERE c.familia_funcional = ? AND c.nivel = ?
             ORDER BY c.id'
        );
        $stmt->execute([$familia, $nivel]);
        return $stmt->fetchAll();
    }

    private function obtenerAfirmaciones(string $familia, string $nivel): array {
        $stmt = $this->db->prepare(
            'SELECT a.id, a.sujeto, a.atributo, a.valor,
                    a.estado_evidencia, a.estado_vigencia,
                    f.es_simulada AS fuente_simulada
             FROM afirmaciones a
             JOIN fuentes f ON f.id = a.fuente_id
             WHERE a.es_historico = 0
               AND a.estado_vigencia <> "historico"
               AND EXISTS (
                   SELECT 1
                   FROM cargos c
                   LEFT JOIN (
                       SELECT cargo_id, persona_id
                       FROM vinculos
                       WHERE es_historico = 0
                       GROUP BY cargo_id
                   ) v ON v.cargo_id = c.id
                   LEFT JOIN personas p ON p.id = v.persona_id
                   WHERE c.familia_funcional = ?
                     AND c.nivel = ?
                     AND (
                         a.sujeto = c.titulo_original
                         OR a.sujeto = p.codigo_persona
                         OR a.sujeto LIKE CONCAT("%", c.titulo_original, "%")
                     )
               )
             ORDER BY a.id'
        );
        $stmt->execute([$familia, $nivel]);
        return $stmt->fetchAll();
    }

    private function clasificar(array $afirmaciones): array {
        if (!$afirmaciones) {
            return ['sin_evidencia', 'Sin evidencia'];
        }

        $soloSugerida = true;
        foreach ($afirmaciones as $afirmacion) {
            $estado = $afirmacion['estado_evidencia'];
            if (!in_array($estado, ['sugerido_preverix', 'pendiente_conflicto'], true)) {
                $soloSugerida = false;
            }
            if (
                in_array($estado, ['confirmado_cliente', 'corroborado_independiente'], true)
                && $afirmacion['estado_vigencia'] === 'vigente_con_evidencia'
            ) {
                return ['con_evidencia_cliente', 'Con evidencia del cliente'];
            }
        }

        if ($soloSugerida) {
            return ['solo_sugerida', 'Solo sugerida'];
        }

        return ['evidencia_parcial', 'Evidencia parcial'];
    }

    private function crearTarea(
        string $familia,
        string $nivel,
        ?string $consultaEs,
        ?string $consultaEn
    ): string {
        $consultas = array_filter([$consultaEs, $consultaEn]);
        if ($consultas) {
            return 'Investigar con las consultas previstas en la matriz: '
                . implode(' | ', $consultas)
                . '. Confirmar el canal oficial en el portal de proveedores.';
        }
        return 'Buscar evidencia oficial para la celda '
            . $familia . ' / ' . $nivel
            . ' y confirmar el canal oficial en el portal de proveedores.';
    }

    private function hayRegistroSimulado(array $cargos, array $afirmaciones): bool {
        foreach ($cargos as $cargo) {
            if ((int)($cargo['titular_simulado'] ?? 0) === 1) {
                return true;
            }
        }
        foreach ($afirmaciones as $afirmacion) {
            if ((int)($afirmacion['fuente_simulada'] ?? 0) === 1) {
                return true;
            }
        }
        return false;
    }
}
