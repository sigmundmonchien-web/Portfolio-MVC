<?php
// Partie ADMIN - index.php
// Connexion BD (charge aussi config.php, qui gère l'affichage des erreurs via 'debug')
require_once __DIR__ . '/../model/pdo.php';

// Adresse "/admin" sans slash final : on ajoute le slash, sinon les liens relatifs
// (CSS, redirections, formulaires) partiraient de la racine du site
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (substr($path, -1) !== '/' && basename($path) !== 'index.php') {
    $query = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: ' . $path . '/' . ($query !== '' ? '?' . $query : ''));
    exit;
}

// SÉCURITÉ : Vérifie le token JWT — sans connexion valide, retour au formulaire de login
require_once __DIR__ . '/security/tokenprovider.php';
require_once __DIR__ . '/security/security.php';
$security = new Security(new TokenProvider());
if (!$security->isLoggedIn()) {
    header('Location: security/login.php');
    exit;
}

// SÉCURITÉ : tout envoi de formulaire (création, modification, suppression)
// doit contenir le jeton CSRF — vérifié ici une seule fois pour toute l'admin
require_once __DIR__ . '/../model/csrf.php';
Csrf::init();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::check();
}

// Connexion à la base de données
$pdo = getPDO();

// Chargement des MVC
require_once __DIR__ . '/../model/projectmanager.php';
require_once __DIR__ . '/../model/competencemanager.php';
require_once __DIR__ . '/../model/technologiemanager.php';
require_once __DIR__ . '/../model/messagemanager.php';
require_once __DIR__ . '/view/projectviewer.php';
require_once __DIR__ . '/view/competenceviewer.php';
require_once __DIR__ . '/view/technologieviewer.php';
require_once __DIR__ . '/view/messageviewer.php';
require_once __DIR__ . '/controller/projectcontroller.php';
require_once __DIR__ . '/controller/competencecontroller.php';
require_once __DIR__ . '/controller/technologiecontroller.php';
require_once __DIR__ . '/controller/messagecontroller.php';

// Lecture de la section dans l'URL
$section = $_GET['section'] ?? 'projects';

// Routage vers le bon contrôleur
switch ($section) {
    case 'competences':
        $manager = new CompetenceManager($pdo);
        $viewer = new CompetenceViewer();
        $controller = new CompetenceController($manager, $viewer);
        break;
    case 'technologies':
        $manager = new TechnologieManager($pdo);
        $viewer = new TechnologieViewer();
        $controller = new TechnologieController($manager, $viewer);
        break;
    case 'messages':
        $manager = new MessageManager($pdo);
        $viewer = new MessageViewer();
        $controller = new MessageController($manager, $viewer);
        break;
    case 'projects':
    default:
        $manager = new ProjectManager($pdo);
        $viewer = new ProjectViewer();
        $controller = new ProjectController($manager, $viewer);
        break;
}

// Exécution de l'action demandée
echo $controller->handleRequest();