<?php
/** Vue MVC du module Réservation — layout views/front/layout.php. */
$tickets      = isset($tickets) && is_array($tickets) ? $tickets : array();
$reservations = isset($reservations) && is_array($reservations) ? $reservations : array();
$refunds      = isset($refunds) && is_array($refunds) ? $refunds : array();
$stats        = isset($stats) && is_array($stats) ? $stats : array('total' => 0, 'paid' => 0, 'upcoming' => 0, 'cancelled' => 0);
$refundStats  = isset($refundStats) && is_array($refundStats) ? $refundStats : array('total' => 0, 'pending' => 0, 'done' => 0, 'amount' => 0);
$refundMotifs = isset($refundMotifs) && is_array($refundMotifs) ? $refundMotifs : array('Annulation conducteur');
?>
<section class="section container page">
<?= flash_html() ?>
<div class="mb16"><?= back_button('user-space') ?></div>

  <div class="flex between center wrap gap24 mb32">
    <div><div class="eyebrow">Mon espace</div><h1 class="mt8" style="font-size:clamp(30px,4vw,48px)">Mes réservations</h1>
    <p class="muted mt8">Suivez vos réservations, annulez-les et demandez un remboursement lorsque les conditions sont remplies.</p></div>
    <a class="btn" href="<?= url('recherche') ?>">+ Nouvelle réservation</a>
  </div>

  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px" class="mb32">
    <div class="panel"><span class="badge mint">Réservations</span><div class="price mt8"><?= (int) $stats['total'] ?></div><p class="tiny muted mt8">historique du compte</p></div>
    <div class="panel"><span class="badge blue">À venir</span><div class="price mt8"><?= (int) $stats['upcoming'] ?></div><p class="tiny muted mt8">réservations actives</p></div>
    <div class="panel"><span class="badge orange">Remb. en attente</span><div class="price mt8"><?= (int) $refundStats['pending'] ?></div><p class="tiny muted mt8">demandes en cours</p></div>
    <div class="panel"><span class="badge violet">Remb. effectués</span><div class="price mt8"><?= format_dt($refundStats['amount']) ?></div><p class="tiny muted mt8"><?= (int) $refundStats['done'] ?> remboursement(s)</p></div>
  </div>

  <!-- Billets QR -->
  <div class="flex between center wrap gap16 mb16">
    <div><h2 style="font-size:22px">Mes billets QR</h2><p class="muted small mt8">Scannez le QR à l’entrée et à la sortie. Le code reste valable sans connexion.</p></div>
    <span class="badge mint"><?= count($tickets) ?> billet<?= count($tickets) > 1 ? 's' : '' ?></span>
  </div>
  <?php if (!$tickets): ?>
    <div class="panel mb32 text-center muted">Aucun billet pour le moment. Réservez une place pour générer votre premier QR code.</div>
  <?php else: ?>
    <div class="ticket-grid mb32">
      <?php foreach ($tickets as $ticket): ?>
        <div class="ticket-card">
          <div class="ticket-card-head">
            <span class="ticket-card-code"><?= e($ticket['code']) ?></span>
            <span class="badge <?= e(TicketModel::statusTone($ticket['status'])) ?>"><?= e($ticket['status']) ?></span>
          </div>
          <h4><?= e($ticket['parking']) ?></h4>
          <p>Place <?= e($ticket['spot']) ?> · <?= e($ticket['date'] ? date('d/m/Y', strtotime($ticket['date'])) : '—') ?></p>
          <p><?= e($ticket['slot']) ?></p>
          <div class="ticket-card-meta">
            <span class="badge">▣ Billet <?= e($ticket['code']) ?></span>
            <?php if ($ticket['entry_at'] !== ''): ?><span class="badge mint">Entrée <?= e(date('H:i', strtotime($ticket['entry_at']))) ?></span><?php endif; ?>
            <?php if ($ticket['exit_at'] !== ''): ?><span class="badge blue">Sortie <?= e(date('H:i', strtotime($ticket['exit_at']))) ?></span><?php endif; ?>
          </div>
          <div class="ticket-card-foot">
            <span class="price"><?= e(number_format((float) $ticket['amount'], 3, ',', ' ')) ?> DT</span>
            <button class="btn outline sm" type="button" data-ticket-qr="<?= e($ticket['code']) ?>">▣ Afficher le QR</button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- Réservations réelles de la base -->
  <h2 class="mb16" style="font-size:22px">Historique des réservations</h2>
  <?php if (!$reservations): ?>
    <div class="panel text-center muted mb32">Aucune réservation enregistrée pour votre compte.</div>
  <?php else: ?>
    <div class="grid mb32" style="gap:16px">
      <?php foreach ($reservations as $reservation):
        $refund = $reservation['refund'];
        $policy = $reservation['policy'];
        $dateLabel = $reservation['date'] !== '' ? date('d/m/Y', strtotime($reservation['date'])) : '—';
        $isCancelled = strpos($reservation['status_label'], 'Annulée') === 0;
      ?>
        <div class="card">
          <div class="flex between center wrap gap24">
            <div>
              <div class="flex center gap12 wrap">
                <h4>RS-<?= e($reservation['id']) ?></h4>
                <span class="badge <?= e($reservation['status_tone']) ?>"><?= e($reservation['status_label']) ?></span>
                <span class="badge <?= e($reservation['payment_tone']) ?>"><?= e($reservation['payment']) ?></span>
              </div>
              <h3 class="mt8" style="font-size:18px"><?= e($reservation['parking']) ?></h3>
              <p class="muted small mt8">📍 Place <?= e($reservation['spot']) ?> · 📅 <?= e($dateLabel) ?></p>
            </div>
            <div style="text-align:right">
              <div class="price"><?= format_dt($reservation['amount']) ?></div>
              <p class="tiny muted mt8">Montant de la réservation</p>
            </div>
          </div>

          <?php if ($refund): ?>
            <div class="divider"></div>
            <div class="panel" style="padding:16px">
              <div class="flex between center wrap gap12">
                <div>
                  <span class="badge <?= e($refund['status_tone']) ?>">Remboursement · <?= e($refund['statut_remboursement']) ?></span>
                  <p class="small mt8">Montant : <strong><?= format_dt($refund['montant_rembourse']) ?></strong> · Motif : <?= e($refund['motif_remboursement']) ?></p>
                  <p class="tiny muted mt8">Demande du <?= e($refund['date_remboursement'] !== '' ? date('d/m/Y', strtotime($refund['date_remboursement'])) : '—') ?></p>
                </div>
              </div>
            </div>
          <?php elseif ($reservation['can_cancel'] && $policy['eligible']): ?>
            <p class="small mt12" style="color:var(--mint)">💸 <?= e($policy['reason']) ?> Montant estimé : <strong><?= format_dt($policy['amount']) ?></strong>.</p>
          <?php elseif (!$isCancelled): ?>
            <p class="small mt12" style="color:var(--orange)">⚠ <?= e($policy['reason']) ?></p>
          <?php elseif ($policy['eligible']): ?>
            <p class="small mt12" style="color:var(--mint)">💸 <?= e($policy['reason']) ?> Vous pouvez encore demander <?= format_dt($policy['amount']) ?>.</p>
          <?php endif; ?>

          <div class="divider"></div>
          <div class="flex gap8 wrap" style="align-items:center">
            <?php if ($reservation['can_cancel']): ?>
              <form method="post" action="<?= url('reservation/cancel') ?>" data-refund-form
                    data-confirm="Annuler la réservation RS-<?= e($reservation['id']) ?> ?"
                    style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e($reservation['id']) ?>">
                <?php if ($policy['eligible']): ?>
                  <select class="input" name="motif" style="max-width:230px">
                    <?php foreach ($refundMotifs as $motif): ?>
                      <option value="<?= e($motif) ?>"><?= e($motif) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <label class="checkbox"><input type="checkbox" name="refund" value="1" checked> Remboursement de <?= format_dt($policy['amount']) ?></label>
                <?php else: ?>
                  <span class="tiny" style="color:var(--orange)">⚠ Annulation sans remboursement</span>
                <?php endif; ?>
                <button class="btn danger sm" type="submit"><?= $policy['eligible'] ? 'Annuler la réservation' : 'Annuler sans remboursement' ?></button>
              </form>
            <?php elseif ($isCancelled && !$refund && $policy['eligible']): ?>
              <form method="post" action="<?= url('reservation/refund') ?>"
                    data-confirm="Demander le remboursement de <?= e(format_dt($policy['amount'])) ?> ?"
                    style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e($reservation['id']) ?>">
                <select class="input" name="motif" style="max-width:230px">
                  <?php foreach ($refundMotifs as $motif): ?>
                    <option value="<?= e($motif) ?>"><?= e($motif) ?></option>
                  <?php endforeach; ?>
                </select>
                <button class="btn sm" type="submit">Demander un remboursement de <?= format_dt($policy['amount']) ?></button>
              </form>
            <?php else: ?>
              <span class="muted small">Aucune action disponible pour cette réservation.</span>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- Historique des remboursements -->
  <h2 class="mb16" style="font-size:22px">Historique des remboursements</h2>
  <?php if (!$refunds): ?>
    <div class="panel text-center muted">Aucun remboursement pour le moment.</div>
  <?php else: ?>
    <div class="panel" style="overflow-x:auto">
      <table class="table" style="width:100%">
        <thead><tr><th>Réservation</th><th>Montant</th><th>Motif</th><th>Date de la demande</th><th>Statut</th></tr></thead>
        <tbody>
          <?php foreach ($refunds as $refund): ?>
            <tr>
              <td>RS-<?= e($refund['reservation_id']) ?></td>
              <td><?= format_dt($refund['montant_rembourse']) ?></td>
              <td><?= e($refund['motif_remboursement']) ?></td>
              <td><?= e($refund['date_remboursement'] !== '' ? date('d/m/Y', strtotime($refund['date_remboursement'])) : '—') ?></td>
              <td><span class="badge <?= e($refund['status_tone']) ?>"><?= e($refund['statut_remboursement']) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

<script>window.SMARTPARK_TICKETS = <?= json_encode($tickets, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
<script src="<?= url('assets/front/js/common.js') ?>"></script>
<script src="<?= url('assets/front/vendor/qrcode/qrcode.min.js') ?>"></script>
<script src="<?= url('assets/front/js/tickets.js') ?>?v=1"></script>
<script src="<?= url('assets/front/js/refunds.js') ?>?v=1"></script>
</section>
