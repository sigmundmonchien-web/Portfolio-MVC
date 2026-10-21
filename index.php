<?php 
require_once 'model/config.php';
define('BASE_URL', config('base_url'));
require_once 'public/view/PublicTemplate.php';

// Connexion DB
require_once 'model/pdo.php';
$pdo = getPDO();
require_once 'model/projectmanager.php';
require_once 'model/competencemanager.php';
require_once 'model/messagemanager.php';

$template = new PublicTemplate(BASE_URL);
$page = isset($_GET['page']) ? $_GET['page'] : 'home'; 

ob_start();

switch ($page) {
    case 'services': require 'public/services.php'; break;
    case 'portfolio': require 'public/portfolio.php'; break;
    case 'contact': require 'public/contact.php'; break;
    case 'about': require 'public/aboutme.php'; break;
    case 'home':
    default:
        require 'public/index.php';
}





$content = ob_get_clean();

echo $template->render($content);