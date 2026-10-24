<?php
/*
 * ANCIENNE API — conservée pour les fronts qui l'utilisent encore.
 * Dépréciée : la nouvelle API est dans api/v1/ (voir README).
 */
require __DIR__ . '/../../bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Access-Control-Allow-Origin: *'); // gardé tel quel pour ne pas casser les anciens fronts
header('Deprecation: true');
header('Link: <' . url('api/v1/') . '>; rel="successor-version"');

(new App\Controller\Api\LegacyController())->handle();
