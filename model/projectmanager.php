<?php

class ProjectManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function insert($data, $technologies = []) {
        $stmt = $this->pdo->prepare("INSERT INTO realisations (titre, description, date, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $data['titre'],
            $data['description'],
            $data['date'],
            $data['image']
        ]);
        $id = $this->pdo->lastInsertId();
        $this->linkTechnologies($id, $technologies);
    }

    public function findAll() {
        $stmt = $this->pdo->query("SELECT * FROM realisations ORDER BY date DESC");
        $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($projects as &$p) {
            $p['technologies'] = $this->getTechnologiesForProject($p['id']);
        }
        return $projects;
    }

    // Projets qui utilisent une technologie donnée (par son nom), pour l'API ?what=p&techno=...
    public function findAllByTechno(string $techno): array {
        $stmt = $this->pdo->prepare("
            SELECT DISTINCT r.* FROM realisations r
            JOIN realisations_technologies rt ON rt.realisation_id = r.id
            JOIN technologies t ON t.id = rt.technologie_id
            WHERE t.nom = ?
            ORDER BY r.date DESC
        ");
        $stmt->execute([$techno]);
        $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($projects as &$p) {
            $p['technologies'] = $this->getTechnologiesForProject($p['id']);
        }
        return $projects;
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM realisations WHERE id = ?");
        $stmt->execute([$id]);
        $p = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($p) {
            $p['technologies'] = $this->getTechnologiesForProject($id);
        }
        return $p;
    }

    public function update($id, $data, $technologies = []) {
        $stmt = $this->pdo->prepare("UPDATE realisations SET titre = ?, description = ?, date = ?, image = ? WHERE id = ?");
        $stmt->execute([
            $data['titre'],
            $data['description'],
            $data['date'],
            $data['image'],
            $id
        ]);
        $this->pdo->prepare("DELETE FROM realisations_technologies WHERE realisation_id = ?")->execute([$id]);
        $this->linkTechnologies($id, $technologies);
    }

    public function delete($id) {
        // Supprimer d'abord les liaisons, sinon elles restent orphelines
        $this->pdo->prepare("DELETE FROM realisations_technologies WHERE realisation_id = ?")->execute([$id]);
        $this->pdo->prepare("DELETE FROM realisations WHERE id = ?")->execute([$id]);
    }

    private function linkTechnologies($projectId, $technologies) {
        foreach ($technologies as $techId) {
            $this->pdo->prepare("INSERT INTO realisations_technologies (realisation_id, technologie_id) VALUES (?, ?)")->execute([$projectId, $techId]);
        }
    }

    private function getTechnologiesForProject($id) {
        $stmt = $this->pdo->prepare("
            SELECT t.* FROM technologies t
            JOIN realisations_technologies rt ON t.id = rt.technologie_id
            WHERE rt.realisation_id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllTechnologies() {
        return $this->pdo->query("SELECT * FROM technologies ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
    }
}
