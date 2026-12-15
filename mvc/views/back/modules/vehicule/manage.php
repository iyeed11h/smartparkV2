<?php
/**
 * Vue back office dédiée au module Vehicule (Amen Jebri).
 * Modele : models/VehicleRecordModel.php — Controleur : controllers/VehicleController.php.
 * Meme entite que le front, avec la colonne Proprietaire issue de la jointure users,
 * et l'acces aux documents du vehicule (2e table du module).
 */
$stats = isset($stats) ? $stats : array('total' => 0);
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Module Véhicule</div>
    <h1>Administrer les véhicules</h1>
    <p class="muted small">CRUD complet, validation serveur, jointure users et documents du véhicule.</p>
  </div>
  <span class="badge mint"><?= e($stats['total']) ?> enregistrement(s)</span>
</div>

<div class="mb16"><?= back_button('admin', '← Retour au tableau de bord') ?></div>

<div class="flex gap8 wrap mb16">
  <a class="btn outline sm" href="<?= e(url('admin/vehicule-documents')) ?>">📄 Documents des véhicules</a>
</div>

<?= flash_html() ?>

<div class="panel mb24">
  <?php include __DIR__ . '/_form.php'; ?>
</div>

<div class="panel" style="overflow-x:auto">
  <?php include __DIR__ . '/_table.php'; ?>
</div>
<script src="<?= url('assets/js/module.validation.js') ?>"></script>
<script src="<?= url('assets/js/vehicle.form.js') ?>"></script>
