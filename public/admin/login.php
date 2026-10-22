<?php
require __DIR__ . '/../../bootstrap.php';

use App\Core\Csrf;
use App\Core\Throttle;
use App\Core\View;
use App\Security\Auth;

Csrf::init(); // démarre la session avant tout affichage
$auth  = new Auth();
$error = null;

// Déjà connectée : direction l'admin
if ($auth->user() !== null) {
    header('Location: ./');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::check();

    // 5 tentatives ratées par 15 minutes et par IP, ensuite on bloque
    $throttle = new Throttle('login', 5, 15 * 60);

    if ($throttle->isBlocked()) {
        $error = "Trop de tentatives. Réessaie dans {$throttle->minutesLeft()} minutes.";
    } elseif ($auth->attempt((string) ($_POST['username'] ?? ''), (string) ($_POST['password'] ?? ''))) {
        $throttle->clear();
        session_regenerate_id(true);
        header('Location: ./');
        exit;
    } else {
        $throttle->hit();
        // Message volontairement vague : on ne dit pas si c'est l'utilisateur ou le mot de passe
        $error = 'Identifiants incorrects.';
    }
}

echo View::render('admin/login', ['error' => $error]);
