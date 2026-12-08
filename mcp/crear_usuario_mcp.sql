-- Crear usuario de solo lectura para el servidor MCP
-- Ejecutar en phpMyAdmin como root

CREATE USER IF NOT EXISTS 'preverix_mcp'@'localhost'
    IDENTIFIED BY 'preverix_readonly_2026';

GRANT SELECT ON preverix_db.* TO 'preverix_mcp'@'localhost';

FLUSH PRIVILEGES;

-- Verificar permisos
SHOW GRANTS FOR 'preverix_mcp'@'localhost';
