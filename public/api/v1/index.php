<?php
/*
 * API v1 — point d'entrée unique : /api/v1/projects, /api/v1/projects/3, ...
 * En local (php -S), le serveur passe le reste de l'adresse dans PATH_INFO.
 * Sous Apache, le .htaccess de ce dossier envoie toutes les adresses ici.
 */
require __DIR__ . '/../../../bootstrap.php';

use App\Core\Config;
use App\Http\JsonResponse;

header('Cache-Control: no-cache');
header('X-Content-Type-Options: nosniff');

// Toute erreur imprévue renvoie aussi du JSON (jamais une page HTML d'erreur PHP)
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    JsonResponse::error(500, Config::get('debug') ? $e->getMessage() : 'Erreur interne du serveur.');
});

// Chemin demandé, relatif à /api/v1 : "/projects/3"
$path = $_SERVER['PATH_INFO'] ?? null;
if ($path === null) {
    $uri  = (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    $path = str_starts_with($uri, $base) ? substr($uri, strlen($base)) : $uri;
    $path = preg_replace('#^/index\.php#', '', $path);
}
$path = '/' . trim($path, '/');
$path = $path === '/' ? '/' : $path;

(new App\Controller\Api\V1Controller())->handle($_SERVER['REQUEST_METHOD'], $path);
