<?php
require_once __DIR__ . '/Database.php';

class Informe {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function guardar(int $expedienteId, string $texto): int {
        $stmt = $this->db->prepare(
            'INSERT INTO informes (expediente_id, texto) VALUES (?, ?)'
        );
        $stmt->execute([$expedienteId, $texto]);
        return (int)$this->db->lastInsertId();
    }

    public function listar(int $expedienteId): array {
        $stmt = $this->db->prepare(
            'SELECT id, texto, creado_en
             FROM informes
             WHERE expediente_id = ?
             ORDER BY creado_en DESC, id DESC'
        );
        $stmt->execute([$expedienteId]);
        return $stmt->fetchAll();
    }
}
