<?php
/** Vue MVC du module Réservation / Paiement — layout views/front/layout.php. */
?>
<section class="section narrow page">
<?= flash_html() ?>
<p class="tiny muted mb16">Référence serveur <code><?= e($ref) ?></code> · <?= $parking ? e($parking['name']) : 'Nouvelle réservation' ?>.</p>
  <!-- les 3 étapes -->
  <div class="steps mb32">
    <div class="step-ind"><span class="circle">1</span> Réservation</div><span class="step-line"></span>
    <div class="step-ind on"><span class="circle">2</span> Paiement</div><span class="step-line"></span>
    <div class="step-ind"><span class="circle">3</span> Confirmation</div>
  </div>

  <!-- Étape 2 : formulaire -->
  <div id="step-pay">
    <div class="card mb24">
      <div class="flex between center wrap gap16">
        <div><h3>Paiement</h3><p class="muted small mt8">Votre place est retenue pendant <strong style="color:var(--orange)" id="timer">09:42</strong></p></div>
        <span class="badge orange">🔒 Session sécurisée</span>
      </div>
      <div class="divider"></div>

      <h4 class="mb16">Mode de paiement</h4>
      <div class="grid g3 gap12 mb24" id="methods"></div>

      <div id="card-fields" class="grid g2 gap16">
        <div class="field" style="grid-column:1/-1"><label>Nom sur la carte</label><input class="input" id="holder" placeholder="KARIM TRABELSI"></div>
        <div class="field" style="grid-column:1/-1"><label>Numéro de carte</label><input class="input" id="number" placeholder="0000 0000 0000 0000" maxlength="19"></div>
        <div class="field"><label>Expiration</label><input class="input" id="expiry" placeholder="MM/AA" maxlength="5"></div>
        <div class="field"><label>Code de sécurité</label><input class="input" id="cvv" placeholder="CVV" maxlength="4"></div>
      </div>

      <div id="other-fields" class="hidden">
        <div class="field"><label>Numéro</label><input class="input" id="other-number" placeholder="XXXX-XXXX-XXXX"></div>
      </div>

      <label class="checkbox mt24"><input type="checkbox" id="save"> Enregistrer ce moyen de paiement</label>
    </div>

    <button class="btn lg full" id="pay" disabled>🔒 Payer <span id="pay-amount">…</span></button>
    <p class="tiny muted text-center mt16">Paiement sécurisé. Vos données bancaires sont chiffrées et jamais conservées par SmartPark.</p>
    <button class="btn outline sm full mt16" onclick="history.back()">← Modifier ma réservation</button>
  </div>

  <!-- Étape 3 : confirmation -->
  <div id="step-done" class="card text-center hidden" style="padding:60px">
    <div style="width:76px;height:76px;border-radius:50%;background:rgba(56,232,208,.14);color:var(--mint);display:grid;place-items:center;margin:0 auto 24px;font-size:38px">✓</div>
    <span class="badge mint">Paiement accepté</span>
    <h2 class="mt16">Réservation confirmée !</h2>
    <p class="muted mt16" style="max-width:440px;margin:16px auto 0">Présentez le QR code ci-dessous à l’entrée du parking — la barrière s’ouvrira automatiquement.</p>

    <div class="payment-ticket" id="payment-ticket">
      <div id="ticket-qr" class="qr-box" style="width:150px;height:150px"></div>
      <div>
        <span class="badge mint" id="ticket-status">Billet QR</span>
        <h4 class="mt8">Billet <code id="ref" data-ticket-field="code">…</code></h4>
        <p><span data-ticket-field="parking">…</span> · place <span data-ticket-field="spot">…</span></p>
        <p><span data-ticket-field="date">…</span> · <span data-ticket-field="slot">…</span></p>
        <p><strong data-ticket-field="amount">…</strong></p>
        <button class="btn outline sm mt16" type="button" data-ticket-qr="" id="ticket-open">Afficher / imprimer le QR</button>
      </div>
    </div>

    <div class="cta-row mt32" style="justify-content:center">
      <a class="btn" href="<?= url('reservations') ?>">Voir mes réservations</a>
      <a class="btn outline" href="<?= url('') ?>">Retour à l’accueil</a>
    </div>
  </div>

  <!-- Récapitulatif -->
  <div class="panel mt24" id="recap">
    <h3>Récapitulatif</h3><div class="divider"></div>
    <h4 id="r-name">…</h4><p class="muted small mt8" id="r-spot">…</p><div class="divider"></div>
    <div class="flex between small mb8"><span class="muted">Date</span><strong id="r-date">…</strong></div>
    <div class="flex between small mb8"><span class="muted">Créneau</span><strong id="r-slot">…</strong></div>
    <div class="flex between small mb8"><span class="muted">Véhicule</span><strong>123 TUN 4567</strong></div>
    <div class="divider"></div>
    <div class="flex between small mb8"><span class="muted">Stationnement</span><span id="r-price">…</span></div>
    <div class="flex between small mb8"><span class="muted">Frais de service</span><span>0,500 DT</span></div>
    <div class="flex between center mt16"><strong>Total</strong><strong id="r-total" style="font-size:24px">…</strong></div>
  </div>
<script src="<?= url('assets/front/js/data.js') ?>"></script>
<script src="<?= url('assets/front/js/common.js') ?>"></script>
<script src="<?= url('assets/front/vendor/qrcode/qrcode.min.js') ?>"></script>
<script src="<?= url('assets/front/js/tickets.js') ?>?v=1"></script>
<script src="<?= url('assets/front/js/payment.js') ?>?v=2"></script>
</section>
