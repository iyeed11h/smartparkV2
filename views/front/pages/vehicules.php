<?php
/** Vue MVC générée depuis views/front/vehicules.html — layout views/front/layout.php. */
?>
<section class="section container page">
<?= flash_html() ?>
<p class="tiny muted mb16">Modèle <code>VehicleModel</code> : <?= count($vehicles) ?> véhicules, <?= (int) $stats['ev'] ?> électrique(s).</p>
  <div class="flex between center wrap gap24 mb32">
    <div><div class="eyebrow">Mon espace</div><h1 class="mt8" style="font-size:clamp(30px,4vw,48px)">Mes véhicules</h1>
    <p class="muted mt8">Gérez vos voitures et vérifiez la compatibilité électrique.</p></div>
    <button class="btn" id="add-btn">+ Ajouter un véhicule</button>
  </div>

  <div class="card mb24 hidden" id="add-form">
    <h3>Nouveau véhicule</h3><div class="divider"></div>
    <div class="grid g2 gap16">
      <div class="field"><label>Immatriculation</label><input class="input" id="plate" placeholder="123 TUN 4567"></div>
      <div class="field"><label>Marque et modèle</label><input class="input" id="brand" placeholder="Peugeot 308"></div>
      <div class="field"><label>Type</label><select class="input" id="type"><option>Citadine</option><option>Berline</option><option>SUV</option><option>Électrique</option></select></div>
      <label class="checkbox" style="align-self:end"><input type="checkbox" id="ev"> Véhicule électrique</label>
    </div>
    <button class="btn mt24" id="save-vehicle">Enregistrer</button>
  </div>

  <div class="grid g2" id="list"></div>
<script src="<?= url('assets/front/js/data.js') ?>"></script>
<script src="<?= url('assets/front/js/common.js') ?>"></script>
<script src="<?= url('assets/front/js/vehicles.js') ?>"></script>
</section>
