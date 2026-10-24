<?php
declare(strict_types=1);

namespace App\Http;

use App\Core\Config;

/*
 * CORS : autorise seulement les sites listés dans config.php ('cors_origins')
 * à appeler l'API depuis un navigateur.
 * (Les appels sans navigateur — curl, Postman, un autre serveur — ne sont pas concernés par CORS.)
 */
final class Cors
{
    public const METHODS = 'GET, POST, OPTIONS';

    public static function apply(): void
    {
        header('Vary: Origin');

        $origin = $_SERVER['HTTP_ORIGIN'] ?? null;
        if ($origin !== null && in_array($origin, (array) Config::get('cors_origins', []), true)) {
            header('Access-Control-Allow-Origin: ' . $origin);
            header('Access-Control-Allow-Methods: ' . self::METHODS);
            header('Access-Control-Allow-Headers: Content-Type');
            header('Access-Control-Max-Age: 600');
        }
    }
}
