<?php
/*
 * Point de départ commun à toutes les pages : autoload des classes + configuration.
 * Chaque point d'entrée de public/ commence par require ce fichier.
 */

declare(strict_types=1);

define('ROOT', __DIR__);

// Autoload : Composer s'il est installé, sinon un mini-autoloader équivalent (App\ → src/)
if (file_exists(ROOT . '/vendor/autoload.php')) {
    require ROOT . '/vendor/autoload.php';
} else {
    spl_autoload_register(function (string $class): void {
        if (str_starts_with($class, 'App\\')) {
            $file = ROOT . '/src/' . str_replace('\\', '/', substr($class, 4)) . '.php';
            if (file_exists($file)) {
                require $file;
            }
        }
    });
}

App\Core\Config::load(ROOT . '/config.php');

// Échappement HTML : à utiliser dans les templates pour TOUTE donnée affichée
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// URL depuis la racine du site : url('admin/') → '/admin/' (ou '/mon-dossier/admin/')
function url(string $path = ''): string
{
    return App\Core\Config::get('base_url', '/') . ltrim($path, '/');
}
