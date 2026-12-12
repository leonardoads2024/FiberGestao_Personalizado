<?php
declare(strict_types=1);
namespace App\Database;
use PDO;
final class Connection {
    public static function create(): PDO {
        $host = getenv('DB_HOST') ?: 'db';
        $name = getenv('DB_NAME') ?: 'fibergestao';
        return new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", getenv('DB_USER') ?: 'app', getenv('DB_PASSWORD') ?: 'app_local', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_FOUND_ROWS => true,
        ]);
    }
}
