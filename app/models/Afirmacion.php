<?php
require_once __DIR__ . '/Database.php';

class Afirmacion {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // INV-1: rechaza si no hay fuente_id
    public function crear(array $datos): array {
        $fuenteId = filter_var(
            $datos['fuente_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        if ($fuenteId === false) {
            $this->registrarError('INV-1', 'Afirmacion rechazada: fuente_id ausente', json_encode($datos));
            return ['ok' => false, 'mensaje' => 'Afirmacion rechazada: fuente_id es obligatorio.'];
        }
        $sql = 'INSERT INTO afirmaciones
                    (fuente_id, sujeto, atributo, valor, texto_literal,
                     estado_evidencia, estado_vigencia, version, es_historico)
                VALUES (:fuente_id,:sujeto,:atributo,:valor,:texto_literal,
                        :estado_evidencia,:estado_vigencia,1,0)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':fuente_id'        => $fuenteId,
            ':sujeto'           => $datos['sujeto'],
            ':atributo'         => $datos['atributo'],
            ':valor'            => $datos['valor'],
            ':texto_literal'    => $datos['texto_literal'] ?? null,
            ':estado_evidencia' => $datos['estado_evidencia'] ?? 'pendiente_conflicto',
            ':estado_vigencia'  => $datos['estado_vigencia']  ?? 'vigencia_pendiente',
        ]);
        return ['ok' => true, 'id' => $this->db->lastInsertId()];
    }

    // INV-6: corregir crea nueva version, marca anterior como historico
    public function corregir(int $id, array $datos): array {
        // Leer ANTES de modificar
        $original = $this->db->prepare('SELECT * FROM afirmaciones WHERE id=? AND es_historico=0');
        $original->execute([$id]);
        $fila = $original->fetch();

        if (!$fila) {
            return ['ok' => false, 'mensaje' => 'Afirmación no encontrada o ya es histórica.'];
        }

        $this->db->beginTransaction();
        try {
            $this->db->prepare('UPDATE afirmaciones SET es_historico=1 WHERE id=?')
                     ->execute([$id]);

            $sql = 'INSERT INTO afirmaciones
                        (fuente_id, sujeto, atributo, valor, texto_literal,
                         estado_evidencia, estado_vigencia, version, es_historico)
                    VALUES (:fuente_id,:sujeto,:atributo,:valor,:texto_literal,
                            :estado_evidencia,:estado_vigencia,:version,0)';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':fuente_id'        => $datos['fuente_id']        ?? $fila['fuente_id'],
                ':sujeto'           => $datos['sujeto']           ?? $fila['sujeto'],
                ':atributo'         => $datos['atributo']         ?? $fila['atributo'],
                ':valor'            => $datos['valor']            ?? $fila['valor'],
                ':texto_literal'    => $datos['texto_literal']    ?? $fila['texto_literal'],
                ':estado_evidencia' => $datos['estado_evidencia'] ?? $fila['estado_evidencia'],
                ':estado_vigencia'  => $datos['estado_vigencia']  ?? $fila['estado_vigencia'],
                ':version'          => $fila['version'] + 1,
            ]);
            $nuevoId = $this->db->lastInsertId();
            $this->db->commit();
            return ['ok' => true, 'nuevo_id' => $nuevoId];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['ok' => false, 'mensaje' => $e->getMessage()];
        }
    }

    public function listarVigentes(): array {
        return $this->db->query(
            'SELECT a.*, f.enlace_o_documento, f.fecha_consulta, f.fecha_dato
             FROM afirmaciones a
             JOIN fuentes f ON f.id = a.fuente_id
             WHERE a.es_historico = 0
             ORDER BY a.sujeto, a.atributo'
        )->fetchAll();
    }

    public function listarHistorial(string $sujeto, string $atributo): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM afirmaciones
             WHERE sujeto=? AND atributo=?
             ORDER BY version ASC, id ASC'
        );
        $stmt->execute([$sujeto, $atributo]);
        return $stmt->fetchAll();
    }

    public function obtener(int $id): array|false {
        $stmt = $this->db->prepare('SELECT * FROM afirmaciones WHERE id=?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    private function registrarError(string $tipo, string $mensaje, string $contexto = ''): void {
        $this->db->prepare(
            'INSERT INTO bitacora_errores (tipo, mensaje, contexto) VALUES (?,?,?)'
        )->execute([$tipo, $mensaje, $contexto]);
    }
}
