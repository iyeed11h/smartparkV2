<?php
/* Lecture des fiches famille dans le back office.
   Les donnees viennent de FamilyModel::allWithOwner() : jointure users <-> families. */
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Entité liée</div>
    <h1>Familles & propriétaires</h1>
    <p class="muted small">Jointure <code>users.id = families.owner_id</code> — le nom du propriétaire vient de la table <code>users</code>.</p>
  </div>
  <a class="btn outline" href="<?= url('admin') ?>">Vue d’ensemble</a>
</div>

<div class="panel mb24">
  <div class="flex center gap8 wrap">
    <span class="badge mint"><?= count($families) ?> fiche(s)</span>
    <span class="badge"><?= (int) $stats['members'] ?> membre(s)</span>
    <a class="btn sm" href="<?= url('family') ?>">Ouvrir le front famille</a>
  </div>
  <div class="divider"></div>
  <div class="table-wrap">
    <table id="families-table">
      <thead><tr><th>ID</th><th>Fiche</th><th>Propriétaire (jointure)</th><th>Membres</th><th>Contact</th><th>Créée le</th><th>Carte publique</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (empty($families)): ?>
        <tr><td colspan="8" class="table-empty">Aucune fiche famille pour le moment.</td></tr>
      <?php endif; ?>
      <?php foreach ($families as $f): ?>
        <tr>
          <td class="muted">#<?= e($f['id']) ?></td>
          <td><strong><?= e($f['name']) ?></strong></td>
          <td><?= e($f['owner_name']) ?> <span class="badge">user #<?= e($f['owner_id']) ?></span></td>
          <td><?= count($f['members']) ?></td>
          <td class="muted small"><?= e($f['email'] ?: '—') ?></td>
          <td class="muted small"><?= e($f['created']) ?></td>
          <td>
            <?php if ($f['token'] !== ''): ?>
              <a class="btn outline sm" href="<?= url('family/public&token=' . rawurlencode($f['token'])) ?>">Voir</a>
            <?php else: ?>
              <span class="muted">—</span>
            <?php endif; ?>
          </td>
          <td class="flex gap8 wrap">
            <a class="btn outline sm" href="<?= url('admin/families/edit&id=' . rawurlencode($f['id'])) ?>">Modifier</a>
            <form method="post" action="<?= url('admin/families/delete') ?>" onsubmit="return confirm('Supprimer cette fiche ?');">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= e($f['id']) ?>">
              <button class="btn ghost sm" type="submit">Supprimer</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
