<?php
$editing = isset($editing) ? $editing : null;
$action  = $editing ? 'family/update' : 'family/save';
$value   = function ($key) use ($editing) {
    return $editing && isset($editing[$key]) ? e($editing[$key]) : old($key);
};
?>
<div class="card mt32" id="family-form">
  <h3><?= $editing ? 'Modifier la fiche' : 'Nouvelle fiche famille' ?></h3>
  <form method="post" action="<?= url($action) ?>" data-validate class="mt16">
    <?= csrf_field() ?>
    <?php if ($editing): ?>
      <input type="hidden" name="id" value="<?= e($editing['id']) ?>">
    <?php endif; ?>
    <div class="grid g2 gap16">
      <div class="field"><label>Nom de la famille</label>
        <input class="input" name="name" data-rule="required name" value="<?= $value('name') ?>" placeholder="Famille Trabelsi">
      </div>
      <div class="field"><label>E-mail de contact</label>
        <input class="input" name="email" type="email" data-rule="email" value="<?= $value('email') ?>" placeholder="famille@exemple.tn">
      </div>
      <div class="field"><label>Téléphone</label>
        <input class="input" name="phone" value="<?= $value('phone') ?>" placeholder="+216 00 000 000">
      </div>
      <div class="field"><label>Adresse</label>
        <input class="input" name="address" value="<?= $value('address') ?>" placeholder="Tunis, Tunisie">
      </div>
    </div>
    <div class="flex gap12 mt24">
      <button class="btn" type="submit"><?= $editing ? 'Mettre à jour' : 'Enregistrer' ?></button>
      <a class="btn outline" href="<?= url('family') ?>">Annuler</a>
    </div>
  </form>
</div>
