<?php
/*
 * SITE PUBLIC — point d'entrée unique : index.php?page=...
 * Le dossier public/ est la racine web : config.php, src/ et templates/
 * sont hors de portée du navigateur.
 */
require __DIR__ . '/../bootstrap.php';

echo (new App\Controller\SiteController())->handle((string) ($_GET['page'] ?? 'home'));
