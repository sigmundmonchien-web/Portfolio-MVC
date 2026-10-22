<?php use App\Core\View; ?>
<h1 class="h3 mb-4 text-gray-800">Messages reçus</h1>

<div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead><tr><th>Nom</th><th>Email</th><th>Message</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($messages as $message): ?>
            <tr>
                <td><?= e($message['nom']) ?></td>
                <td><a href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a></td>
                <td><?= e(mb_strimwidth($message['message'], 0, 120, '…')) ?></td>
                <td class="text-nowrap"><?= e($message['date_envoi']) ?></td>
                <td class="text-nowrap">
                    <a href="?section=messages&action=show&id=<?= (int) $message['id'] ?>" class="btn btn-info btn-sm">Voir</a>
                    <?= View::render('admin/partials/delete', [
                        'section' => 'messages',
                        'id'      => $message['id'],
                        'confirm' => 'Supprimer ce message ?',
                    ]) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$messages): ?>
            <tr><td colspan="5" class="text-muted">Aucun message.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
