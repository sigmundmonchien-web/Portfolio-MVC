<?php
// Partie ADMIN - index.php

// connexion bd
require_once '../model/pdo.php';

// SÉCURITÉ : Vérifie le token JWT
require_once 'security/tokenprovider.php';
require_once 'security/security.php';

$security = new Security(new TokenProvider());

if (!$security->isLoggedIn()) {
    header ('Location: /admin/security/login.php');
    exit;
}

// Connexion à la base de données
$pdo = getPDO();

// Chargement des MVC
require_once '../model/projectmanager.php';
require_once '../model/competencemanager.php';
require_once '../model/technologiemanager.php';
require_once '../model/messagemanager.php';

require_once 'view/projectviewer.php';
require_once 'view/competenceviewer.php';
require_once 'view/technologieviewer.php';
require_once 'view/messageviewer.php';

require_once 'controller/projectcontroller.php';
require_once 'controller/competencecontroller.php';
require_once 'controller/technologiecontroller.php';
require_once 'controller/messagecontroller.php';

// Lecture de la section dans l’URL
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
