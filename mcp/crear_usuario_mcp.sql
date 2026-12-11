-- Crear usuario de solo lectura para el servidor MCP
-- Ejecutar en phpMyAdmin como root

CREATE USER IF NOT EXISTS 'preverix_mcp'@'localhost'
    IDENTIFIED BY 'cambia_esta_clave';

GRANT SELECT ON preverix_db.* TO 'preverix_mcp'@'localhost';

FLUSH PRIVILEGES;

-- Verificar permisos
SHOW GRANTS FOR 'preverix_mcp'@'localhost';
