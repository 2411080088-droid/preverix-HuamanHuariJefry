-- migration_dia4.sql
-- Enmiendas al modelo de datos para el Día 4

USE preverix_db;

-- 1. Agregar tipo_fuente a la tabla fuentes
ALTER TABLE fuentes
    ADD COLUMN tipo_fuente ENUM('oficial_cliente','declaracion_profesional','tercero')
    NOT NULL DEFAULT 'tercero' AFTER es_simulada;

-- 2. Tabla de descartes del extractor (VR-8)
CREATE TABLE IF NOT EXISTS descartes_extractor (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    fuente_id       INT          NOT NULL,
    sujeto          VARCHAR(200)          DEFAULT NULL,
    atributo        VARCHAR(200)          DEFAULT NULL,
    valor           TEXT                  DEFAULT NULL,
    texto_literal   TEXT                  DEFAULT NULL,
    motivo_descarte VARCHAR(300) NOT NULL,
    creado_en       DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (fuente_id) REFERENCES fuentes(id)
) ENGINE=InnoDB;

-- 3. Actualizar fuentes existentes con tipo correcto
UPDATE fuentes SET tipo_fuente = 'oficial_cliente'
WHERE enlace_o_documento LIKE 'https://www.lasbambas.com%';

UPDATE fuentes SET tipo_fuente = 'oficial_cliente'
WHERE enlace_o_documento LIKE 'DEMO-DOC-003%';

UPDATE fuentes SET tipo_fuente = 'declaracion_profesional'
WHERE enlace_o_documento LIKE 'DEMO-DOC-002%';
