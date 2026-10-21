<?php
 //lire tous les messages, lire un message en détail, supprimer un message




class MessageManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    // Récupérer tous les messages triés par date
    public function findAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM messages ORDER BY date_envoi DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer un message par ID
    public function find(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM messages WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /*
     * Valide un message de contact (formulaire du site ET API).
     * Renvoie la liste des erreurs ; tableau vide = message valide.
     * Le champ "website" est un pot de miel : invisible pour un humain,
     * un robot qui remplit tous les champs le remplit aussi.
     */
    public static function validate(array $data): array {
        $errors = [];
        $name    = trim((string) ($data['nom'] ?? ''));
        $email   = trim((string) ($data['email'] ?? ''));
        $message = trim((string) ($data['message'] ?? ''));

        if (!empty($data['website'])) {
            $errors[] = "Message refusé.";
            return $errors;
        }
        if ($name === '' || mb_strlen($name) > 100) {
            $errors[] = "Le nom est obligatoire (100 caractères maximum).";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
            $errors[] = "L'adresse email n'est pas valide.";
        }
        if (mb_strlen($message) < 10 || mb_strlen($message) > 5000) {
            $errors[] = "Le message doit faire entre 10 et 5000 caractères.";
        }
        return $errors;
    }

    // Créer un message (à n'appeler qu'après validate())
    public function create(string $name, string $email, string $message): bool {
        $stmt = $this->pdo->prepare("INSERT INTO messages (nom, email, message) VALUES (?, ?, ?)");
        return $stmt->execute([trim($name), trim($email), trim($message)]);
    }


    // Supprimer un message
    public function delete(int $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM messages WHERE id = ?");
        $stmt->execute([$id]);
    }
}
