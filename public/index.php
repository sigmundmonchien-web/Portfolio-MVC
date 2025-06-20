<?php
require_once 'view/PublicTemplate.php';

$content = '
<section id="hero">
  <div class="hero-image">
    <img src="assets/hero.jpg" alt="Fond décran">
  </div>
  <div class="hero-content">
    <h1>Suzon Alberty</h1>
    <p>Développeuse web en formation</p>
    <a href="portfolio.php" class="btn">Voir mes projets</a>
  </div>
</section>';

echo (new PublicTemplate())->render($content);
