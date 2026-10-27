<?php use App\Core\View; ?>
<h1 class="h3 mb-4 text-gray-800"><?= e($title) ?></h1>

<?= View::render('admin/partials/errors', ['errors' => $errors]) ?>

<form method="POST" action="?section=projects&action=save" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
    <?= App\Core\Csrf::field() ?>
    <input type="hidden" name="id" value="<?= (int) ($project['id'] ?? 0) ?>">

    <p class="text-muted small mb-3">Champs anglais optionnels : s'ils sont vides, la version anglaise du site affiche le texte français.</p>
    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="titre">Titre <span class="badge badge-light">FR</span></label>
            <input type="text" id="titre" name="titre" class="form-control" maxlength="255" value="<?= e($project['titre'] ?? '') ?>" required>
        </div>
        <div class="form-group col-md-6">
            <label for="titre_en">Titre <span class="badge badge-light">EN</span></label>
            <input type="text" id="titre_en" name="titre_en" class="form-control" maxlength="255" value="<?= e($project['titre_en'] ?? '') ?>" lang="en">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="description">Description <span class="badge badge-light">FR</span></label>
            <textarea id="description" name="description" class="form-control" rows="5" required><?= e($project['description'] ?? '') ?></textarea>
        </div>
        <div class="form-group col-md-6">
            <label for="description_en">Description <span class="badge badge-light">EN</span></label>
            <textarea id="description_en" name="description_en" class="form-control" rows="5" lang="en"><?= e($project['description_en'] ?? '') ?></textarea>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="date">Date</label>
            <input type="date" id="date" name="date" class="form-control" value="<?= e($project['date'] ?? '') ?>">
        </div>
        <div class="form-group col-md-5">
            <label for="badge">Badge <span class="badge badge-light">FR</span> <span class="text-muted">(optionnel)</span></label>
            <input type="text" id="badge" name="badge" class="form-control" maxlength="60"
                   placeholder="Stage · 2026" value="<?= e($project['badge'] ?? '') ?>">
            <input type="text" id="badge_en" name="badge_en" class="form-control mt-2" maxlength="60" lang="en"
                   placeholder="EN : Internship · 2026" aria-label="Badge EN" value="<?= e($project['badge_en'] ?? '') ?>">
            <small class="form-text text-muted">Court texte affiché à côté du titre : contexte et année.</small>
        </div>
        <div class="form-group col-md-3">
            <label for="ordre">Ordre d'affichage</label>
            <input type="number" id="ordre" name="ordre" class="form-control" min="0" max="999"
                   value="<?= e($project['ordre'] ?? 0) ?>">
            <small class="form-text text-muted">1 = en premier. 0 = automatique (par date).</small>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="lien_demo">Lien de démo <span class="text-muted">(optionnel)</span></label>
            <input type="url" id="lien_demo" name="lien_demo" class="form-control" maxlength="255"
                   placeholder="https://…" value="<?= e($project['lien_demo'] ?? '') ?>">
        </div>
        <div class="form-group col-md-6">
            <label for="lien_code">Lien du code <span class="text-muted">(optionnel)</span></label>
            <input type="url" id="lien_code" name="lien_code" class="form-control" maxlength="255"
                   placeholder="https://github.com/…" value="<?= e($project['lien_code'] ?? '') ?>">
        </div>
    </div>
    <div class="form-group">
        <label for="image">Image</label>
        <?php if (!empty($project['image'])): ?>
            <div class="mb-2"><img src="<?= e(url('uploads/' . $project['image'])) ?>" alt="" width="160"></div>
        <?php endif; ?>
        <input type="file" id="image" name="image" class="form-control-file" accept="image/jpeg,image/png,image/gif,image/webp">
        <small class="form-text text-muted">JPG, PNG, GIF ou WebP — 2 Mo maximum<?= !empty($project['image']) ? ' — laisser vide pour garder l\'image actuelle' : '' ?></small>
    </div>

    <?= View::render('admin/partials/technologies', [
        'technologies' => $technologies,
        'selected'     => array_map('intval', array_column($project['technologies'] ?? [], 'id')),
    ]) ?>

    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="?section=projects" class="btn btn-link">Annuler</a>
</form>
