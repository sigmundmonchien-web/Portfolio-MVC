<?php use App\Core\View; ?>
<h1 class="h3 mb-4 text-gray-800">Compétences</h1>
<a href="?section=competences&action=create" class="btn btn-primary mb-3">Ajouter</a>

<div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead><tr><th>Ordre</th><th>Nom</th><th>Description</th><th>Technologies</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($competences as $competence): ?>
            <tr>
                <td><?= (int) $competence['ordre'] ?></td>
                <td><?= e($competence['nom']) ?></td>
                <td><?= e($competence['description'] ?? '') ?></td>
                <td><?= e(implode(', ', array_column($competence['technologies'], 'nom'))) ?></td>
                <td class="text-nowrap">
                    <a href="?section=competences&action=edit&id=<?= (int) $competence['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <?= View::render('admin/partials/delete', ['section' => 'competences', 'id' => $competence['id']]) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$competences): ?>
            <tr><td colspan="5" class="text-muted">Aucune compétence pour l'instant.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
