<?php
/** Vue MVC du module Avis / Réclamations — layout views/front/layout.php. */
?>
<section class="section container page">
<?= flash_html() ?>
<p class="tiny muted mb16">Modèle <code>ComplaintModel</code> : <?= count($complaints) ?> avis, <?= (int) $stats['open'] ?> à traiter.</p>
  <div class="eyebrow">Mon espace</div>
  <h1 class="mt8" style="font-size:clamp(30px,4vw,48px)">Avis et réclamations</h1>
  <p class="muted mt8 mb32">Partagez votre expérience ou signalez un problème.</p>

  <div class="grid" style="grid-template-columns:minmax(0,1fr) 340px;gap:24px">
    <div>
      <h3 class="mb16">Historique</h3>
      <div class="panel" id="list"></div>
    </div>
    <div class="panel" style="height:fit-content">
      <h3>Donner un avis</h3><div class="divider"></div>
      <div class="field mb16"><label>Sujet</label><input class="input" id="subject" placeholder="Ex : éclairage insuffisant"></div>
      <div class="field mb16"><label>Parking concerné</label><select class="input" id="parking"></select></div>
      <div class="field mb16"><label>Note</label><div id="stars" style="font-size:26px;color:var(--lime);cursor:pointer">★★★★★</div></div>
      <div class="field mb16"><label>Message</label><textarea class="input" id="message" placeholder="Décrivez votre expérience…"></textarea></div>
      <button class="btn full" id="send">Envoyer mon avis →</button>
      <p class="tiny muted text-center mt16">Vos retours sont traités sous 48 h.</p>
    </div>
  </div>
<script src="<?= url('assets/front/js/data.js') ?>"></script>
<script src="<?= url('assets/front/js/common.js') ?>"></script>
<script src="<?= url('assets/front/js/complaints.js') ?>"></script>
</section>
