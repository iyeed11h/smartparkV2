<?php
/**
 * Vue back office dédiée au module Service (Iyeed).
 * Modele : models/ServiceRecordModel.php — Controleur : controllers/ServicesController.php.
 * Deux tables : catalogue (service_records) + réservations (service_reservations),
 * toutes deux visibles par l'administrateur avec la jointure users.
 */
$stats = isset($stats) ? $stats : array('total' => 0);
$reservations = isset($reservations) ? $reservations : array();
$reservationFields = isset($reservationFields) ? $reservationFields : array();
$reservationsUrl = isset($reservationsUrl) ? $reservationsUrl : url('admin/service-reservations');
$reservationsDeleteUrl = isset($reservationsDeleteUrl) ? $reservationsDeleteUrl : url('service-reservations/delete');
$reservationStats = isset($reservationStats) ? $reservationStats : array('total' => count($reservations));
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Module Service</div>
    <h1>Administrer les services</h1>
    <p class="muted small">CRUD complet des prestations et de leurs réservations, validation serveur et jointure avec la table users.</p>
  </div>
  <span class="badge mint"><?= e($stats['total']) ?> service(s) · <?= (int) $reservationStats['total'] ?> réservation(s)</span>
</div>

<div class="mb16"><?= back_button('admin', '← Retour au tableau de bord') ?></div>

<?= flash_html() ?>

<h2 class="mb16">Catalogue des services</h2>
<div class="panel mb24">
  <?php include __DIR__ . '/../_form.php'; ?>
</div>

<div class="panel mb24" style="overflow-x:auto">
  <?php $tableTitle = 'Tous les enregistrements — catalogue'; include __DIR__ . '/../_table.php'; ?>
</div>

<h2 class="mt48 mb16">Réservations de services</h2>
<p class="muted small mb16">Les réservations faites par les conducteurs depuis la page « Services » apparaissent ici.</p>

<div class="panel mb24">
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

<div class="panel" style="overflow-x:auto">
  <?php
  $records   = $reservations;
  $fields    = $reservationFields;
  $adminUrl  = $reservationsUrl;
  $deleteUrl = $reservationsDeleteUrl;
  $tableTitle = 'Toutes les réservations de services';
  include __DIR__ . '/../_table.php';
  ?>
</div>
<script src="<?= url('assets/js/module.validation.js') ?>"></script>
