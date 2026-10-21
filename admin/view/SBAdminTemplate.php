<?php

class SBAdminTemplate {

    // Bouton "Supprimer" = petit formulaire POST avec jeton CSRF (jamais un simple lien GET)
    public static function deleteButton(string $section, int $id, string $confirm = 'Supprimer ?'): string {
        return "<form method='POST' action='?section=" . urlencode($section) . "&action=delete' class='d-inline'"
             . " onsubmit='return confirm(" . htmlspecialchars(json_encode($confirm), ENT_QUOTES) . ")'>"
             . Csrf::field()
             . "<input type='hidden' name='id' value='" . $id . "'>"
             . "<button type='submit' class='btn btn-danger btn-sm'>Supprimer</button>"
             . "</form>";
    }

    public function printPage($content, $title = "Tableau de bord") {
        //capture tout le htlm qui suit
        ob_start(); ?> 

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
    <title><?= htmlspecialchars($title) ?></title>
    <link href="assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="assets/sb-admin-2/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">

<div id="wrapper">

  

<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Branding -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="../index.php?action=list">
        <div class="sidebar-brand-text mx-3">Mon Portfolio</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Section Projets -->
    <div class="sidebar-heading">Projets</div>
    <li class="nav-item">
        <a class="nav-link" href="?action=list"><i class="fas fa-list"></i> Liste des projets</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="?action=create"><i class="fas fa-plus"></i> Ajouter un projet</a>
    </li>

    <hr class="sidebar-divider">

    <!-- Section Compétences -->
    <div class="sidebar-heading">Compétences</div>
    <li class="nav-item">
        <a class="nav-link" href="?section=competences&action=list"><i class="fas fa-brain"></i> Liste des compétences</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="?section=competences&action=create"><i class="fas fa-plus-circle"></i> Ajouter une compétence</a>
    </li>

    <hr class="sidebar-divider">

    <!-- Section Technologies -->
    <div class="sidebar-heading">Technologies</div>
    <li class="nav-item">
        <a class="nav-link" href="?section=technologies&action=list"><i class="fas fa-microchip"></i> Liste des technologies</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="?section=technologies&action=create"><i class="fas fa-plus-circle"></i> Ajouter une technologie</a>
    </li>

    <hr class="sidebar-divider">

    <!-- Section Messages -->
    <div class="sidebar-heading">Messages</div>
    <li class="nav-item">
        <a class="nav-link" href="index.php?section=messages&action=list"><i class="fas fa-envelope"></i> Voir les messages</a>
    </li>

    <hr class="sidebar-divider">
<div class="sidebar-heading">Session</div>

<li class="nav-item">
    <a class="nav-link text-white" href="security/logout.php">
        <i class="fas fa-sign-out-alt"></i> Se déconnecter
    </a>
</li>


</ul>



    <!-- Content -->
    <div id="content" class="p-4">
        <?= $content ?>
    </div>
</div>

<script src="assets/sb-admin-2/vendor/jquery/jquery.min.js"></script>
<script src="assets/sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/sb-admin-2/js/sb-admin-2.min.js"></script>

</body>
</html>

<?php
        return ob_get_clean();
    }
}
