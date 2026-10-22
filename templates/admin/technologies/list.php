<?php use App\Core\View; ?>
<h1 class="h3 mb-4 text-gray-800">Technologies</h1>
<a href="?section=technologies&action=create" class="btn btn-primary mb-3">Ajouter</a>

<div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead><tr><th>Nom</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($technologies as $technology): ?>
            <tr>
                <td><?= e($technology['nom']) ?></td>
                <td class="text-nowrap">
                    <a href="?section=technologies&action=edit&id=<?= (int) $technology['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <?= View::render('admin/partials/delete', [
                        'section' => 'technologies',
                        'id'      => $technology['id'],
                        'confirm' => 'Supprimer cette technologie ? Elle sera retirée des projets et compétences qui l\'utilisent.',
                    ]) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$technologies): ?>
            <tr><td colspan="2" class="text-muted">Aucune technologie pour l'instant.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
