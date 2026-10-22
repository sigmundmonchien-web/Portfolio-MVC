<?php
declare(strict_types=1);

namespace App\Security;

use App\Core\Config;

/*
 * Crée et vérifie des tokens JWT signés (HMAC SHA-256).
 * Le token contient les données utilisateur + une date d'expiration (exp).
 */
final class TokenProvider
{
    private string $secret;

    public function __construct()
    {
        $secret = (string) Config::get('jwt_secret', '');
        if (strlen($secret) < 32) {
            http_response_code(500);
            exit('Configuration : jwt_secret manquant ou trop court (32 caractères minimum) dans config.php.');
        }
        $this->secret = $secret;
    }

    public function generate(array $payload): string
    {
        $header  = $this->encode((string) json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $payload = $this->encode((string) json_encode($payload));
        return "$header.$payload." . $this->sign($header, $payload);
    }

    // Renvoie les données si le token est valide et non expiré, sinon null
    public function verify(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }
        [$header, $payload, $signature] = $parts;

        if (!hash_equals($this->sign($header, $payload), $signature)) {
            return null;
        }

        $data = json_decode($this->decode($payload), true);
        if (!is_array($data) || ($data['exp'] ?? 0) < time()) {
            return null;
        }
        return $data;
    }

    private function sign(string $header, string $payload): string
    {
        return $this->encode(hash_hmac('sha256', "$header.$payload", $this->secret, true));
    }

    private function encode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function decode(string $data): string
    {
        return (string) base64_decode(strtr($data, '-_', '+/'));
    }
}
