<?php
/** Vue MVC du module Abonnement — layout views/front/layout.php. */
?>
<section class="section container page">
<?= flash_html() ?>
<div class="mb16"><?= back_button('user-space') ?></div>
<p class="tiny muted mb16">Modèle <code>SubscriptionModel</code> : <?= count($plans) ?> plans proposés.</p>
  <div class="flex between center wrap gap24 mb32">
    <div><div class="eyebrow">Nouveau module</div><h1 class="mt8" style="font-size:clamp(30px,4vw,48px)">Module Abonnement</h1>
    <p class="muted mt8">Un plan adapté à votre rythme. Payez moins, réservez plus vite.</p></div>
    <span class="badge violet">✨ Nouveau</span>
  </div>

  <!-- abonnement en cours -->
  <div id="active" class="card mb24 hidden" style="border-color:rgba(198,242,78,.35)">
    <div class="flex between center wrap gap24">
      <div><span class="badge lime">✓ Abonnement actif</span><h3 class="mt16" id="active-title">…</h3>
      <p class="muted small mt8" id="active-info">…</p></div>
      <div class="flex gap8 wrap"><button class="btn sm" id="renew">↻ Renouveler</button>
      <button class="btn danger sm" id="cancel">Résilier</button></div>
    </div>
  </div>

  <!-- étape 1 : choix du plan -->
  <div id="step-choose">
    <div class="grid g3" id="plans"></div>
    <div class="mt48">
      <div class="section-head center"><div class="eyebrow">Avantages</div><h2>Tous les avantages de l’abonnement</h2></div>
      <div class="grid g3" id="advantages"></div>
    </div>
  </div>

  <!-- étape 2 : paiement -->
  <div id="step-pay" class="narrow card hidden">
    <button class="btn ghost sm mb24" id="back">← Changer de plan</button>
    <div class="flex between center wrap gap16"><h2>Valider le paiement</h2><span class="badge violet" id="pay-plan">…</span></div>
    <div class="divider"></div>
    <div class="grid g2 gap16">
      <div class="field"><label>Fréquence</label><select class="input"><option>mensuelle</option><option>trimestrielle</option><option>annuelle</option></select></div>
      <div class="field"><label>Moyen de paiement</label><select class="input"><option>Carte bancaire</option><option>Carte e-DINAR</option><option>Portefeuille mobile</option></select></div>
      <div class="field" style="grid-column:1/-1"><label>Numéro de carte</label><input class="input" placeholder="0000 0000 0000 0000"></div>
      <div class="field"><label>Expiration</label><input class="input" placeholder="MM/AA"></div>
      <div class="field"><label>CVV</label><input class="input" placeholder="123"></div>
    </div>
    <div class="divider"></div>
    <div class="flex between center"><span class="muted">Total à payer</span><strong id="pay-total" style="font-size:28px">…</strong></div>
    <button class="btn lg full mt24" id="confirm">🔒 Payer et activer mon abonnement</button>
    <p class="tiny muted text-center mt16">Renouvellement automatique. Résiliation possible à tout moment.</p>
  </div>

  <!-- étape 3 : confirmation -->
  <div id="step-done" class="narrow card hidden text-center" style="padding:60px">
    <div style="width:74px;height:74px;border-radius:50%;background:rgba(198,242,78,.12);color:var(--lime);display:grid;place-items:center;margin:0 auto 24px;font-size:38px">✓</div>
    <h2>Bienvenue chez les abonnés !</h2>
    <p class="muted mt16">Votre plan est actif. Vos tarifs préférentiels s’appliquent dès maintenant.</p>
    <button class="btn mt24" id="see">Voir mes avantages</button>
  </div>
<script src="<?= url('assets/front/js/data.js') ?>"></script>
<script src="<?= url('assets/front/js/common.js') ?>"></script>
<script src="<?= url('assets/front/js/subscription.js') ?>"></script>
</section>
