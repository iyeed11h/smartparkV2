<?php
/**
 * Vue back office — module Remboursement (Réservation & Paiement).
 * Les demandes sont créées par le parcours d'annulation du conducteur.
 */
$refunds = isset($refunds) && is_array($refunds) ? $refunds : array();
$stats   = isset($stats) && is_array($stats) ? $stats : array(
    'total' => 0, 'pending' => 0, 'accepted' => 0, 'refused' => 0, 'done' => 0, 'amount' => 0,
);
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Module Réservation &amp; Paiement</div>
    <h1>Gestion des remboursements</h1>
    <p class="muted small">Consultez les demandes, vérifiez la réservation liée puis acceptez, refusez ou marquez le remboursement comme effectué.</p>
  </div>
  <span class="badge mint"><?= (int) $stats['total'] ?> demande(s)</span>
</div>

<div class="mb16"><?= back_button('admin', '← Retour au tableau de bord') ?></div>

<?= flash_html() ?>

<div class="panel mb24" style="padding:16px">
  <p class="small">
    ℹ️ Seules les annulations <strong>éligibles</strong> créent une demande :
    réservation <strong>payée</strong>, date future et au moins <strong>24 h</strong> avant.
    Une annulation le jour même (0 %) ou sans case remboursement n’apparaît pas ici ;
    elle reste visible dans <a href="<?= e(url('admin/reservation')) ?>">la gestion des réservations</a>.
  </p>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(165px,1fr));gap:12px" class="mb24">
  <div class="panel"><span class="badge orange">En attente</span><div class="price mt8"><?= (int) $stats['pending'] ?></div></div>
  <div class="panel"><span class="badge violet">Accepté</span><div class="price mt8"><?= (int) $stats['accepted'] ?></div></div>
  <div class="panel"><span class="badge red">Refusé</span><div class="price mt8"><?= (int) $stats['refused'] ?></div></div>
  <div class="panel"><span class="badge mint">Effectué</span><div class="price mt8"><?= (int) $stats['done'] ?></div><p class="tiny muted mt8"><?= format_dt($stats['amount']) ?> remboursés</p></div>
</div>

<div class="panel" style="overflow-x:auto">
  <h2 class="mb16">Toutes les demandes</h2>
  <?php if (!$refunds): ?>
    <p class="muted">Aucune demande de remboursement pour le moment.</p>
  <?php else: ?>
    <table class="table" style="width:100%">
      <thead><tr>
        <th>Demande</th><th>Réservation liée</th><th>Conducteur</th><th>Montant</th>
        <th>Motif</th><th>Date</th><th>Statut</th><th>Actions</th>
      </tr></thead>
      <tbody>
        <?php foreach ($refunds as $refund):
          $reservation = isset($refund['reservation']) ? $refund['reservation'] : null;
          $reservationDate = $reservation && $reservation['date'] !== ''
              ? date('d/m/Y', strtotime($reservation['date'])) : '—';
          $status = $refund['statut_remboursement'];
        ?>
          <tr>
            <td>#<?= e($refund['id']) ?></td>
            <td>
              RS-<?= e($refund['reservation_id']) ?>
              <?php if ($reservation): ?>
                <br><span class="tiny muted"><?= e($reservation['parking']) ?> · place <?= e($reservation['spot']) ?> · <?= e($reservationDate) ?></span>
                <br><span class="tiny muted">Montant initial : <?= format_dt($reservation['amount']) ?> · <?= e($reservation['payment']) ?></span>
              <?php else: ?>
                <br><span class="tiny muted">Réservation introuvable</span>
              <?php endif; ?>
            </td>
            <td><?= e(isset($refund['owner_name']) ? $refund['owner_name'] : '—') ?></td>
            <td><?= format_dt($refund['montant_rembourse']) ?></td>
            <td><?= e($refund['motif_remboursement']) ?></td>
            <td><?= e($refund['date_remboursement'] !== '' ? date('d/m/Y', strtotime($refund['date_remboursement'])) : '—') ?></td>
            <td><span class="badge <?= e($refund['status_tone']) ?>"><?= e($status) ?></span></td>
            <td style="white-space:nowrap">
              <?php if ($status === 'En attente'): ?>
                <form method="post" action="<?= url('remboursements/accept') ?>" class="inline-form"
                      onsubmit="return confirm('Accepter cette demande de remboursement ?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= e($refund['id']) ?>">
                  <button class="btn sm" type="submit">Accepter</button>
                </form>
                <form method="post" action="<?= url('remboursements/refuse') ?>" class="inline-form"
                      onsubmit="return confirm('Refuser cette demande de remboursement ?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= e($refund['id']) ?>">
                  <button class="btn ghost sm" type="submit">Refuser</button>
                </form>
              <?php elseif ($status === 'Accepté'): ?>
                <form method="post" action="<?= url('remboursements/effectuer') ?>" class="inline-form"
                      onsubmit="return confirm('Marquer ce remboursement comme effectué ?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= e($refund['id']) ?>">
                  <button class="btn sm" type="submit">Marquer effectué</button>
                </form>
              <?php else: ?>
                <span class="muted small">Traité</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
