<?php
/**
 * Vue back office dédiée au module Service (Iyeed).
 * Modele : models/ServiceRecordModel.php — Controleur : controllers/ServicesController.php.
 * Meme entite que le front, avec la colonne Proprietaire issue de la jointure users.
 */
$stats = isset($stats) ? $stats : array('total' => 0);
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Module Service</div>
    <h1>Administrer les services</h1>
    <p class="muted small">CRUD complet, validation serveur et jointure avec la table users.</p>
  </div>
  <span class="badge mint"><?= e($stats['total']) ?> enregistrement(s)</span>
</div>

<?= flash_html() ?>

<div class="panel mb24">
  <?php include __DIR__ . '/../_form.php'; ?>
</div>

<div class="panel" style="overflow-x:auto">
  <?php include __DIR__ . '/../_table.php'; ?>
</div>
<script src="<?= url('assets/js/module.validation.js') ?>"></script>
