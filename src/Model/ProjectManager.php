<?php
declare(strict_types=1);

namespace App\Model;

use App\Core\Database;
use PDO;

/*
 * Projets (table portfolio_realisations) et leurs technologies.
 */
final class ProjectManager
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::get();
    }

    // Projets numérotés dans l'admin d'abord (1, 2, 3…), puis ceux à 0 (pas d'ordre choisi), du plus récent au plus ancien
    private const ORDER = 'ordre = 0, ordre ASC, date DESC, id DESC';

    public function findAll(): array
    {
        $projects = $this->pdo->query('SELECT * FROM portfolio_realisations ORDER BY ' . self::ORDER)->fetchAll();
        return $this->withTechnologies($projects);
    }

    // Projets qui utilisent une technologie donnée (par son nom)
    public function findAllByTechnology(string $technology): array
    {
        $stmt = $this->pdo->prepare('
            SELECT DISTINCT r.* FROM portfolio_realisations r
            JOIN portfolio_realisations_technologies rt ON rt.realisation_id = r.id
            JOIN portfolio_technologies t ON t.id = rt.technologie_id
            WHERE t.nom = ?
            ORDER BY r.ordre = 0, r.ordre ASC, r.date DESC, r.id DESC
        ');
        $stmt->execute([$technology]);
        return $this->withTechnologies($stmt->fetchAll());
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM portfolio_realisations WHERE id = ?');
        $stmt->execute([$id]);
        $project = $stmt->fetch();
        return $project ? $this->withTechnologies([$project])[0] : null;
    }

    public function insert(array $data, array $technologyIds): int
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO portfolio_realisations
                (titre, description, date, image, badge, lien_demo, lien_code, ordre, titre_en, description_en, badge_en)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute($this->values($data));
        $id = (int) $this->pdo->lastInsertId();
        $this->linkTechnologies($id, $technologyIds);
        return $id;
    }

    public function update(int $id, array $data, array $technologyIds): void
    {
        $stmt = $this->pdo->prepare('
            UPDATE portfolio_realisations
            SET titre = ?, description = ?, date = ?, image = ?, badge = ?, lien_demo = ?, lien_code = ?, ordre = ?,
                titre_en = ?, description_en = ?, badge_en = ?
            WHERE id = ?
        ');
        $stmt->execute([...$this->values($data), $id]);
        $this->linkTechnologies($id, $technologyIds);
    }

    // Valeurs dans l'ordre des colonnes de insert()/update() ; champs optionnels à null par défaut
    private function values(array $data): array
    {
        return [
            $data['titre'],
            $data['description'],
            $data['date'] ?? null,
            $data['image'] ?? null,
            $data['badge'] ?? null,
            $data['lien_demo'] ?? null,
            $data['lien_code'] ?? null,
            (int) ($data['ordre'] ?? 0),
            $data['titre_en'] ?? null,
            $data['description_en'] ?? null,
            $data['badge_en'] ?? null,
        ];
    }

    public function delete(int $id): void
    {
        $this->pdo->prepare('DELETE FROM portfolio_realisations_technologies WHERE realisation_id = ?')->execute([$id]);
        $this->pdo->prepare('DELETE FROM portfolio_realisations WHERE id = ?')->execute([$id]);
    }

    // Remplace les technologies liées au projet
    private function linkTechnologies(int $projectId, array $technologyIds): void
    {
        $this->pdo->prepare('DELETE FROM portfolio_realisations_technologies WHERE realisation_id = ?')->execute([$projectId]);
        $stmt = $this->pdo->prepare('INSERT INTO portfolio_realisations_technologies (realisation_id, technologie_id) VALUES (?, ?)');
        foreach (array_unique(array_map('intval', $technologyIds)) as $technologyId) {
            $stmt->execute([$projectId, $technologyId]);
        }
    }

    // Ajoute la clé "technologies" à chaque projet
    private function withTechnologies(array $projects): array
    {
        $stmt = $this->pdo->prepare('
            SELECT t.id, t.nom FROM portfolio_technologies t
            JOIN portfolio_realisations_technologies rt ON t.id = rt.technologie_id
            WHERE rt.realisation_id = ?
            ORDER BY t.nom
        ');
        foreach ($projects as &$project) {
            $stmt->execute([$project['id']]);
            $project['technologies'] = $stmt->fetchAll();
        }
        return $projects;
    }
}
