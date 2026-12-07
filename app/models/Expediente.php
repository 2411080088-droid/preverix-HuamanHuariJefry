<?php
require_once __DIR__ . '/Database.php';

class Expediente {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function obtener(): array|false {
        return $this->db->query(
            'SELECT e.*, o.razon_social, o.nombre_comercial, o.dominio_oficial
             FROM expedientes e
             JOIN organizaciones o ON o.id = e.organizacion_id
             LIMIT 1'
        )->fetch();
    }

    public function crear(array $d): int {
        $sql = 'INSERT INTO expedientes
                    (organizacion_id, oferta_proveedor, ruta_activa, hito_exito,
                     profundidad, modo_operacion, formato_reporte)
                VALUES (?,?,?,?,?,?,?)';
        $this->db->prepare($sql)->execute([
            $d['organizacion_id'], $d['oferta_proveedor'],
            $d['ruta_activa'],     $d['hito_exito'],
            $d['profundidad'],     $d['modo_operacion'],
            $d['formato_reporte'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function actualizar(int $id, array $d): void {
        $sql = 'UPDATE expedientes SET
                    oferta_proveedor=?, ruta_activa=?, hito_exito=?,
                    profundidad=?, modo_operacion=?, formato_reporte=?
                WHERE id=?';
        $this->db->prepare($sql)->execute([
            $d['oferta_proveedor'], $d['ruta_activa'], $d['hito_exito'],
            $d['profundidad'],      $d['modo_operacion'], $d['formato_reporte'],
            $id,
        ]);
    }

    public function listarOrganizaciones(): array {
        return $this->db->query('SELECT id, nombre_comercial FROM organizaciones ORDER BY nombre_comercial')->fetchAll();
    }
}
