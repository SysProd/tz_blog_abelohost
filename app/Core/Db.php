<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

/**
 * Единственное подключение к БД через PDO.
 * Исключения включены, кодировка utf8mb4.
 */
final class Db
{
    private static ?PDO $pdo = null;

    public static function get(array $config): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['dbname'],
            $config['charset']
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        self::$pdo = new PDO($dsn, $config['user'], $config['password'], $options);

        return self::$pdo;
    }
}
