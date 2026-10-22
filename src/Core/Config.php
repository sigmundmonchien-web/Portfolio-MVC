<?php
declare(strict_types=1);

namespace App\Core;

/*
 * Lit config.php une fois, puis donne accès aux valeurs : Config::get('db'), Config::get('debug')...
 */
final class Config
{
    private static array $values = [];

    public static function load(string $file): void
    {
        if (!file_exists($file)) {
            http_response_code(500);
            exit('Configuration manquante : copier config.example.php en config.php et le remplir.');
        }
        self::$values = require $file;

        error_reporting(E_ALL);
        ini_set('display_errors', self::get('debug') ? '1' : '0');
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::$values[$key] ?? $default;
    }
}
