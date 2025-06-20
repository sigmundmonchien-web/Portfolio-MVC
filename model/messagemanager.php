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

    // créer un msg 

    public function create(string $name, string $email, string $message): void {
    $stmt = $this->pdo->prepare("INSERT INTO messages (nom, email, message) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $message]);
}


    // Supprimer un message
    public function delete(int $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM messages WHERE id = ?");
        $stmt->execute([$id]);
    }
}
