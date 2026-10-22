<?php use App\Core\View; ?>
<h1 class="h3 mb-4 text-gray-800"><?= e($title) ?></h1>

<?= View::render('admin/partials/errors', ['errors' => $errors]) ?>

<form method="POST" action="?section=competences&action=save" class="bg-white p-4 rounded shadow-sm">
    <?= App\Core\Csrf::field() ?>
    <input type="hidden" name="id" value="<?= (int) ($competence['id'] ?? 0) ?>">

    <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" class="form-control" maxlength="255" value="<?= e($competence['nom'] ?? '') ?>" required>
    </div>

    <?= View::render('admin/partials/technologies', [
        'technologies' => $technologies,
        'selected'     => array_map('intval', array_column($competence['technologies'] ?? [], 'id')),
    ]) ?>

    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="?section=competences" class="btn btn-link">Annuler</a>
</form>
