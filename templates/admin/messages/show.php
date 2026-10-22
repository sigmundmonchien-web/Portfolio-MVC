<?php use App\Core\View; ?>
<h1 class="h3 mb-4 text-gray-800">Message reçu</h1>

<div class="card p-4 mb-3">
    <p><strong>Nom :</strong> <?= e($message['nom']) ?></p>
    <p><strong>Email :</strong> <a href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a></p>
    <p><strong>Date :</strong> <?= e($message['date_envoi']) ?></p>
    <p class="mb-0"><strong>Message :</strong><br><?= nl2br(e($message['message'])) ?></p>
</div>

<a href="?section=messages" class="btn btn-secondary">Retour</a>
<?= View::render('admin/partials/delete', ['section' => 'messages', 'id' => $message['id'], 'confirm' => 'Supprimer ce message ?']) ?>
