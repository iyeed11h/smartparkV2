<?php
/**
 * Vue back office dédiée au module Reservation (Aziz Ben Ahmed).
 * Modele : models/ReservationRecordModel.php — Controleur : controllers/ReservationController.php.
 * Meme entite que le front, avec la colonne Proprietaire issue de la jointure users.
 */
$stats = isset($stats) ? $stats : array('total' => 0);
$refunds = isset($refunds) && is_array($refunds) ? $refunds : array();
$refundStats = isset($refundStats) && is_array($refundStats) ? $refundStats : array('total' => 0, 'pending' => 0);
$refundsUrl = isset($refundsUrl) ? $refundsUrl : url('admin/remboursements');
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Module Réservation</div>
    <h1>Administrer les réservations</h1>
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

<h2 class="mt48 mb16">Remboursements</h2>
<div class="panel">
  <div class="flex between center wrap gap12 mb16">
    <div>
      <p class="muted small">
        <?= (int) $refundStats['total'] ?> demande(s) ·
        <strong style="color:var(--orange)"><?= (int) $refundStats['pending'] ?> en attente</strong>
      </p>
      <p class="tiny muted mt8">Les demandes proviennent des annulations de réservations payées et éligibles.</p>
    </div>
    <a class="btn outline sm" href="<?= e($refundsUrl) ?>">Gérer les remboursements</a>
  </div>

  <?php if (!$refunds): ?>
    <p class="muted">Aucune demande de remboursement.</p>
  <?php else: ?>
    <div style="overflow-x:auto">
      <table class="table" style="width:100%">
        <thead><tr><th>Demande</th><th>Réservation</th><th>Conducteur</th><th>Montant</th><th>Statut</th></tr></thead>
        <tbody>
          <?php foreach (array_slice($refunds, 0, 5) as $refund): ?>
            <tr>
              <td>#<?= e($refund['id']) ?></td>
              <td>RS-<?= e($refund['reservation_id']) ?></td>
              <td><?= e(isset($refund['owner_name']) ? $refund['owner_name'] : '—') ?></td>
              <td><?= format_dt($refund['montant_rembourse']) ?></td>
              <td><span class="badge <?= e($refund['status_tone']) ?>"><?= e($refund['statut_remboursement']) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<script src="<?= url('assets/js/module.validation.js') ?>"></script>
