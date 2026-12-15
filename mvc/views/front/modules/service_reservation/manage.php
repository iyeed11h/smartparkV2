<?php
/**
 * Vue front dédiée à la 2e table du module Service : les réservations de services.
 * Modele : models/ServiceReservationRecordModel.php
 * Controleur : controllers/ServiceReservationController.php
 */
$moduleTitle = 'Mes réservations de services';
$moduleIntro = 'Retrouvez et gérez les prestations réservées pendant vos stationnements.';
$tableTitle = 'Mes réservations de services';
?>
<section class="container" style="padding-top:44px;padding-bottom:60px">
  <?= flash_html() ?>
  <div class="mb16"><?= back_button('services', '← Retour aux services') ?></div>
  <div class="section-head">
    <div class="eyebrow">Espace conducteur · Module Service</div>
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
