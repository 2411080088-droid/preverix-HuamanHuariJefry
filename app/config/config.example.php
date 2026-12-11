<?php
// Copia este archivo como config.php y pon tus credenciales reales.
// config.php NO se sube al repositorio (.gitignore lo excluye).
define('DB_HOST',    getenv('DB_HOST') ?: 'localhost');
define('DB_PORT',    getenv('DB_PORT') ?: '3306');
define('DB_NAME',    getenv('DB_NAME') ?: 'preverix_db');
define('DB_USER',    getenv('DB_USER') ?: 'root');
define('DB_PASS',    getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// Usuario de solo lectura usado por las herramientas del agente.
define('DB_READ_USER', getenv('DB_READ_USER') ?: DB_USER);
define('DB_READ_PASS', getenv('DB_READ_PASS') ?: DB_PASS);
