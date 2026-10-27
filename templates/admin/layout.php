<?php
/** Layout de l'admin (SB Admin 2). Reçoit $title et $content. */
$section = $_GET['section'] ?? 'projects';
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($title ?? 'Tableau de bord') ?> · Administration</title>
    <link href="sb-admin-2/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="sb-admin-2/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">
<div id="wrapper">

    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="./">
            <div class="sidebar-brand-text mx-3">Mon Portfolio</div>
        </a>

        <?php
        $menu = [
            'projects'     => ['Projets', 'fa-folder-open', 'Ajouter un projet'],
            'competences'  => ['Compétences', 'fa-brain', 'Ajouter une compétence'],
            'technologies' => ['Technologies', 'fa-microchip', 'Ajouter une technologie'],
            'messages'     => ['Messages', 'fa-envelope', null],
        ];
        foreach ($menu as $key => [$label, $icon, $addLabel]): ?>
            <hr class="sidebar-divider">
            <div class="sidebar-heading"><?= e($label) ?></div>
            <li class="nav-item<?= $section === $key ? ' active' : '' ?>">
                <a class="nav-link" href="?section=<?= $key ?>"><i class="fas <?= $icon ?>"></i> <span>Liste</span></a>
            </li>
            <?php if ($addLabel): ?>
                <li class="nav-item">
                    <a class="nav-link" href="?section=<?= $key ?>&action=create"><i class="fas fa-plus"></i> <span><?= e($addLabel) ?></span></a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>

        <hr class="sidebar-divider">
        <?php if ($siteUrl = App\Core\Config::get('site_url')): ?>
            <li class="nav-item">
                <a class="nav-link" href="<?= e($siteUrl) ?>" target="_blank" rel="noopener"><i class="fas fa-external-link-alt"></i> <span>Voir le portfolio</span></a>
            </li>
        <?php endif; ?>
        <li class="nav-item">
            <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Se déconnecter</span></a>
        </li>
    </ul>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content" class="p-4">
            <?php if ($flash): ?>
                <div class="alert alert-success"><?= e($flash) ?></div>
            <?php endif; ?>
            <?= $content ?>
        </div>
    </div>
</div>

<script src="sb-admin-2/vendor/jquery/jquery.min.js"></script>
<script src="sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="sb-admin-2/js/sb-admin-2.min.js"></script>
</body>
</html>
