<div class="card family-card">
  <div class="flex between center">
    <span class="badge mint">♧ <?= e(count($f['members'])) ?> membre<?= count($f['members']) > 1 ? 's' : '' ?></span>
    <span class="tiny muted"><?= e($f['created']) ?></span>
  </div>
  <h3 class="mt16"><?= e($f['name']) ?></h3>
  <p class="muted small mt8"><?= e($f['address']) ?> · <?= e($f['phone']) ?></p>
  <?php if (!empty($f['owner_name'])): ?>
    <p class="tiny muted mt8">Propriétaire (jointure users) : <strong><?= e($f['owner_name']) ?></strong></p>
  <?php endif; ?>
  <div class="family-actions flex gap8 wrap">
    <a class="btn sm" href="<?= url('family/view&id=' . rawurlencode($f['id'])) ?>">Voir la fiche →</a>
    <a class="btn outline sm" href="<?= url('family/edit&id=' . rawurlencode($f['id'])) ?>">Modifier</a>
    <a class="btn outline sm" href="<?= url('family/public&token=' . rawurlencode($f['token'])) ?>">Carte publique</a>
    <form method="post" action="<?= url('family/delete') ?>" onsubmit="return confirm('Supprimer cette fiche ?');">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= e($f['id']) ?>">
      <button class="btn ghost sm" type="submit">Supprimer</button>
    </form>
  </div>
</div>
