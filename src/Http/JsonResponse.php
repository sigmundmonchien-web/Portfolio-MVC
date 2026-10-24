<?php
declare(strict_types=1);

namespace App\Http;

/*
 * Réponses JSON de l'API v1, toujours dans le même format :
 *   succès : { "data": ... }
 *   erreur : { "error": { "status": 404, "message": "...", "details": [...] } }
 */
final class JsonResponse
{
    public static function data(mixed $data, int $status = 200, array $headers = []): never
    {
        self::send(['data' => $data], $status, $headers);
    }

    public static function error(int $status, string $message, array $details = [], array $headers = []): never
    {
        $error = ['status' => $status, 'message' => $message];
        if ($details) {
            $error['details'] = $details;
        }
        self::send(['error' => $error], $status, $headers);
    }

    public static function empty(int $status = 204, array $headers = []): never
    {
        http_response_code($status);
        foreach ($headers as $name => $value) {
            header("$name: $value");
        }
        exit;
    }

    private static function send(array $body, int $status, array $headers): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        foreach ($headers as $name => $value) {
            header("$name: $value");
        }
        echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
