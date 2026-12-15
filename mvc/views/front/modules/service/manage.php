<?php
/**
 * Vue front dédiée au module Service (Iyeed).
 * Modele : models/ServiceRecordModel.php — Controleur : controllers/ServicesController.php.
 * Le module expose deux tables : le catalogue (service_records) et
 * les réservations de services (service_reservations).
 */
$moduleTitle = 'Mes services';
$moduleIntro = 'Gérez vos prestations complémentaires et leurs tarifs.';
$reservations = isset($reservations) ? $reservations : array();
$reservationFields = isset($reservationFields) ? $reservationFields : array();
$reservationsUrl = isset($reservationsUrl) ? $reservationsUrl : url('service-reservations/manage');
$reservationsDeleteUrl = isset($reservationsDeleteUrl) ? $reservationsDeleteUrl : url('service-reservations/delete');
$reservationStats = isset($reservationStats) ? $reservationStats : array('total' => count($reservations));
$catalogueTableTitle = 'Mes services au catalogue';
?>
<section class="container" style="padding-top:44px;padding-bottom:60px">
  <?= flash_html() ?>
  <div class="mb16"><?= back_button('user-space') ?></div>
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
      <?php $tableTitle = $catalogueTableTitle; include __DIR__ . '/../_table.php'; ?>
    </div>
  </div>

  <!-- 2e table du module : service_reservations -->
  <div class="section-head mt48">
    <div class="eyebrow">Deuxième table · service_reservations</div>
    <h2 style="font-size:28px">Mes services réservés</h2>
    <p class="muted"><?= (int) $reservationStats['total'] ?> réservation(s) enregistrée(s) et liée(s) à votre compte.</p>
  </div>

  <div class="bento mt24" style="grid-template-columns:minmax(0,1fr) minmax(0,1.2fr)">
    <div class="card" style="padding:24px">
      <?php
      /* Formulaire de la 2e table : on fournit les variables attendues par le partial. */
      $fields  = $reservationFields;
      $values  = array();
      $errors  = array();
      $edit    = null;
      $rules   = array('Le montant est recalculé depuis le catalogue du service choisi.');
      $saveUrl = url('service-reservations/save');
      $label   = 'Réservation de service';
      include __DIR__ . '/../_form.php';
      ?>
    </div>
    <div class="card" style="padding:24px">
      <?php
      $records   = $reservations;
      $fields    = $reservationFields;
      $manageUrl = $reservationsUrl;
      $deleteUrl = $reservationsDeleteUrl;
      $tableTitle = 'Mes réservations de services';
      include __DIR__ . '/../_table.php';
      ?>
    </div>
  </div>
</section>
<script src="<?= url('assets/js/module.validation.js') ?>"></script>
