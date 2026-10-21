<?php
 //création et de vérification de tokens.
//crée un token (generateToken) à partir d’un tableau payload (données user +exp date).
//vérifie un token (validateToken) et rend le payload si le token est valide.



require_once __DIR__ . '/../../model/config.php';

class TokenProvider
{
    private string $secretKey;

    public function __construct()
    {
        // La clé vient de config.php : sans elle, n'importe qui pourrait fabriquer un token valide
        $secret = config('jwt_secret');
        if (empty($secret) || strlen($secret) < 32) {
            http_response_code(500);
            die('Configuration : jwt_secret manquant ou trop court (32 caractères minimum) dans config.php.');
        }
        $this->secretKey = $secret;
    }

    // Encodage Base64 sécurisé pour URL
    private function base64url_encode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    // Décodage Base64 sécurisé pour URL
    private function base64url_decode(string $data): string
    {
        return base64_decode(str_pad(strtr($data, '-_', '+/'), strlen($data) % 4, '=', STR_PAD_RIGHT));
    }

    // Génération de la signature HMAC sécurisée
    private function getSignature(string $header, string $payload): string
    {
        $string = $header . '.' . $payload;
        $binSign = hash_hmac('sha256', $string, $this->secretKey, true);
        return $this->base64url_encode($binSign);
    }

    // Création du token complet
    public function generateToken(array $payload): string
    {
        $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
        $payload = json_encode($payload);

        $base64header = $this->base64url_encode($header);
        $base64payload = $this->base64url_encode($payload);
        $signature = $this->getSignature($base64header, $base64payload);

        return "$base64header.$base64payload.$signature";
    }

    // Vérifie que le token est bien signé et non expiré

    //Coupe le token en 3 morceaux

//Recalcule la signature avec les 2 premières parties puis Compare avec la 3ᵉ partie

//vérifie que exp  est dans le futur
    public function validateToken(string $token): bool
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return false;

        list($header, $payload, $sign) = $parts;
        $expectedSign = $this->getSignature($header, $payload);

        if (!hash_equals($expectedSign, $sign)) return false;

        $data = json_decode($this->base64url_decode($payload), true);
        if (!isset($data['exp']) || $data['exp'] < time()) return false;

        return true;
    }

    // Récupère les données du token (ID utilisateur, etc.)
    public function getTokenData(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return null;

        $payload = $this->base64url_decode($parts[1]);
        return json_decode($payload, true);
    }
}
