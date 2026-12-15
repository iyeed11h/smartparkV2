<?php
/**
 * Vue front dédiée au module Reservation (Aziz Ben Ahmed).
 * Modele : models/ReservationRecordModel.php — Controleur : controllers/ReservationController.php.
 * Compose les partials CRUD communs sans partager la vue entre modules.
 */
$moduleTitle = 'Mes réservations';
$moduleIntro = 'Suivez vos réservations, leurs places et leurs paiements.';
$refunds = isset($refunds) && is_array($refunds) ? $refunds : array();
$refundStats = isset($refundStats) && is_array($refundStats) ? $refundStats : array('total' => 0, 'pending' => 0);
$refundsUrl = isset($refundsUrl) ? $refundsUrl : url('reservations');
?>
<section class="container" style="padding-top:44px;padding-bottom:60px">
  <?= flash_html() ?>
  <div class="mb16"><?= back_button('user-space') ?></div>
  <div class="section-head">
    <div class="eyebrow">Espace conducteur · Module Réservation</div>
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

  <div class="panel mt24">
    <div class="flex between center wrap gap12">
      <div>
        <h3>Annulations et remboursements</h3>
        <p class="muted small mt8">Le parcours d’annulation, le calcul du montant remboursé et le suivi des demandes se font depuis la page « Mes réservations ».</p>
      </div>
      <a class="btn outline sm" href="<?= e($refundsUrl) ?>">Voir mes réservations et remboursements</a>
    </div>
    <?php if ((int) $refundStats['total'] > 0): ?>
      <p class="small mt12"><?= (int) $refundStats['total'] ?> demande(s) de remboursement ·
        <strong style="color:var(--orange)"><?= (int) $refundStats['pending'] ?> en attente</strong>.</p>
    <?php endif; ?>
  </div>
</section>
<script src="<?= url('assets/js/module.validation.js') ?>"></script>
