<section id="portfolio">
    <div class="portfolio-text-block">
        <h1>Bienvenue sur mon <em>portfolio</em></h1>
        <div class="portfolio-text-content">
            <p class="intro">
                Passionnée par le développement web, j'ai exploré mes compétences en HTML, CSS, JavaScript et PHP à travers ces projets.
            </p>
            <p class="conclusion">Bonne visite !</p>
        </div>
    </div>

    <div class="portfolio-sections">
        <?php foreach ($projects as $project): ?>
            <div class="section">
                <h2><?= e($project['titre']) ?></h2>
                <p><?= nl2br(e($project['description'])) ?></p>
                <?php if (!empty($project['image'])): ?>
                    <img src="<?= e(url('uploads/' . $project['image'])) ?>" alt="Aperçu du projet <?= e($project['titre']) ?>" style="max-width: 100%; height: auto;">
                <?php endif; ?>
                <?php if ($project['technologies']): ?>
                    <p><strong>Technologies :</strong> <?= e(implode(', ', array_column($project['technologies'], 'nom'))) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
