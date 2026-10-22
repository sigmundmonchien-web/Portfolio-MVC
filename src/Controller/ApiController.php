<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Throttle;
use App\Model\CompetenceManager;
use App\Model\MessageManager;
use App\Model\ProjectManager;
use App\Model\TechnologyManager;

/*
 * API JSON consommée par les fronts (React, Angular).
 *   GET  api/api.php?what=p              → projets
 *   GET  api/api.php?what=p&id=3         → un projet
 *   GET  api/api.php?what=p&techno=PHP   → projets d'une technologie
 *   GET  api/api.php?what=c              → compétences
 *   GET  api/api.php?what=t              → technologies
 *   POST api/api.php  {nom, email, message} → message de contact
 * (format des réponses inchangé pour rester compatible avec les fronts existants ;
 *  l'harmonisation des codes d'erreur est prévue à l'étape 4)
 */
final class ApiController
{
    public function handle(): never
    {
        match ($_SERVER['REQUEST_METHOD']) {
            'GET'   => $this->get(),
            'POST'  => $this->contact(),
            default => $this->respond(['success' => false, 'message' => 'Méthode non supportée'], 405),
        };
    }

    private function get(): never
    {
        switch ($_GET['what'] ?? null) {
            case 'p':
                $projects = new ProjectManager();
                if (isset($_GET['id'])) {
                    $this->respond($projects->find((int) $_GET['id']) ?? false);
                }
                if (isset($_GET['techno'])) {
                    $this->respond($projects->findAllByTechnology((string) $_GET['techno']));
                }
                $this->respond($projects->findAll());

            case 'c':
                $this->respond((new CompetenceManager())->findAll());

            case 't':
                $this->respond((new TechnologyManager())->findAll());

            case null:
                $this->respond(['success' => false, 'message' => 'Paramètre "what" manquant']);

            default:
                $this->respond(['success' => false, 'message' => 'Paramètre "what" invalide']);
        }
    }

    private function contact(): never
    {
        $data = json_decode((string) file_get_contents('php://input'), true);
        if (!is_array($data) && !empty($_POST)) {
            $data = $_POST;
        }
        if (!is_array($data)) {
            $this->respond(['success' => false, 'message' => 'Données invalides'], 400);
        }

        // Mêmes règles que le formulaire du site : 5 messages par heure et par IP, validation, pot de miel
        $throttle = new Throttle('contact', 5, 3600);
        if ($throttle->isBlocked()) {
            $this->respond(['success' => false, 'message' => "Trop de messages envoyés. Réessaie dans {$throttle->minutesLeft()} minutes."], 429);
        }

        $errors = MessageManager::validate($data);
        if ($errors) {
            $this->respond(['success' => false, 'message' => 'Données invalides', 'errors' => $errors], 422);
        }

        try {
            (new MessageManager())->create((string) $data['nom'], (string) $data['email'], (string) $data['message']);
            $throttle->hit();
            $this->respond(['success' => true, 'message' => 'Message créé avec succès']);
        } catch (\Throwable $e) {
            error_log($e->getMessage());
            $this->respond(['success' => false, 'message' => 'Échec de la création du message'], 500);
        }
    }

    private function respond(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        echo json_encode($data);
        exit;
    }
}
