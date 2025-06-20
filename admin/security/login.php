<?php

//affiche un formulaire de login
//vérifie le mot de passe en base
//appelle $security->login(...) si c’est correct ou affiche erreur


require_once '../../model/pdo.php';
require_once 'tokenprovider.php';
require_once 'security.php';



$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = getPDO();

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Récupération de l'utilisateur depuis la base
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");

    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Connexion OK => création cookie avec token
        $provider = new TokenProvider();
        $security = new Security($provider);
        $security->login(['id' => $user['id'], 'username' => $user['username']]);

        header('Location: ../index.php');
        exit;
    } else {
        $error = "Identifiants incorrects.";
    }
}

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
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
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Nom d'utilisateur</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Mot de passe</label>
                            <input type="password" name="password" class="form-control" required>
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
