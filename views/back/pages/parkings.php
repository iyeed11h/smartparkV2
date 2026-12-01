<?= flash_html() ?>
<div class="page-head"><div><div class="eyebrow">Back office · Gestion</div><h1>Parkings</h1><p class="muted small">Les places sont liées à leur parking par <code>parking_spots.parking_id</code>.</p></div><a class="btn" href="<?= url('admin/parkings/create') ?>">＋ Nouveau parking</a></div>
<?php if (!$dbReady): ?><div class="alert alert-error">MySQL est indisponible. Démarrez le service et importez <code>database.sql</code>.</div><?php endif; ?>
<div class="panel table-wrap"><table><thead><tr><th>Parking</th><th>Ville</th><th>Places</th><th>Statut</th><th>Actions</th></tr></thead><tbody>
<?php if (empty($parkings)): ?><tr><td colspan="5" class="table-empty">Aucun parking enregistré.</td></tr><?php endif; ?>
<?php foreach ($parkings as $parking): ?>
<tr>
  <td><strong><?= e($parking['name']) ?></strong><div class="muted tiny"><?= e($parking['address']) ?></div></td>
  <td><?= e($parking['city']) ?></td>
  <td><a class="btn outline sm" href="<?= url('admin/parking-spots&parking_id=' . (int) $parking['id']) ?>"><?= (int) $parking['spots_total'] ?> · Gérer les places</a></td>
  <td><span class="badge <?= $parking['status'] === 'Active' ? 'mint' : '' ?>"><?= e($parking['status']) ?></span></td>
  <td><div class="flex gap8 wrap">
    <a class="btn outline sm" href="<?= url('admin/parkings/edit&id=' . (int) $parking['id']) ?>">Modifier</a>
    <form method="post" action="<?= url('admin/parkings/delete') ?>" data-confirm="Supprimer ce parking et ses places ?">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $parking['id'] ?>"><button class="btn ghost sm danger" type="submit">Supprimer</button>
    </form>
  </div></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
