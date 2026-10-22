<?php
declare(strict_types=1);

namespace App\Model;

use App\Core\Database;
use PDO;

/*
 * Technologies (table portfolio_technologies), liées aux projets et aux compétences.
 */
final class TechnologyManager
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::get();
    }

    public function findAll(): array
    {
        return $this->pdo->query('SELECT * FROM portfolio_technologies ORDER BY nom ASC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM portfolio_technologies WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function insert(array $data): int
    {
        $this->pdo->prepare('INSERT INTO portfolio_technologies (nom) VALUES (?)')->execute([$data['nom']]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->pdo->prepare('UPDATE portfolio_technologies SET nom = ? WHERE id = ?')->execute([$data['nom'], $id]);
    }

    public function delete(int $id): void
    {
        // Supprimer les liaisons avant la technologie
        $this->pdo->prepare('DELETE FROM portfolio_realisations_technologies WHERE technologie_id = ?')->execute([$id]);
        $this->pdo->prepare('DELETE FROM portfolio_competences_technologies WHERE technologie_id = ?')->execute([$id]);
        $this->pdo->prepare('DELETE FROM portfolio_technologies WHERE id = ?')->execute([$id]);
    }
}
