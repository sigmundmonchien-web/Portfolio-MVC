<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

/*
 * Une seule connexion PDO pour toute la requête : Database::get()
 */
final class Database
{
    private static ?PDO $pdo = null;

    public static function get(): PDO
    {
        if (self::$pdo === null) {
            $db  = Config::get('db');
            $dsn = $db['dsn'] ?? "mysql:host={$db['host']};dbname={$db['name']};charset=utf8mb4";

            try {
                self::$pdo = new PDO($dsn, $db['user'] ?? null, $db['password'] ?? null, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $e) {
                error_log($e->getMessage());
                http_response_code(500);
                exit(Config::get('debug') ? 'Erreur BD : ' . $e->getMessage() : 'Erreur de connexion à la base de données.');
            }
        }
        return self::$pdo;
    }
}
