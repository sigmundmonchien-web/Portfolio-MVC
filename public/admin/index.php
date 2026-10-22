<?php
/*
 * ADMINISTRATION — routeur : admin/?section=...&action=...
 * Toute page de l'admin passe par ici : la vérification de connexion
 * et du jeton CSRF ne peut pas être oubliée.
 */
require __DIR__ . '/../../bootstrap.php';

use App\Controller\Admin\CompetenceController;
use App\Controller\Admin\MessageController;
use App\Controller\Admin\ProjectController;
use App\Controller\Admin\TechnologyController;
use App\Core\Csrf;
use App\Security\Auth;

// Adresse "/admin" sans slash final : on l'ajoute, sinon les liens relatifs partiraient de la racine
$path = (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (!str_ends_with($path, '/') && basename($path) !== 'index.php') {
    $query = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: ' . $path . '/' . ($query !== '' ? '?' . $query : ''));
    exit;
}

// 1. Connexion obligatoire
(new Auth())->requireLogin('login.php');

// 2. Jeton CSRF obligatoire pour tout envoi de formulaire
Csrf::init();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::check();
}

// 3. Routage vers le bon contrôleur
$controller = match ($_GET['section'] ?? 'projects') {
    'competences'  => new CompetenceController(),
    'technologies' => new TechnologyController(),
    'messages'     => new MessageController(),
    default        => new ProjectController(),
};

echo $controller->handle((string) ($_GET['action'] ?? 'list'));
