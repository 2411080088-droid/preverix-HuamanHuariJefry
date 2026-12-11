-- migration_dia5.sql
-- Enmiendas al modelo de datos para el Día 5

USE preverix_db;

CREATE TABLE IF NOT EXISTS informes (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    expediente_id  INT  NOT NULL,
    texto          VARCHAR(1000) NOT NULL,
    creado_en      DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (expediente_id) REFERENCES expedientes(id)
) ENGINE=InnoDB;
