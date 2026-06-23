<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

final class Database
{
    private static ?PDO $connection = null;
    private static string $driver = 'mysql';

    public static function driver(): string
    {
        return self::$driver;
    }

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $driver = (string) env_value('DB_CONNECTION', 'mysql');
        self::$driver = $driver;

        $host = env_value('DB_HOST', '127.0.0.1');
        $port = env_value('DB_PORT', '5432');
        $database = env_value('DB_DATABASE', 'regulacao');
        $username = env_value('DB_USERNAME', 'postgres');
        $password = env_value('DB_PASSWORD', '');

        if ($driver === 'mysql') {
            $charset = env_value('DB_CHARSET', 'utf8mb4');
            $dsn = "mysql:host={$host};port={$port};dbname={$database};charset={$charset}";
        } elseif ($driver === 'pgsql') {
            $dsn = "pgsql:host={$host};port={$port};dbname={$database}";
        } else {
            throw new \RuntimeException('Driver de banco nao suportado: ' . $driver);
        }

        self::$connection = new PDO($dsn, (string) $username, (string) $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        return self::$connection;
    }
}
