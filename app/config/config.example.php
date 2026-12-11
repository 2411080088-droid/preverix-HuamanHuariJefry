<?php
// Copia este archivo como config.php y pon tus credenciales reales.
// config.php NO se sube al repositorio (.gitignore lo excluye).
define('DB_HOST',    'localhost');
define('DB_NAME',    'preverix_db');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

// Usuario de solo lectura usado por las herramientas del agente.
define('DB_READ_USER', 'preverix_mcp');
define('DB_READ_PASS', 'cambia_esta_clave');
