<?php
/** Vue MVC du module Services — layout views/front/layout.php. */
?>
<section class="section container page">
<?= flash_html() ?>
<p class="tiny muted mb16">Modèle <code>ServiceModel</code> : <?= count($services) ?> services dans <?= count($categories) ?> catégories.</p>
  <div class="flex between center wrap gap24 mb32">
    <div>
      <div class="eyebrow">Nouveau module</div>
      <h1 class="mt8" style="font-size:clamp(30px,4vw,48px)">Services complémentaires</h1>
      <p class="muted mt8">Lavage, maintenance et recharge pendant votre stationnement.</p>
    </div>
    <span class="badge lime">✨ Nouveau</span>
  </div>

  <div class="grid g4 mb48" id="service-cards"></div>

  <!-- الحجز -->
  <div class="grid" style="grid-template-columns:minmax(0,1fr) 340px;gap:24px">
    <div class="panel">
      <h3>Réserver un service</h3>
      <p class="muted small mt8">Choisissez le service, le créneau et le parking.</p>
      <div class="divider"></div>

      <label class="tiny upper muted">1. Service</label>
      <div class="filters mt8 mb24" id="choose-service"></div>

      <label class="tiny upper muted">2. Créneau souhaité</label>
      <div class="filters mt8 mb24" id="choose-slot"></div>

      <label class="tiny upper muted">3. Parking</label>
      <select class="input mb24" id="parking"></select>

      <div id="compat" class="card hidden mb24">
        <div class="flex center gap12"><span style="font-size:22px">⚡</span>
          <div><h4>Vérification du véhicule électrique</h4>
          <p class="muted small mt8" id="compat-text">…</p></div></div>
      </div>

      <label class="checkbox mb24"><input type="checkbox" id="auto"> Ajouter au prochain stationnement</label>
      <button class="btn lg full" id="order">Réserver et payer <span id="order-price">…</span> →</button>
    </div>

    <!-- السجل -->
    <div class="panel" style="height:fit-content">
      <div class="flex between center"><h3>Mes services</h3><span class="badge mint" id="history-count">0</span></div>
      <div class="divider"></div>
      <div id="history"></div>
    </div>
  </div>

  <!-- تأكيد -->
  <div id="done" class="card text-center hidden" style="padding:50px">
    <div style="width:70px;height:70px;border-radius:50%;background:rgba(198,242,78,.12);color:var(--lime);display:grid;place-items:center;margin:0 auto 20px;font-size:36px">✓</div>
    <span class="badge lime">Service réservé</span>
    <h2 class="mt16">C'est confirmé !</h2>
    <p class="muted mt16" id="done-text">…</p>
    <div class="cta-row mt24" style="justify-content:center">
      <button class="btn" id="again">Réserver un autre service</button>
      <a class="btn outline" href="<?= url('reservations') ?>">Voir mes réservations</a>
    </div>
  </div>
<script>window.SMARTPARK_SERVICES = <?= json_encode($services, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
<script src="<?= url('assets/front/js/data.js') ?>"></script>
<script src="<?= url('assets/front/js/common.js') ?>"></script>
<script src="<?= url('assets/front/js/services.js') ?>"></script>
</section>
