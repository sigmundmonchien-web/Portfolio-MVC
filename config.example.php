<?php
/*
 * Modèle de configuration.
 * Copie ce fichier en "config.php" (même dossier) et remplis les valeurs.
 * config.php est ignoré par Git : il ne doit JAMAIS être commité.
 */

return [
    // Connexion à la base de données
    'db' => [
        'host'     => 'localhost',
        'name'     => '',
        'user'     => '',
        'password' => '',
    ],

    // Clé secrète qui signe les tokens de connexion à l'admin.
    // Mets une longue chaîne aléatoire, par exemple le résultat de :
    //   php -r "echo bin2hex(random_bytes(32));"
    'jwt_secret' => '',

    // Chemin du dossier public/ depuis la racine du domaine (avec / au début et à la fin).
    // '/' si le domaine pointe directement sur public/ (recommandé, et en local avec php -S ... -t public)
    'base_url' => '/',

    // true en local pour voir les erreurs PHP, false en ligne
    'debug' => false,
];
