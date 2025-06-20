<?php
require_once '../model/pdo.php';
require_once '../model/messagemanager.php';
require_once 'view/PublicTemplate.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        try {
            $pdo = getPDO();
            $manager = new MessageManager($pdo);
            $manager->create($name, $email, $message);
            $success = true;
        } catch (Exception $e) {
            $error = "Une erreur est survenue : " . $e->getMessage();
        }
    } else {
        $error = "Tous les champs sont requis.";
    }
}

ob_start();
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
                <input type="text" id="name" name="name" required>

                <label for="email">Email :</label>
                <input type="email" id="email" name="email" required>

                <label for="message">Message :</label>
                <textarea id="message" name="message" rows="5" required></textarea>

                <button type="submit" class="btn">Envoyer</button>
            </form>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
$template = new PublicTemplate();
echo $template->render($content, "Suzon Alberty | Contact");
