<?php

//affiche un formulaire de login
//vérifie le mot de passe en base
//appelle $security->login(...) si c’est correct ou affiche erreur


require_once __DIR__ . '/../../model/pdo.php';
require_once __DIR__ . '/../../model/csrf.php';
require_once __DIR__ . '/../../model/throttle.php';
require_once __DIR__ . '/tokenprovider.php';
require_once __DIR__ . '/security.php';

Csrf::init(); // démarre la session avant tout affichage
$security = new Security(new TokenProvider());

// Déjà connectée : direction l'admin
if ($security->isLoggedIn()) {
    header('Location: ../index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::check();
    $pdo = getPDO();

    // 5 tentatives ratées par 15 minutes et par IP, ensuite on bloque
    $throttle = new Throttle($pdo, 'login', 5, 15 * 60);

    if ($throttle->isBlocked()) {
        $error = "Trop de tentatives. Réessaie dans {$throttle->minutesLeft()} minutes.";
    } else {
        $username = (string) ($_POST['username'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        // Récupération de l'utilisateur depuis la base
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Connexion OK => création cookie avec token, compteur remis à zéro
            $throttle->clear();
            session_regenerate_id(true);
            $security->login(['id' => $user['id'], 'username' => $user['username']]);

            header('Location: ../index.php');
            exit;
        }

        $throttle->hit();
        // Message volontairement vague : on ne dit pas si c'est l'utilisateur ou le mot de passe
        $error = "Identifiants incorrects.";
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
    <title>Connexion</title>
    <link href="../assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="../assets/sb-admin-2/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-primary">

<div class="container">
    <!-- Card de connexion centrée -->
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-body">
                    <h4 class="text-center mb-4">Connexion à l'administration</h4>

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <?= Csrf::field() ?>
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Nom d'utilisateur</label>
                            <input type="text" name="username" class="form-control" autocomplete="username" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Mot de passe</label>
                            <input type="password" name="password" class="form-control" autocomplete="current-password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../assets/sb-admin-2/vendor/jquery/jquery.min.js"></script>
<script src="../assets/sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../assets/sb-admin-2/js/sb-admin-2.min.js"></script>
</body>
</html>
