<?php use App\Core\View; ?>
<h1 class="h3 mb-4 text-gray-800">Projets</h1>
<a href="?section=projects&action=create" class="btn btn-primary mb-3">Ajouter</a>

<div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead>
        <tr><th>Titre</th><th>Description</th><th>Date</th><th>Technologies</th><th>Image</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($projects as $project): ?>
            <tr>
                <td><?= e($project['titre']) ?></td>
                <td><?= nl2br(e($project['description'])) ?></td>
                <td><?= e($project['date']) ?></td>
                <td><?= e(implode(', ', array_column($project['technologies'], 'nom'))) ?></td>
                <td>
                    <?php if (empty($project['image'])): ?>
                        <span class="text-muted">Aucune image</span>
                    <?php elseif (is_file(App\Service\FileUploader::DIR . '/' . $project['image'])): ?>
                        <img src="<?= e(url('uploads/' . $project['image'])) ?>" alt="" width="100">
                    <?php else: ?>
                        <span class="text-danger">Image manquante</span>
                    <?php endif; ?>
                </td>
                <td class="text-nowrap">
                    <a href="?section=projects&action=edit&id=<?= (int) $project['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <?= View::render('admin/partials/delete', ['section' => 'projects', 'id' => $project['id']]) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$projects): ?>
            <tr><td colspan="6" class="text-muted">Aucun projet pour l'instant.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
