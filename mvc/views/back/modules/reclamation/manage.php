<?php
/**
 * Vue back office dédiée au module Reclamation (Youcef).
 * Modele : models/ComplaintRecordModel.php — Controleur : controllers/ComplaintController.php.
 * Meme entite que le front, avec la colonne Proprietaire issue de la jointure users.
 */
$stats = isset($stats) ? $stats : array('total' => 0);
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Module Réclamation</div>
    <h1>Administrer les réclamations</h1>
    <p class="muted small">CRUD complet, validation serveur et jointure avec la table users.</p>
  </div>
  <span class="badge mint"><?= e($stats['total']) ?> enregistrement(s)</span>
</div>

<div class="mb16"><?= back_button('admin', '← Retour au tableau de bord') ?></div>

<?= flash_html() ?>

<div class="panel mb24">
  <?php include __DIR__ . '/../_form.php'; ?>
</div>

<div class="panel" style="overflow-x:auto">
  <?php include __DIR__ . '/../_table.php'; ?>
</div>
<script src="<?= url('assets/js/module.validation.js') ?>"></script>
