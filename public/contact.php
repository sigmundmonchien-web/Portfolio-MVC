<?php
require_once __DIR__ . '/../model/pdo.php';
require_once __DIR__ . '/../model/messagemanager.php';
require_once __DIR__ . '/../model/throttle.php';
require_once __DIR__ . '/view/PublicTemplate.php';

$success = false;
$error = '';
$old = ['nom' => '', 'email' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'nom'     => trim($_POST['name'] ?? ''),
        'email'   => trim($_POST['email'] ?? ''),
        'message' => trim($_POST['message'] ?? ''),
        'website' => $_POST['website'] ?? '',
    ];
    $pdo = getPDO();
    $throttle = new Throttle($pdo, 'contact', 5, 3600); // 5 messages par heure et par IP

    if ($throttle->isBlocked()) {
        $error = "Trop de messages envoyés. Réessaie dans {$throttle->minutesLeft()} minutes.";
    } elseif ($errors = MessageManager::validate($old)) {
        $error = implode(' ', $errors);
    } else {
        try {
            (new MessageManager($pdo))->create($old['nom'], $old['email'], $old['message']);
            $throttle->hit();
            $success = true;
            $old = ['nom' => '', 'email' => '', 'message' => ''];
        } catch (Exception $e) {
            error_log($e->getMessage()); // le détail technique va dans les logs, pas à l'écran
            $error = "Une erreur est survenue, ton message n'a pas pu être envoyé.";
        }
    }
}


?>

<section id="contact">
    <div class="contact-container">

        <div class="contact-info">
            <h1>Me Contacter</h1>
            <p class="intro">Vous avez un projet, une question ou envie d’échanger ?</p>

            <p>📧 <strong>Email :</strong> <a href="mailto:alberty_s@live.be">alberty_s@live.be</a></p>
            <p>📂 <strong>GitLab :</strong> <a href="https://git.bes-webdeveloper-seraing.be/alberty" target="_blank">https://git.bes-webdeveloper-seraing.be/alberty</a></p>
            <p>🌍 <strong>Portfolio :</strong> <a href="https://monportfolio.com" target="_blank">monportfolio.com</a></p>
        </div>

        <div class="contact-form">
            <p class="form-intro">Ou laissez-moi un message via le formulaire ci-dessous :</p>

            <?php if ($success): ?>
                <div class="alert alert-success">Merci pour votre message ! Je vous répondrai dès que possible.</div>
            <?php elseif ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <label for="name">Nom :</label>
                <input type="text" id="name" name="name" maxlength="100" value="<?= htmlspecialchars($old['nom']) ?>" required>

                <label for="email">Email :</label>
                <input type="email" id="email" name="email" maxlength="255" value="<?= htmlspecialchars($old['email']) ?>" required>

                <label for="message">Message :</label>
                <textarea id="message" name="message" rows="5" minlength="10" maxlength="5000" required><?= htmlspecialchars($old['message']) ?></textarea>

                <!-- Pot de miel anti-spam : caché aux humains, ne pas remplir -->
                <div style="position:absolute;left:-10000px;" aria-hidden="true">
                    <label for="website">Ne pas remplir</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <button type="submit" class="btn">Envoyer</button>
            </form>
        </div>
    </div>
</section>

<?php

