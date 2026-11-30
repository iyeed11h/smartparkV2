<div class="card mt32" id="family-form">
  <h3>Nouvelle fiche famille</h3>
  <form method="post" action="<?= url('family/save') ?>" data-validate class="mt16">
    <?= csrf_field() ?>
    <div class="grid g2 gap16">
      <div class="field"><label>Nom de la famille</label>
        <input class="input" name="name" data-rule="required name" value="<?= old('name') ?>" placeholder="Famille Trabelsi">
      </div>
      <div class="field"><label>E-mail de contact</label>
        <input class="input" name="email" type="email" data-rule="email" value="<?= old('email') ?>" placeholder="famille@exemple.tn">
      </div>
      <div class="field"><label>Téléphone</label>
        <input class="input" name="phone" value="<?= old('phone') ?>" placeholder="+216 00 000 000">
      </div>
      <div class="field"><label>Adresse</label>
        <input class="input" name="address" value="<?= old('address') ?>" placeholder="Tunis, Tunisie">
      </div>
    </div>
    <div class="flex gap12 mt24">
      <button class="btn" type="submit">Enregistrer</button>
      <a class="btn outline" href="<?= url('family') ?>">Annuler</a>
    </div>
  </form>
</div>
