<?php
// AFFICHAGE DES ERREURS pour déboguer
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Partie ADMIN - index.php
// Connexion BD
require_once __DIR__ . '/../model/pdo.php';

// SÉCURITÉ : Vérifie le token JWT
require_once __DIR__ . '/security/tokenprovider.php';
require_once __DIR__ . '/security/security.php';
/*$security = new Security(new TokenProvider());
if (!$security->isLoggedIn()) {
    header('Location: /admin/security/login.php');
    exit;
}*/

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