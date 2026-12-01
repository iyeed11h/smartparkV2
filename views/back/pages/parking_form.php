<?php $editing = $parking !== null; ?>
<div class="page-head"><div><div class="eyebrow">Back office · Parking</div><h1><?= $editing ? 'Modifier le parking' : 'Nouveau parking' ?></h1></div><a class="btn outline" href="<?= url('admin/parkings') ?>">← Retour</a></div>
<div class="card" style="max-width:760px">
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="<?= url('admin/parkings/save') ?>" data-validate>
  <?= csrf_field() ?><?php if ($editing): ?><input type="hidden" name="id" value="<?= (int) $parking['id'] ?>"><?php endif; ?>
  <div class="field mb16"><label for="parking-name">Nom</label><input class="input" id="parking-name" name="name" maxlength="120" required value="<?= $editing ? e($parking['name']) : '' ?>"></div>
  <div class="field mb16"><label for="parking-address">Adresse</label><input class="input" id="parking-address" name="address" maxlength="190" required value="<?= $editing ? e($parking['address']) : '' ?>"></div>
  <div class="field mb16"><label for="parking-city">Ville</label><input class="input" id="parking-city" name="city" maxlength="100" required value="<?= $editing ? e($parking['city']) : '' ?>"></div>
  <div class="field mb16"><label for="parking-description">Description</label><textarea class="input" id="parking-description" name="description" maxlength="2000"><?= $editing ? e($parking['description']) : '' ?></textarea></div>
  <div class="field mb24"><label for="parking-status">Statut</label><select class="input" id="parking-status" name="status" required><option value="Active" <?= !$editing || $parking['status'] === 'Active' ? 'selected' : '' ?>>Actif</option><option value="Inactive" <?= $editing && $parking['status'] === 'Inactive' ? 'selected' : '' ?>>Inactif</option></select></div>
  <button class="btn" type="submit">Enregistrer</button>
</form></div>
