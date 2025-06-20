<?php
require_once '../model/pdo.php';
require_once '../model/projectmanager.php';
require_once '../model/competencemanager.php';
require_once 'view/PublicTemplate.php';

$pdo = getPDO();
$projectManager = new ProjectManager($pdo);
$projects = $projectManager->findAll();

//  contenu dynamique 
ob_start();
?>

<section id="portfolio">
    <div class="portfolio-text-block">
        <h1>Bienvenue sur mon <em>portfolio</em></h1>
        <div class="portfolio-text-content">
            <p class="intro">
                Passionnée par le développement web, j’ai exploré mes compétences en HTML, CSS, JavaScript et PHP à travers ces projets.
            </p>
            <p class="conclusion">Bonne visite !</p>
        </div>
    </div>

    <div class="portfolio-sections">
        <?php foreach ($projects as $project): ?>
            <div class="section">
                <h2><?= htmlspecialchars($project['titre']) ?></h2>
                <p><?= nl2br(htmlspecialchars($project['description'])) ?></p>
                <?php if (!empty($project['image'])): ?>
                    <img src="../admin/uploads/<?= htmlspecialchars($project['image']) ?>" alt="Image du projet" style="max-width: 100%; height: auto;">
                <?php endif; ?>
                <p>
                    <strong>Technologies :</strong>
                    <?= implode(', ', array_map(fn($t) => htmlspecialchars($t['nom']), $project['technologies'])) ?>
                </p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php
$content = ob_get_clean();
$template = new PublicTemplate();
echo $template->render($content, "Suzon Alberty | Portfolio");
