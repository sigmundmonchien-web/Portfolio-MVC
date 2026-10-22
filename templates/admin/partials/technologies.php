<?php
/**
 * Cases à cocher des technologies.
 * Reçoit $technologies (toutes) et $selected (identifiants cochés).
 */
?>
<div class="form-group">
    <label>Technologies</label><br>
    <?php if (!$technologies): ?>
        <span class="text-muted">Aucune technologie. <a href="?section=technologies&action=create">En ajouter une</a></span>
    <?php endif; ?>
    <?php foreach ($technologies as $technology): ?>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="technologies[]"
                   id="tech-<?= (int) $technology['id'] ?>" value="<?= (int) $technology['id'] ?>"
                   <?= in_array((int) $technology['id'], $selected, true) ? 'checked' : '' ?>>
            <label class="form-check-label" for="tech-<?= (int) $technology['id'] ?>"><?= e($technology['nom']) ?></label>
        </div>
    <?php endforeach; ?>
</div>
