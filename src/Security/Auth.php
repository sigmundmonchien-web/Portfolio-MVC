<?php
declare(strict_types=1);

namespace App\Security;

use App\Core\Database;

/*
 * Connexion / déconnexion de l'admin. Le token est stocké dans un cookie httponly
 * (inaccessible au JavaScript), envoyé uniquement en HTTPS quand il est disponible.
 */
final class Auth
{
    private const COOKIE   = 'auth';
    private const DURATION = 3600; // 1 heure

    private TokenProvider $tokens;

    public function __construct(?TokenProvider $tokens = null)
    {
        $this->tokens = $tokens ?? new TokenProvider();
    }

    // Vérifie les identifiants en base ; true si la connexion a réussi
    public function attempt(string $username, string $password): bool
    {
        $stmt = Database::get()->prepare('SELECT id, username, password FROM portfolio_users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }

        $token = $this->tokens->generate([
            'id'       => $user['id'],
            'username' => $user['username'],
            'exp'      => time() + self::DURATION,
        ]);
        $this->setCookie($token, time() + self::DURATION);
        return true;
    }

    public function user(): ?array
    {
        $token = $_COOKIE[self::COOKIE] ?? null;
        return is_string($token) ? $this->tokens->verify($token) : null;
    }

    // À appeler en haut de chaque page protégée
    public function requireLogin(string $loginUrl): array
    {
        $user = $this->user();
        if ($user === null) {
            header('Location: ' . $loginUrl);
            exit;
        }
        return $user;
    }

    public function logout(): void
    {
        $this->setCookie('', time() - 3600);
    }

    private function setCookie(string $value, int $expires): void
    {
        setcookie(self::COOKIE, $value, [
            'expires'  => $expires,
            'path'     => '/',
            'secure'   => !empty($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
    }
}
