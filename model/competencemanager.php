<?php

class CompetenceManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    // Récupérer toutes les compétences avec leurs technologies
    public function findAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM competences ORDER BY nom ASC");
        $competences = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($competences as &$comp) {
            $comp['technologies'] = $this->getTechnologies($comp['id']);
        }

        return $competences;
    }

    // Récupérer une compétence unique
    public function find(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM competences WHERE id = ?");
        $stmt->execute([$id]);
        $competence = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($competence) {
            $competence['technologies'] = $this->getTechnologies($id);
        }

        return $competence ?: null;
    }

    // Insérer une compétence avec technologies
    public function insert(array $data, array $techIds): void {
        $stmt = $this->pdo->prepare("INSERT INTO competences (nom) VALUES (?)");
        $stmt->execute([$data['nom']]);
        $competenceId = $this->pdo->lastInsertId();

        $this->updateTechnologies($competenceId, $techIds);
    }

    // Mettre à jour une compétence + ses technologies
    public function update(int $id, array $data, array $techIds): void {
        $stmt = $this->pdo->prepare("UPDATE competences SET nom = ? WHERE id = ?");
        $stmt->execute([$data['nom'], $id]);

        $this->updateTechnologies($id, $techIds);
    }

    // Supprimer une compétence (et ses liaisons)
    public function delete(int $id): void {
        $this->pdo->prepare("DELETE FROM competences_technologies WHERE competence_id = ?")->execute([$id]);
        $this->pdo->prepare("DELETE FROM competences WHERE id = ?")->execute([$id]);
    }

    // Lister toutes les technologies (utile pour formulaire)
    public function getAllTechnologies(): array {
        $stmt = $this->pdo->query("SELECT * FROM technologies ORDER BY nom ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Technologies associées à une compétence
    private function getTechnologies(int $id): array {
        $stmt = $this->pdo->prepare("
            SELECT t.id, t.nom
            FROM technologies t
            INNER JOIN competences_technologies ct ON ct.technologie_id = t.id
            WHERE ct.competence_id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mettre à jour les liaisons
    private function updateTechnologies(int $competenceId, array $techIds): void {
        // Supprimer les anciennes
        $this->pdo->prepare("DELETE FROM competences_technologies WHERE competence_id = ?")->execute([$competenceId]);

        // Ajouter les nouvelles
        $stmt = $this->pdo->prepare("INSERT INTO competences_technologies (competence_id, technologie_id) VALUES (?, ?)");
        foreach ($techIds as $techId) {
            $stmt->execute([$competenceId, $techId]);
        }
    }
}
