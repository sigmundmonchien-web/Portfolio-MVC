<?php
class PublicTemplate {
  private $baseUrl;
    public function __construct(string $baseUrl = '/portfoliodynamique/') {
        $this->baseUrl = $baseUrl;
    }
    public function render(string $content, string $title = "Suzon Alberty | Portfolio"): string {
        ob_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Portfolio de Suzon Alberty, développeuse web">
  <title><?= htmlspecialchars($title) ?></title>
  <link rel="stylesheet" href="<?= $this->baseUrl ?>public/style/style.css">
</head>

<body>
  <header>
    <a href="<?= $this->baseUrl ?>" class="mylogo">
      <img src="/assets/logo-initiales.svg" alt="Retour à l'accueil - Logo avec initiales">
    </a>

    <input type="checkbox" id="menu-toggle" class="menu-toggle">
    <label for="menu-toggle" class="hamburger" aria-label="Menu mobile">
      <span class="hamburger-line"></span>
      <span class="hamburger-line"></span>
      <span class="hamburger-line"></span>
    </label>

    <nav>
      <ul>
        <li><a href="<?= $this->baseUrl ?>">Accueil</a></li>
        <li><a href="<?= $this->baseUrl ?>?page=about">À propos</a></li>
        <li><a href="<?= $this->baseUrl ?>?page=services">Services</a></li>
        <li><a href="<?= $this->baseUrl ?>?page=portfolio">Portfolio</a></li>
        <li><a href="<?= $this->baseUrl ?>?page=contact">Contact</a></li>
        

      </ul>
    </nav>
  </header>

  <main class="main-container">
    <?= $content ?> 
  </main>

  <footer>
    <div class="footer-left">
      <p>&copy; <?= date('Y') ?> Suzon Alberty. Tous droits réservés.</p>
    </div>
    <div class="footer-right">
      <a href="https://git.bes-webdeveloper-seraing.be/alberty" target="_blank">GitLab</a>
      <a href="mailto:alberty_s@live.be">Email</a>
    </div>
  </footer>
</body>
</html>
<?php
        return ob_get_clean();
    }
}
