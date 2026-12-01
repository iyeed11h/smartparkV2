<?= flash_html() ?>
<div class="page-head"><div><div class="eyebrow">Back office · Places jointes au parking</div><h1><?= e($parking['name']) ?> — places</h1><p class="muted small">Chaque place dépend d’un parking et son libellé doit être unique dans ce parking.</p></div><div class="flex gap8 wrap"><a class="btn" href="<?= url('admin/parking-spots/create&parking_id=' . (int) $parking['id']) ?>">＋ Nouvelle place</a><a class="btn outline" href="<?= url('admin/parkings') ?>">Parkings</a></div></div>
<div class="panel table-wrap"><table><thead><tr><th>Place</th><th>Niveau</th><th>Tarif/h</th><th>Statut</th><th>Actions</th></tr></thead><tbody>
<?php if (empty($spots)): ?><tr><td colspan="5" class="table-empty">Aucune place dans ce parking.</td></tr><?php endif; ?>
<?php foreach ($spots as $spot): ?><tr>
<td><strong><?= e($spot['label']) ?></strong></td><td><?= (int) $spot['level'] ?></td><td><?= number_format((float) $spot['hourly_rate'], 3, ',', ' ') ?> DT</td><td><?= e($spot['status']) ?></td>
<td><div class="flex gap8"><a class="btn outline sm" href="<?= url('admin/parking-spots/edit&id=' . (int) $spot['id']) ?>">Modifier</a>
<form method="post" action="<?= url('admin/parking-spots/delete') ?>" data-confirm="Supprimer cette place ?">
<?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $spot['id'] ?>"><input type="hidden" name="parking_id" value="<?= (int) $parking['id'] ?>"><button class="btn ghost sm danger" type="submit">Supprimer</button></form></div></td>
</tr><?php endforeach; ?>
</tbody></table></div>
