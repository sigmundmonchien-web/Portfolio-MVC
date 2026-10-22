<?php use App\Core\View; ?>
<h1 class="h3 mb-4 text-gray-800"><?= e($title) ?></h1>

<?= View::render('admin/partials/errors', ['errors' => $errors]) ?>

<form method="POST" action="?section=technologies&action=save" class="bg-white p-4 rounded shadow-sm">
    <?= App\Core\Csrf::field() ?>
    <input type="hidden" name="id" value="<?= (int) ($technology['id'] ?? 0) ?>">

    <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" class="form-control" maxlength="255" value="<?= e($technology['nom'] ?? '') ?>" required>
    </div>

    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="?section=technologies" class="btn btn-link">Annuler</a>
</form>
