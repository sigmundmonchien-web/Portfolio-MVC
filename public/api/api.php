<?php
/*
 * API JSON — même adresse qu'avant (api/api.php) pour rester compatible avec les fronts.
 */
require __DIR__ . '/../../bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Access-Control-Allow-Origin: *'); // à restreindre au domaine du portfolio (étape 4)

(new App\Controller\ApiController())->handle();
