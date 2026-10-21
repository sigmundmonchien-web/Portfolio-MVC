<?php
require_once __DIR__.'/../model/pdo.php';
require_once __DIR__.'/../model/competencemanager.php';
//require_once __DIR__.


$pdo = getPDO();
$competenceManager = new CompetenceManager($pdo);
$competences = $competenceManager->findAll();


?>

<section id="services">
    <div class="header-intro-wrapper">
        <div class="header-container">
            <h1>MES SERVICES</h1>
        </div>
        <p class="intro">
            En tant que développeuse web en formation, je propose des services adaptés aux besoins de projets en création ou en amélioration.
        </p>
    </div>

    <div class="services-container">
        <?php foreach ($competences as $competence): ?>
            <div class="service">
                <h2><?= htmlspecialchars($competence['nom']) ?></h2>
                <p>
                    <strong>Technologies :</strong>
                    <?= implode(', ', array_map(fn($t) => htmlspecialchars($t['nom']), $competence['technologies'])) ?>
                </p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php
// On récupère le contenu HTML


