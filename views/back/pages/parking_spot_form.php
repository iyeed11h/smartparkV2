<?php $editing = $spot !== null; ?>
<div class="page-head"><div><div class="eyebrow">Back office · <?= e($parking['name']) ?></div><h1><?= $editing ? 'Modifier la place' : 'Nouvelle place' ?></h1></div><a class="btn outline" href="<?= url('admin/parking-spots&parking_id=' . (int) $parking['id']) ?>">← Retour aux places</a></div>
<div class="card" style="max-width:760px">
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="<?= url('admin/parking-spots/save') ?>" data-validate>
<?= csrf_field() ?><input type="hidden" name="parking_id" value="<?= (int) $parking['id'] ?>"><?php if ($editing): ?><input type="hidden" name="id" value="<?= (int) $spot['id'] ?>"><?php endif; ?>
<div class="field mb16"><label for="spot-label">Numéro de place</label><input class="input" id="spot-label" name="label" maxlength="12" pattern="[A-Za-z0-9-]{1,12}" required value="<?= $editing ? e($spot['label']) : '' ?>" placeholder="A-01"></div>
<div class="field mb16"><label for="spot-level">Niveau (-3 à 20)</label><input class="input" id="spot-level" name="level" type="number" min="-3" max="20" step="1" required value="<?= $editing ? (int) $spot['level'] : '0' ?>"></div>
<div class="field mb16"><label for="spot-rate">Tarif horaire (DT)</label><input class="input" id="spot-rate" name="hourly_rate" type="number" min="0.1" max="1000" step="0.001" required value="<?= $editing ? e($spot['hourly_rate']) : '1.000' ?>"></div>
<div class="field mb24"><label for="spot-status">Statut</label><select class="input" id="spot-status" name="status" required><option value="Active" <?= !$editing || $spot['status'] === 'Active' ? 'selected' : '' ?>>Actif</option><option value="Inactive" <?= $editing && $spot['status'] === 'Inactive' ? 'selected' : '' ?>>Inactif</option></select></div>
<button class="btn" type="submit">Enregistrer</button></form></div>
