<?php
require_once __DIR__ . '/Database.php';

class Accion {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function guardarPlanR01(int $expedienteId, array $plan): array {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO acciones
                    (expediente_id, cargo_id, descripcion, canal, responsable, estado)
                 VALUES (?, ?, ?, ?, ?, "pendiente")'
            );

            foreach ($plan as $paso) {
                $cargoId = null;
                if (preg_match('/^CARGO-(\d+)$/', $paso['cargo_o_canal'], $match)) {
                    $cargoId = (int)$match[1];
                }
                $stmt->execute([
                    $expedienteId,
                    $cargoId,
                    $paso['accion'],
                    $paso['cargo_o_canal'],
                    'Ejecutivo comercial',
                ]);
            }

            $this->db->commit();
            return ['ok' => true, 'guardadas' => count($plan)];
        } catch (Throwable $e) {
            $this->db->rollBack();
            return ['ok' => false, 'mensaje' => $e->getMessage()];
        }
    }
}
