<?php

require_once 'tokenprovider.php';

class Security
{
    private TokenProvider $tokenProvider;

    public function __construct(TokenProvider $tokenProvider) //recoit token
    {
        $this->tokenProvider = $tokenProvider;
    }

    //Authentifie l'utilisateur : génère un JWT et le stocke dans un cookie sécurisé.
     
    public function login(array $userData): void //Crée token avec : id de l’utilisateur, pseudo, exp dans 1 heure
    {
        $token = $this->tokenProvider->generateToken([
            'id' => $userData['id'],
            'username' => $userData['username'],
            'exp' => time() + 3600 // Token valable 1 heure
        ]);

        setcookie( //on met token dans cookie
            'auth', 
            $token, 
            [
                'expires' => time() + 3600,
                'path' => '/',
                'secure' => isset($_SERVER['HTTPS']),  // true si HTTPS
                'httponly' => true,
                'samesite' => 'Strict'
            ]
        );
    }

    //Vérifie si un utilisateur est connecté.
     
    public function isLoggedIn(): bool
    {
        if (!isset($_COOKIE['auth'])) {
            return false;
        }

        return $this->tokenProvider->validateToken($_COOKIE['auth']);
    }

    // Récupère les infos utilisateur à partir du token.

    public function getUserData(): ?array
    {
        if (!isset($_COOKIE['auth'])) {
            return null;
        }

        return $this->tokenProvider->getTokenData($_COOKIE['auth']);
    }

    //Déconnecte l'utilisateur en supprimant le cookie.
     
    public function logout(): void
    {
        setcookie('auth', '', [
            'expires' => time() - 3600, // exp dans le passé
            'path' => '/',
            'secure' => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Strict'
        ]);
    }
}
