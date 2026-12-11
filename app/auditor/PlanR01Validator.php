<?php
require_once __DIR__ . '/../models/Database.php';

class PlanR01Validator {
    private PDO $db;

    public function __construct(?PDO $db = null) {
        $this->db = $db ?? Database::getConnection();
    }

    public function validar(array $data): array {
        $errores = [];
        $plan = $data['plan_r01'] ?? null;

        if (!is_array($plan) || count($plan) < 5 || count($plan) > 8) {
            $errores[] = 'plan_r01 debe tener entre 5 y 8 pasos.';
        }

        if (!is_array($data['vacios_que_limitan_el_plan'] ?? null)) {
            $errores[] = 'vacios_que_limitan_el_plan debe ser una lista.';
        }

        if (($data['advertencia'] ?? null) !== 'El plan no garantiza una solicitud de cotización.') {
            $errores[] = 'La advertencia obligatoria no coincide.';
        }

        if (!is_array($plan)) {
            return ['ok' => false, 'errores' => $errores];
        }

        $campos = [
            'paso', 'accion', 'cargo_o_canal', 'pertinencia', 'confianza',
            'afirmaciones_citadas', 'es_verificacion', 'simulado',
        ];
        $acciones = [];

        foreach ($plan as $indice => $paso) {
            $numero = $indice + 1;
            if (!is_array($paso)) {
                $errores[] = "El paso {$numero} no es un objeto.";
                continue;
            }

            foreach ($campos as $campo) {
                if (!array_key_exists($campo, $paso)) {
                    $errores[] = "El paso {$numero} no tiene {$campo}.";
                }
            }

            if (($paso['paso'] ?? null) !== $numero) {
                $errores[] = "El paso {$numero} no está numerado de forma secuencial.";
            }
            if (!is_string($paso['accion'] ?? null) || trim($paso['accion'] ?? '') === '') {
                $errores[] = "El paso {$numero} no tiene acción.";
            } else {
                $acciones[] = mb_strtolower($paso['accion']);
            }

            if (!is_string($paso['cargo_o_canal'] ?? null) || trim($paso['cargo_o_canal'] ?? '') === '') {
                $errores[] = "El paso {$numero} no tiene cargo_o_canal.";
            } elseif (str_starts_with($paso['cargo_o_canal'], 'CARGO-')) {
                $id = (int)substr($paso['cargo_o_canal'], 6);
                if ($id <= 0 || !$this->existeCargo($id)) {
                    $errores[] = "El paso {$numero} cita un cargo inexistente.";
                }
            }

            if (!in_array($paso['pertinencia'] ?? null, ['alta', 'media', 'baja'], true)) {
                $errores[] = "El paso {$numero} tiene pertinencia inválida.";
            }
            if (!is_string($paso['confianza'] ?? null)) {
                $errores[] = "El paso {$numero} no tiene confianza.";
            }
            if (!is_bool($paso['es_verificacion'] ?? null)) {
                $errores[] = "El paso {$numero} no tiene es_verificacion booleano.";
            }
            if (!is_bool($paso['simulado'] ?? null)) {
                $errores[] = "El paso {$numero} no tiene simulado booleano.";
            }

            $citas = $paso['afirmaciones_citadas'] ?? [];
            if (!is_array($citas) || !$citas) {
                $errores[] = "El paso {$numero} no tiene citas.";
                continue;
            }

            $estadoCita = null;
            $haySimulado = false;
            foreach ($citas as $cita) {
                if (!is_string($cita) || !preg_match('/^AF-(\d+)$/', $cita, $match)) {
                    $errores[] = "El paso {$numero} tiene una cita inválida.";
                    continue;
                }
                $afirmacion = $this->obtenerAfirmacion((int)$match[1]);
                if (!$afirmacion) {
                    $errores[] = "El paso {$numero} cita una afirmación inexistente.";
                    continue;
                }
                if ($estadoCita === null) {
                    $estadoCita = $afirmacion['estado_evidencia'];
                } elseif ($estadoCita !== $afirmacion['estado_evidencia']) {
                    $errores[] = "El paso {$numero} mezcla estados de evidencia en sus citas.";
                }
                $haySimulado = $haySimulado || (int)$afirmacion['fuente_simulada'] === 1;
            }

            if ($estadoCita !== null && ($paso['confianza'] ?? null) !== $estadoCita) {
                $errores[] = "El paso {$numero} mezcla pertinencia y confianza o no coincide con la cita.";
            }

            $esVerificacion = in_array(
                $paso['confianza'] ?? null,
                ['sugerido_preverix', 'pendiente_conflicto'],
                true
            );
            if (($paso['es_verificacion'] ?? null) !== $esVerificacion) {
                $errores[] = "El paso {$numero} debe marcarse como verificación según su confianza.";
            }

            if (($paso['simulado'] ?? null) !== $haySimulado) {
                $errores[] = "El paso {$numero} no marca correctamente el registro simulado.";
            }
        }

        $textoAcciones = implode(' ', $acciones);
        $hitos = [
            'registro' => '/registr|inscri/',
            'categoria' => '/categor/',
            'interlocutor' => '/interlocutor/',
            'presentacion' => '/present/',
            'evaluacion' => '/evalu/',
            'cotizacion' => '/cotiz|rfq/',
        ];
        foreach ($hitos as $hito => $patron) {
            if (!preg_match($patron, $textoAcciones)) {
                $errores[] = "El plan no cubre el hito R01 {$hito}.";
            }
        }

        return ['ok' => !$errores, 'errores' => $errores];
    }

    private function existeCargo(int $id): bool {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM cargos WHERE id = ?');
        $stmt->execute([$id]);
        return (int)$stmt->fetchColumn() > 0;
    }

    private function obtenerAfirmacion(int $id): array|false {
        $stmt = $this->db->prepare(
            'SELECT a.estado_evidencia, f.es_simulada AS fuente_simulada
             FROM afirmaciones a
             JOIN fuentes f ON f.id = a.fuente_id
             WHERE a.id = ? AND a.es_historico = 0'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
