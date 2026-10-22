<?php
/*
 * Crée un compte admin, ou change son mot de passe s'il existe déjà.
 * À lancer en ligne de commande, à la racine du projet :
 *   php bin/create-admin.php
 * Utilise la base configurée dans config.php.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Ce script se lance uniquement en ligne de commande.');
}

require __DIR__ . '/../bootstrap.php';

function ask(string $question): string
{
    echo $question;
    return trim((string) fgets(STDIN));
}

$username = ask("Nom d'utilisateur : ");
$password = ask('Mot de passe (12 caractères minimum) : ');

if ($username === '' || strlen($password) < 12) {
    exit("Nom d'utilisateur vide ou mot de passe trop court.\n");
}

$pdo  = App\Core\Database::get();
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('SELECT id FROM portfolio_users WHERE username = ?');
$stmt->execute([$username]);

if ($stmt->fetch()) {
    $pdo->prepare('UPDATE portfolio_users SET password = ? WHERE username = ?')->execute([$hash, $username]);
    echo "Mot de passe de « $username » mis à jour.\n";
} else {
    $pdo->prepare('INSERT INTO portfolio_users (username, password) VALUES (?, ?)')->execute([$username, $hash]);
    echo "Compte « $username » créé.\n";
}
