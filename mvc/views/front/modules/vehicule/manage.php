<?php
/**
 * Vue front dédiée au module Vehicule (Amen Jebri).
 * Modele : models/VehicleRecordModel.php — Controleur : controllers/VehicleController.php.
 * Compose les partials CRUD communs sans partager la vue entre modules.
 */
$moduleTitle = 'Mes véhicules';
$moduleIntro = 'Gérez vos véhicules et vérifiez leur compatibilité.';
?>
<section class="container" style="padding-top:44px;padding-bottom:60px">
  <?= flash_html() ?>
  <div class="section-head">
    <div class="eyebrow">Espace conducteur · Module Véhicule</div>
    <h1><?= e($moduleTitle) ?></h1>
    <p class="muted"><?= e($moduleIntro) ?></p>
  </div>

  <div class="bento mt32" style="grid-template-columns:minmax(0,1fr) minmax(0,1.2fr)">
    <div class="card" style="padding:24px">
      <?php include __DIR__ . '/../_form.php'; ?>
    </div>
    <div class="card" style="padding:24px">
      <?php include __DIR__ . '/../_table.php'; ?>
    </div>
  </div>
</section>
<script src="<?= url('assets/js/module.validation.js') ?>"></script>
