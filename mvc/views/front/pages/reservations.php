<?php
/** Vue MVC du module Réservation — layout views/front/layout.php. */
$tickets = isset($tickets) && is_array($tickets) ? $tickets : array();
?>
<section class="section container page">
<?= flash_html() ?>
<p class="tiny muted mb16">Modèle <code>ReservationModel</code> : <?= count($reservations) ?> réservations, <?= (int) $stats['paid'] ?> payées.</p>
  <div class="flex between center wrap gap24 mb32">
    <div><div class="eyebrow">Mon espace</div><h1 class="mt8" style="font-size:clamp(30px,4vw,48px)">Mes réservations</h1>
    <p class="muted mt8">Suivez, modifiez ou annulez vos réservations, et présentez vos billets QR.</p></div>
    <a class="btn" href="<?= url('recherche') ?>">+ Nouvelle réservation</a>
  </div>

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

  <h2 class="mb16" style="font-size:22px">Historique des réservations</h2>
  <div class="flex gap8 wrap mb24" id="tabs"></div>
  <div class="grid" id="list" style="gap:16px"></div>
<script>window.SMARTPARK_TICKETS = <?= json_encode($tickets, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
<script src="<?= url('assets/front/js/data.js') ?>"></script>
<script src="<?= url('assets/front/js/common.js') ?>"></script>
<script src="<?= url('assets/front/vendor/qrcode/qrcode.min.js') ?>"></script>
<script src="<?= url('assets/front/js/tickets.js') ?>?v=1"></script>
<script src="<?= url('assets/front/js/reservations.js') ?>?v=2"></script>
</section>
