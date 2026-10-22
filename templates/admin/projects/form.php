<?php use App\Core\View; ?>
<h1 class="h3 mb-4 text-gray-800"><?= e($title) ?></h1>

<?= View::render('admin/partials/errors', ['errors' => $errors]) ?>

<form method="POST" action="?section=projects&action=save" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
    <?= App\Core\Csrf::field() ?>
    <input type="hidden" name="id" value="<?= (int) ($project['id'] ?? 0) ?>">

    <div class="form-group">
        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" class="form-control" maxlength="255" value="<?= e($project['titre'] ?? '') ?>" required>
    </div>
    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" class="form-control" rows="5" required><?= e($project['description'] ?? '') ?></textarea>
    </div>
    <div class="form-group">
        <label for="date">Date</label>
        <input type="date" id="date" name="date" class="form-control" value="<?= e($project['date'] ?? '') ?>">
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
