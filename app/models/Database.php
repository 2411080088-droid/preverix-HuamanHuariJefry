<?php
require_once __DIR__ . '/../config/config.php';

class Database {
    private static $instance = null;
    private static $readOnlyInstance = null;

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $port = defined('DB_PORT') ? DB_PORT : '3306';
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . $port . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$instance;
    }

    public static function getReadOnlyConnection(): PDO {
        if (self::$readOnlyInstance === null) {
            $user = defined('DB_READ_USER') ? DB_READ_USER : DB_USER;
            $pass = defined('DB_READ_PASS') ? DB_READ_PASS : DB_PASS;
            $port = defined('DB_PORT') ? DB_PORT : '3306';
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . $port . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            self::$readOnlyInstance = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$readOnlyInstance;
    }
}
