<?php
declare(strict_types=1);

namespace App\Model;

use App\Core\Database;
use PDO;

/*
 * Messages reçus par le formulaire de contact (table portfolio_messages).
 */
final class MessageManager
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::get();
    }

    public function findAll(): array
    {
        return $this->pdo->query('SELECT * FROM portfolio_messages ORDER BY date_envoi DESC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM portfolio_messages WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /*
     * Valide un message de contact (formulaire du site ET API).
     * Renvoie la liste des erreurs ; tableau vide = message valide.
     * Le champ "website" est un pot de miel : invisible pour un humain,
     * un robot qui remplit tous les champs le remplit aussi.
     */
    public static function validate(array $data): array
    {
        if (!empty($data['website'])) {
            return ['Message refusé.'];
        }

        $errors  = [];
        $name    = trim((string) ($data['nom'] ?? ''));
        $email   = trim((string) ($data['email'] ?? ''));
        $message = trim((string) ($data['message'] ?? ''));

        if ($name === '' || mb_strlen($name) > 100) {
            $errors[] = 'Le nom est obligatoire (100 caractères maximum).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
            $errors[] = "L'adresse email n'est pas valide.";
        }
        if (mb_strlen($message) < 10 || mb_strlen($message) > 5000) {
            $errors[] = 'Le message doit faire entre 10 et 5000 caractères.';
        }
        return $errors;
    }

    // Enregistre un message (à n'appeler qu'après validate())
    public function create(string $name, string $email, string $message): int
    {
        $this->pdo->prepare('INSERT INTO portfolio_messages (nom, email, message) VALUES (?, ?, ?)')
            ->execute([trim($name), trim($email), trim($message)]);
        return (int) $this->pdo->lastInsertId();
    }

    public function delete(int $id): void
    {
        $this->pdo->prepare('DELETE FROM portfolio_messages WHERE id = ?')->execute([$id]);
    }
}
