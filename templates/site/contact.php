<section id="contact">
    <div class="contact-container">

        <div class="contact-info">
            <h1>Me Contacter</h1>
            <p class="intro">Vous avez un projet, une question ou envie d'échanger ?</p>

            <p>📧 <strong>Email :</strong> <a href="mailto:alberty_s@live.be">alberty_s@live.be</a></p>
            <p>📂 <strong>GitHub :</strong> <a href="https://github.com/sigmundmonchien-web" target="_blank" rel="noopener">github.com/sigmundmonchien-web</a></p>
        </div>

        <div class="contact-form">
            <p class="form-intro">Ou laissez-moi un message via le formulaire ci-dessous :</p>

            <?php if ($success): ?>
                <div class="alert alert-success">Merci pour votre message ! Je vous répondrai dès que possible.</div>
            <?php endif; ?>
            <?php foreach ($errors as $error): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endforeach; ?>

            <form method="POST" action="<?= e(url('?page=contact')) ?>">
                <?= App\Core\Csrf::field() ?>

                <label for="nom">Nom :</label>
                <input type="text" id="nom" name="nom" maxlength="100" value="<?= e($old['nom']) ?>" required>

                <label for="email">Email :</label>
                <input type="email" id="email" name="email" maxlength="255" value="<?= e($old['email']) ?>" required>

                <label for="message">Message :</label>
                <textarea id="message" name="message" rows="5" minlength="10" maxlength="5000" required><?= e($old['message']) ?></textarea>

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
