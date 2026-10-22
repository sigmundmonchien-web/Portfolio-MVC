<section id="services">
    <div class="header-intro-wrapper">
        <div class="header-container">
            <h1>MES SERVICES</h1>
        </div>
        <p class="intro">
            En tant que développeuse web, je propose des services adaptés aux besoins de projets en création ou en amélioration.
        </p>
    </div>

    <div class="services-container">
        <?php foreach ($competences as $competence): ?>
            <div class="service">
                <h2><?= e($competence['nom']) ?></h2>
                <?php if ($competence['technologies']): ?>
                    <p><strong>Technologies :</strong> <?= e(implode(', ', array_column($competence['technologies'], 'nom'))) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
