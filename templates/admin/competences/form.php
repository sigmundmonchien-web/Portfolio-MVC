<?php use App\Core\View; ?>
<h1 class="h3 mb-4 text-gray-800"><?= e($title) ?></h1>

<?= View::render('admin/partials/errors', ['errors' => $errors]) ?>

<form method="POST" action="?section=competences&action=save" class="bg-white p-4 rounded shadow-sm">
    <?= App\Core\Csrf::field() ?>
    <input type="hidden" name="id" value="<?= (int) ($competence['id'] ?? 0) ?>">

    <div class="form-row">
        <div class="form-group col-md-9">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" class="form-control" maxlength="255" value="<?= e($competence['nom'] ?? '') ?>" required>
        </div>
        <div class="form-group col-md-3">
            <label for="ordre">Ordre d'affichage</label>
            <input type="number" id="ordre" name="ordre" class="form-control" min="0" max="999" value="<?= e($competence['ordre'] ?? 0) ?>">
            <small class="form-text text-muted">1 = en premier. 0 = automatique (alphabétique).</small>
        </div>
    </div>
    <div class="form-group">
        <label for="description">Description <span class="text-muted">(optionnel)</span></label>
        <textarea id="description" name="description" class="form-control" rows="3" maxlength="500"><?= e($competence['description'] ?? '') ?></textarea>
        <small class="form-text text-muted">Une ou deux phrases : ce que tu sais faire concrètement dans ce domaine. 500 caractères maximum.</small>
    </div>

    <?= View::render('admin/partials/technologies', [
        'technologies' => $technologies,
        'selected'     => array_map('intval', array_column($competence['technologies'] ?? [], 'id')),
    ]) ?>

    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="?section=competences" class="btn btn-link">Annuler</a>
</form>
