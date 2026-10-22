<?php
declare(strict_types=1);

namespace App\Core;

/*
 * Protection CSRF : chaque formulaire qui modifie des données contient un jeton secret,
 * stocké en session et vérifié à la réception. Une page piégée sur un autre site
 * ne connaît pas ce jeton, elle ne peut donc pas agir à ta place.
 *
 *   En haut de la page (avant tout affichage) : Csrf::init();
 *   Dans chaque formulaire :                    <?= Csrf::field() ?>
 *   À la réception d'un POST :                  Csrf::check();
 */
final class Csrf
{
    public static function init(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start([
                'cookie_httponly' => true,
                'cookie_samesite' => 'Strict',
                'cookie_secure'   => !empty($_SERVER['HTTPS']),
            ]);
        }
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function token(): string
    {
        self::init();
        return $_SESSION['csrf'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . self::token() . '">';
    }

    public static function check(): void
    {
        if (!hash_equals(self::token(), (string) ($_POST['_csrf'] ?? ''))) {
            http_response_code(403);
            exit('Jeton de sécurité invalide ou expiré. Recharge la page et réessaie.');
        }
    }
}
