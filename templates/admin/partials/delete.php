<?php
/**
 * Bouton "Supprimer" = petit formulaire POST avec jeton CSRF (jamais un simple lien GET).
 * Reçoit $section, $id et éventuellement $confirm.
 */
?>
<form method="POST" action="?section=<?= e($section) ?>&action=delete" class="d-inline"
      onsubmit="return confirm(<?= e(json_encode($confirm ?? 'Supprimer ?')) ?>)">
    <?= App\Core\Csrf::field() ?>
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
</form>
