

<?php
//Model (SQL + requêtes)

class TechnologieManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM technologies ORDER BY nom ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM technologies WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function insert(array $data): void {
        $stmt = $this->pdo->prepare("INSERT INTO technologies (nom) VALUES (?)");
        $stmt->execute([$data['nom']]);
    }

    public function update(int $id, array $data): void {
        $stmt = $this->pdo->prepare("UPDATE technologies SET nom = ? WHERE id = ?");
        $stmt->execute([$data['nom'], $id]);
    }

    public function delete(int $id): void {
        // Supprimer les liaisons avant la techno
        $this->pdo->prepare("DELETE FROM realisations_technologies WHERE technologie_id = ?")->execute([$id]);
        $this->pdo->prepare("DELETE FROM competences_technologies WHERE technologie_id = ?")->execute([$id]);

        // Supprimer la techno
        $this->pdo->prepare("DELETE FROM technologies WHERE id = ?")->execute([$id]);
    }
}
