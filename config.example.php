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

    // Adresse publique complète du site, sans / final (sert à construire l'URL des images dans l'API).
    // Laisser vide pour la déduire automatiquement de la requête.
    // Exemple en ligne : 'https://api.suzonalberty.com'
    'public_url' => '',

    // Adresse du portfolio (front React), pour le lien "Voir le portfolio" de l'admin. Optionnel.
    // En ligne : 'https://suzonalberty.com/'
    'site_url' => 'http://localhost:5173/',

    // Sites autorisés à appeler l'API depuis un navigateur (CORS).
    // En local : front React (Vite) sur le port 5173, front Angular (v1) sur le port 4200.
    // En ligne : 'https://suzonalberty.com' et 'https://www.suzonalberty.com' (sans / final).
    'cors_origins' => [
        'http://localhost:5173',
        'http://localhost:4200',
    ],

    // true en local pour voir les erreurs PHP, false en ligne
    'debug' => false,
];
