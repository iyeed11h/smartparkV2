<?php
$f = $family;
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Entité liée</div>
    <h1>Modifier la famille #<?= e($f['id']) ?></h1>
    <p class="muted small">Propriétaire : <strong><?= e($f['owner_name']) ?></strong> (user #<?= e($f['owner_id']) ?>).</p>
  </div>
  <a class="btn outline" href="<?= url('admin/families') ?>">← Familles</a>
</div>

<?= flash_html() ?>

<div class="panel mb24">
  <form method="post" action="<?= url('admin/families/update') ?>" data-validate>
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= e($f['id']) ?>">
    <div class="grid g2 gap16">
      <div class="field"><label>Nom de la famille</label>
        <input class="input" name="name" data-rule="required name" value="<?= e($f['name']) ?>"></div>
      <div class="field"><label>E-mail de contact</label>
        <input class="input" name="email" type="email" data-rule="email" value="<?= e($f['email']) ?>"></div>
      <div class="field"><label>Téléphone</label>
        <input class="input" name="phone" value="<?= e($f['phone']) ?>"></div>
      <div class="field"><label>Adresse</label>
        <input class="input" name="address" value="<?= e($f['address']) ?>"></div>
    </div>
    <div class="flex gap12 mt24">
      <button class="btn" type="submit">Mettre à jour</button>
      <a class="btn outline" href="<?= url('admin/families') ?>">Annuler</a>
    </div>
  </form>
</div>
