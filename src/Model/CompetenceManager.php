<?php
declare(strict_types=1);

namespace App\Model;

use App\Core\Database;
use PDO;

/*
 * Compétences (table portfolio_competences) et leurs technologies.
 */
final class CompetenceManager
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::get();
    }

    public function findAll(): array
    {
        $competences = $this->pdo->query('SELECT * FROM portfolio_competences ORDER BY ordre = 0, ordre ASC, nom ASC')->fetchAll();
        return $this->withTechnologies($competences);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM portfolio_competences WHERE id = ?');
        $stmt->execute([$id]);
        $competence = $stmt->fetch();
        return $competence ? $this->withTechnologies([$competence])[0] : null;
    }

    public function insert(array $data, array $technologyIds): int
    {
        $this->pdo->prepare('INSERT INTO portfolio_competences (nom, description, ordre, nom_en, description_en) VALUES (?, ?, ?, ?, ?)')
            ->execute([$data['nom'], $data['description'] ?? null, (int) ($data['ordre'] ?? 0), $data['nom_en'] ?? null, $data['description_en'] ?? null]);
        $id = (int) $this->pdo->lastInsertId();
        $this->linkTechnologies($id, $technologyIds);
        return $id;
    }

    public function update(int $id, array $data, array $technologyIds): void
    {
        $this->pdo->prepare('UPDATE portfolio_competences SET nom = ?, description = ?, ordre = ?, nom_en = ?, description_en = ? WHERE id = ?')
            ->execute([$data['nom'], $data['description'] ?? null, (int) ($data['ordre'] ?? 0), $data['nom_en'] ?? null, $data['description_en'] ?? null, $id]);
        $this->linkTechnologies($id, $technologyIds);
    }

    public function delete(int $id): void
    {
        $this->pdo->prepare('DELETE FROM portfolio_competences_technologies WHERE competence_id = ?')->execute([$id]);
        $this->pdo->prepare('DELETE FROM portfolio_competences WHERE id = ?')->execute([$id]);
    }

    private function linkTechnologies(int $competenceId, array $technologyIds): void
    {
        $this->pdo->prepare('DELETE FROM portfolio_competences_technologies WHERE competence_id = ?')->execute([$competenceId]);
        $stmt = $this->pdo->prepare('INSERT INTO portfolio_competences_technologies (competence_id, technologie_id) VALUES (?, ?)');
        foreach (array_unique(array_map('intval', $technologyIds)) as $technologyId) {
            $stmt->execute([$competenceId, $technologyId]);
        }
    }

    private function withTechnologies(array $competences): array
    {
        $stmt = $this->pdo->prepare('
            SELECT t.id, t.nom FROM portfolio_technologies t
            JOIN portfolio_competences_technologies ct ON ct.technologie_id = t.id
            WHERE ct.competence_id = ?
            ORDER BY t.nom
        ');
        foreach ($competences as &$competence) {
            $stmt->execute([$competence['id']]);
            $competence['technologies'] = $stmt->fetchAll();
        }
        return $competences;
    }
}
