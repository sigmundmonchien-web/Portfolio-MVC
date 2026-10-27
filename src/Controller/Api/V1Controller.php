<?php
declare(strict_types=1);

namespace App\Controller\Api;

use App\Core\Config;
use App\Core\Throttle;
use App\Http\Cors;
use App\Http\JsonResponse;
use App\Model\CompetenceManager;
use App\Model\MessageManager;
use App\Model\ProjectManager;
use App\Model\TechnologyManager;

/*
 * API v1 — routes "REST" :
 *   GET  /api/v1/projects                  → liste des projets
 *   GET  /api/v1/projects?technology=PHP   → projets qui utilisent une technologie
 *   GET  /api/v1/projects/3                → un projet (404 s'il n'existe pas)
 *   GET  /api/v1/competences               → compétences
 *   GET  /api/v1/technologies              → technologies
 *   POST /api/v1/messages                  → message de contact (JSON : nom, email, message)
 *
 * Langue : ?lang=en sur les routes GET renvoie les textes anglais (titre, description, badge, nom),
 * ou le texte français quand la traduction n'a pas été saisie. Par défaut : français.
 *
 * Toutes les réponses sont en JSON : { "data": ... } ou { "error": { "status", "message", "details" } }.
 */
final class V1Controller
{
    private const LANGUAGES = ['fr', 'en'];

    private string $lang = 'fr';

    // [méthode HTTP, motif de l'adresse, méthode de ce contrôleur]
    private const ROUTES = [
        ['GET',  '#^/?$#',                 'index'],
        ['GET',  '#^/projects$#',          'projects'],
        ['GET',  '#^/projects/(\d+)$#',    'project'],
        ['GET',  '#^/competences$#',       'competences'],
        ['GET',  '#^/technologies$#',      'technologies'],
        ['POST', '#^/messages$#',          'createMessage'],
    ];

    public function handle(string $method, string $path): never
    {
        Cors::apply();

        // Requête "preflight" envoyée par le navigateur avant un POST JSON
        if ($method === 'OPTIONS') {
            JsonResponse::empty(204, ['Allow' => Cors::METHODS]);
        }

        $lang = $_GET['lang'] ?? 'fr';
        if (!is_string($lang) || !in_array($lang, self::LANGUAGES, true)) {
            JsonResponse::error(400, 'Le paramètre "lang" doit valoir "fr" ou "en".');
        }
        $this->lang = $lang;

        $allowed = [];
        foreach (self::ROUTES as [$routeMethod, $pattern, $action]) {
            if (preg_match($pattern, $path, $matches)) {
                if ($routeMethod === $method || ($method === 'HEAD' && $routeMethod === 'GET')) {
                    $this->$action(...array_slice($matches, 1));
                }
                $allowed[] = $routeMethod;
            }
        }

        if ($allowed) {
            JsonResponse::error(405, 'Méthode non autorisée pour cette adresse.', [], [
                'Allow' => implode(', ', array_unique([...$allowed, 'OPTIONS'])),
            ]);
        }
        JsonResponse::error(404, 'Adresse inconnue.');
    }

    // GET /api/v1 : petite page d'accueil qui liste les routes disponibles
    private function index(): never
    {
        JsonResponse::data([
            'name'      => 'Portfolio API',
            'version'   => 1,
            'endpoints' => [
                'GET /projects', 'GET /projects?technology={nom}', 'GET /projects/{id}',
                'GET /competences', 'GET /technologies', 'POST /messages',
            ],
            'languages' => self::LANGUAGES,
        ]);
    }

    private function projects(): never
    {
        $manager    = new ProjectManager();
        $technology = $_GET['technology'] ?? null;

        if ($technology !== null && !is_string($technology)) {
            JsonResponse::error(400, 'Le paramètre "technology" doit être un texte.');
        }

        $projects = $technology !== null && $technology !== ''
            ? $manager->findAllByTechnology($technology)
            : $manager->findAll();

        JsonResponse::data(array_map([$this, 'presentProject'], $projects));
    }

    private function project(string $id): never
    {
        $project = (new ProjectManager())->find((int) $id);
        if ($project === null) {
            JsonResponse::error(404, 'Projet introuvable.');
        }
        JsonResponse::data($this->presentProject($project));
    }

    private function competences(): never
    {
        JsonResponse::data(array_map(fn(array $competence) => [
            'id'           => (int) $competence['id'],
            'nom'          => $this->localized($competence, 'nom'),
            'description'  => $this->localized($competence, 'description'),
            'technologies' => array_map([$this, 'presentTechnology'], $competence['technologies']),
        ], (new CompetenceManager())->findAll()));
    }

    private function technologies(): never
    {
        JsonResponse::data(array_map([$this, 'presentTechnology'], (new TechnologyManager())->findAll()));
    }

    private function createMessage(): never
    {
        $data = $this->requestBody();

        // Mêmes règles que le formulaire du site : 5 messages par heure et par IP, validation, pot de miel
        $throttle = new Throttle('contact', 5, 3600);
        if ($throttle->isBlocked()) {
            $minutes = $throttle->minutesLeft();
            JsonResponse::error(429, "Trop de messages envoyés. Réessaie dans $minutes minutes.", [], [
                'Retry-After' => (string) ($minutes * 60),
            ]);
        }

        $errors = MessageManager::validate($data);
        if ($errors) {
            JsonResponse::error(422, 'Le message contient des erreurs.', $errors);
        }

        $id = (new MessageManager())->create((string) $data['nom'], (string) $data['email'], (string) $data['message']);
        $throttle->hit();

        JsonResponse::data(['id' => $id, 'message' => 'Message envoyé, merci !'], 201);
    }

    // Corps de la requête : JSON (fetch du front) ou formulaire classique
    private function requestBody(): array
    {
        $contentType = strtolower($_SERVER['CONTENT_TYPE'] ?? '');

        if (str_starts_with($contentType, 'application/json')) {
            $data = json_decode((string) file_get_contents('php://input'), true);
            if (!is_array($data)) {
                JsonResponse::error(400, 'Le corps de la requête n\'est pas un JSON valide.');
            }
            return $data;
        }
        if (str_starts_with($contentType, 'application/x-www-form-urlencoded') || str_starts_with($contentType, 'multipart/form-data')) {
            return $_POST;
        }
        JsonResponse::error(415, 'Format non supporté : envoyer du JSON (Content-Type: application/json).');
    }

    // Forme publique d'un projet : types corrects + URL complète de l'image
    private function presentProject(array $project): array
    {
        return [
            'id'           => (int) $project['id'],
            'titre'        => $this->localized($project, 'titre'),
            'description'  => $this->localized($project, 'description'),
            'date'         => $project['date'],
            'badge'        => $this->localized($project, 'badge'),
            'lien_demo'    => $project['lien_demo'] ?: null,
            'lien_code'    => $project['lien_code'] ?: null,
            'image'        => $project['image'] ?: null,
            'image_url'    => $project['image'] ? $this->publicUrl('uploads/' . rawurlencode($project['image'])) : null,
            'technologies' => array_map([$this, 'presentTechnology'], $project['technologies']),
        ];
    }

    // Texte dans la langue demandée : champ "<nom>_en" en anglais, repli sur le français s'il est vide
    private function localized(array $row, string $field): ?string
    {
        if ($this->lang === 'en' && !empty($row[$field . '_en'])) {
            return $row[$field . '_en'];
        }
        return ($row[$field] ?? '') !== '' ? $row[$field] : null;
    }

    private function presentTechnology(array $technology): array
    {
        return ['id' => (int) $technology['id'], 'nom' => $technology['nom']];
    }

    // URL absolue d'un fichier de public/ : config 'public_url', sinon déduite de la requête
    private function publicUrl(string $path): string
    {
        $base = rtrim((string) Config::get('public_url', ''), '/');
        if ($base === '') {
            $scheme = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
            $base   = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . rtrim((string) Config::get('base_url', '/'), '/');
        }
        return $base . '/' . ltrim($path, '/');
    }
}
