<?php
/** Vue MVC du module Parking — layout views/front/layout.php. */
$dayNames = array('Dim.', 'Lun.', 'Mar.', 'Mer.', 'Jeu.', 'Ven.', 'Sam.');
$monthNames = array(1 => 'janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.');
$dateOptions = array();
for ($i = 0; $i < 3; $i++) {
    $ts = strtotime('+' . $i . ' day');
    $dateOptions[] = array(
        'iso'   => date('Y-m-d', $ts),
        'label' => $dayNames[(int) date('w', $ts)] . ' ' . date('d', $ts) . ' ' . $monthNames[(int) date('n', $ts)] . ' ' . date('Y', $ts),
    );
}
?>
<section class="section container page">
<?= flash_html() ?>
<p class="tiny muted mb16">Modèle <code>ParkingModel</code> : <?= e($parking['name']) ?> · <?= e($parking['address']) ?>.</p>
  <div class="flex center gap12 small muted mb24">
    <a href="<?= url('recherche') ?>">Parkings</a><span>/</span><strong id="breadcrumb" style="color:var(--text)">…</strong>
  </div>

  <div class="flex between center wrap gap24 mb32">
    <div>
      <h1 id="parking-name" style="font-size:clamp(28px,4vw,46px)">…</h1>
      <p class="muted mt8" id="parking-address">…</p>
    </div>
    <div class="flex gap8 wrap" id="parking-badges"></div>
  </div>

  <div class="grid" style="grid-template-columns:minmax(0,1fr) 330px;gap:24px">
    <div>
      <!-- Carte des places (vue 3D en CSS) -->
      <div class="panel mb24">
        <div class="flex between center wrap gap16 mb16">
          <div><h3>Choisissez votre place</h3><p class="muted small mt8" id="free-count">…</p></div>
          <div class="flex gap8">
            <button class="btn sm" id="view3d">Vue 3D</button>
            <button class="btn outline sm" id="view2d">Grille</button>
          </div>
        </div>

        <div class="flex gap8 wrap mb16" id="levels"></div>

        <div id="map3d" class="map3d"><div class="plane" id="plane"></div></div>
        <div id="map2d" class="panel hidden" style="padding:16px">
          <p class="tiny muted text-center mb16">ENTRÉE DU PARKING ▲</p>
          <div class="plane" id="plane2d" style="animation:none;transform:none;width:100%"></div>
        </div>

        <div class="legend">
          <span><i style="background:var(--mint)"></i> Disponible</span>
          <span><i style="background:#33415c"></i> Occupée</span>
          <span><i style="background:var(--lime)"></i> Votre sélection</span>
        </div>
        <p id="selected-text" class="badge mint mt16 hidden"></p>
      </div>

      <!-- Créneau -->
      <div class="panel">
        <h3>Choisissez votre créneau</h3>
        <div class="divider"></div>
        <div class="field mb16"><label>Date</label>
          <select id="date" class="input">
            <?php foreach ($dateOptions as $dateOption): ?>
              <option value="<?= e($dateOption['iso']) ?>"><?= e($dateOption['label']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <label class="tiny upper muted">Heure d’arrivée</label>
        <div class="filters mt8" id="time-slots"></div>
        <label class="tiny upper muted mt24" style="display:block">Durée</label>
        <div class="filters mt8" id="durations"></div>
        <div class="card mt24 flex center gap12"><span style="font-size:22px">ℹ️</span><div><h4>Annulation gratuite</h4><p class="muted small">Jusqu’à 1 h avant l’arrivée, sans frais caché.</p></div></div>
      </div>
    </div>

    <!-- Récapitulatif -->
    <div>
      <div class="panel">
        <div class="flex between center"><h3>Votre réservation</h3><span class="badge mint">En cours</span></div>
        <div class="divider"></div>
        <h4 id="sum-name">…</h4>
        <p class="muted small mt8" id="sum-spot">Choisissez votre place</p>
        <div class="divider"></div>
        <div class="flex between small mb8"><span class="muted">Date</span><strong id="sum-date">…</strong></div>
        <div class="flex between small mb8"><span class="muted">Créneau</span><strong id="sum-slot">…</strong></div>
        <div class="flex between small mb8"><span class="muted">Durée</span><strong id="sum-duration">…</strong></div>
        <div class="divider"></div>
        <div class="flex between small mb8"><span class="muted">Stationnement</span><span id="sum-price">…</span></div>
        <div class="flex between small mb8"><span class="muted">Frais de service</span><span>0,500 DT</span></div>
        <div class="flex between center mt16"><strong>Total</strong><strong id="sum-total" style="font-size:24px">…</strong></div>
        <button class="btn full mt24" id="continue" disabled>Continuer vers le paiement →</button>
        <p class="tiny muted text-center mt8">Paiement sécurisé · Données chiffrées</p>
      </div>
      <a class="btn outline sm full mt16" href="<?= url('recherche') ?>">← Retour aux parkings</a>
    </div>
  </div>
<script src="<?= url('assets/front/js/data.js') ?>"></script>
<script src="<?= url('assets/front/js/common.js') ?>"></script>
<script src="<?= url('assets/front/js/parking.js') ?>"></script>
</section>
