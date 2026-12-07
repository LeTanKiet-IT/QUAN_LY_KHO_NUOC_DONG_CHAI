
<?php

class Database
{
    private static ?PDO $db = null;

    public static function conn(): PDO
    {
        if (!self::$db) {
            self::$db = new PDO(
                'mysql:host=' . DB_HOST
                . ';dbname=' . DB_NAME
                . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
            self::$db->exec("SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED");
            self::$db->exec("SET time_zone = '+07:00'");
        }

        return self::$db;
    }
}