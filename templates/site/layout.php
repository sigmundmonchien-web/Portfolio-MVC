<?php /** Layout du site public. Reçoit $title, $page et $content. */ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Portfolio de Suzon Alberty, développeuse web">
  <title><?= e($title) ?> · Suzon Alberty | Portfolio</title>
  <link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>">
</head>
<body>
  <header>
    <a href="<?= e(url()) ?>" class="mylogo">
      <img src="<?= e(url('assets/logo-initiales.svg')) ?>" alt="Retour à l'accueil - Logo avec initiales">
    </a>

    <input type="checkbox" id="menu-toggle" class="menu-toggle">
    <label for="menu-toggle" class="hamburger" aria-label="Menu mobile">
      <span class="hamburger-line"></span>
      <span class="hamburger-line"></span>
      <span class="hamburger-line"></span>
    </label>

    <nav>
      <ul>
        <?php foreach (['home' => 'Accueil', 'about' => 'À propos', 'services' => 'Services', 'portfolio' => 'Portfolio', 'contact' => 'Contact'] as $key => $label): ?>
          <li><a href="<?= e(url($key === 'home' ? '' : '?page=' . $key)) ?>"<?= $page === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </header>

  <main class="main-container">
    <?= $content /* déjà échappé dans le template de la page */ ?>
  </main>

  <footer>
    <div class="footer-left">
      <p>&copy; <?= date('Y') ?> Suzon Alberty. Tous droits réservés.</p>
    </div>
    <div class="footer-right">
      <a href="https://github.com/sigmundmonchien-web" target="_blank" rel="noopener">GitHub</a>
      <a href="mailto:alberty_s@live.be">Email</a>
    </div>
  </footer>
</body>
</html>
