<?php
require_once __DIR__ . '/Database.php';

class Cargo {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar(array $filtros = []): array {
        $where = ['1=1'];
        $params = [];
        if (!empty($filtros['familia'])) {
            $where[] = 'c.familia_funcional = :familia';
            $params[':familia'] = $filtros['familia'];
        }
        if (!empty($filtros['nivel'])) {
            $where[] = 'c.nivel = :nivel';
            $params[':nivel'] = $filtros['nivel'];
        }
        $sql = 'SELECT c.*,
                       o.nombre_comercial AS organizacion,
                       p.nombre_ficticio  AS titular,
                       p.codigo_persona   AS codigo_titular,
                       p.es_simulada      AS titular_simulado
                FROM cargos c
                JOIN organizaciones o ON o.id = c.organizacion_id
                LEFT JOIN (
                    SELECT cargo_id, persona_id
                    FROM vinculos
                    WHERE es_historico = 0
                    GROUP BY cargo_id
                ) v ON v.cargo_id = c.id
                LEFT JOIN personas p ON p.id = v.persona_id
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY c.familia_funcional, c.nivel';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function obtener(int $id): array|false {
        $stmt = $this->db->prepare(
            'SELECT c.*, o.nombre_comercial AS organizacion
             FROM cargos c
             JOIN organizaciones o ON o.id = c.organizacion_id
             WHERE c.id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function afirmaciones(int $cargoId): array {
        $cargo = $this->obtener($cargoId);
        if (!$cargo) return [];
        // Busca por sujeto usando tanto el titulo como el id de cargo para mayor cobertura
        $stmt = $this->db->prepare(
            '            SELECT a.*, f.enlace_o_documento, f.fecha_dato, f.fecha_consulta,
                   f.es_simulada AS fuente_simulada
             FROM afirmaciones a
             JOIN fuentes f ON f.id = a.fuente_id
             WHERE a.es_historico = 0
               AND (a.sujeto = ? OR a.sujeto = ? OR a.sujeto LIKE ?)
             ORDER BY a.atributo'
        );
        $stmt->execute([
            $cargo['titulo_original'],
            'cargo_' . $cargoId,
            '%' . $cargo['titulo_original'] . '%'
        ]);
        return $stmt->fetchAll();
    }
}
