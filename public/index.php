<?php
/*
 * Racine du back-end : ce projet ne sert plus de pages publiques (le site est le front React).
 * On indique simplement où se trouvent l'API et l'administration.
 */
require __DIR__ . '/../bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'name'  => 'Portfolio — back-end',
    'api'   => url('api/v1/'),
    'admin' => url('admin/'),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
