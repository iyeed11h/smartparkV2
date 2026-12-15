<?php
/** Vue MVC du module Parking (recherche) — layout views/front/layout.php. */
?>
<link rel="stylesheet" href="<?= url('assets/front/vendor/leaflet/leaflet.css') ?>?v=1">
<link rel="stylesheet" href="<?= url('assets/front/css/map.css') ?>?v=1">
<section class="section container page">
<?= flash_html() ?>
<div class="mb16"><?= back_button('user-space') ?></div>
<p class="tiny muted mb16">Modèle <code>ParkingModel</code> : <?= count($parkings) ?> parkings, <?= (int) $stats['free'] ?> places libres.</p>
  <div class="eyebrow">Recherche</div>
  <h1 class="mt8" style="font-size:clamp(32px,4vw,50px)">Trouvez votre place à Tunis</h1>
  <p class="muted mt8">Comparez les parkings : disponibilité, tarifs et équipements.</p>

  <form id="search-form" class="searchbar mt32">
    <div class="field-box"><label>Destination</label><input id="dest" type="text" placeholder="Où allez-vous à Tunis ?"></div>
    <div class="field-box"><label>Date d’arrivée</label><input id="date" type="date" value="2026-11-17"></div>
    <div class="field-box"><label>Durée</label><select id="duration"><option>1 h</option><option selected>2 h</option><option>4 h</option><option>Journée</option></select></div>
    <button class="btn" type="submit">Rechercher →</button>
  </form>

  <div class="flex between center wrap mt32 mb24 gap16">
    <div class="filters" id="filters"></div>
    <div class="flex center gap12">
      <button class="btn outline sm" id="map-btn" type="button" aria-expanded="true" aria-controls="smartpark-map-panel">🗺️ <span class="map-btn-label">Masquer la carte</span></button>
      <select class="input" id="sort" style="width:180px">
        <option value="distance">Trier par distance</option>
        <option value="price">Prix le plus bas</option>
        <option value="free">Plus de places libres</option>
      </select>
    </div>
  </div>

  <!-- Carte interactive Leaflet + OpenStreetMap (assets locaux, visible par défaut) -->
  <div class="smartpark-map-panel" id="smartpark-map-panel">
    <div id="map" class="smartpark-map" aria-label="Carte interactive des parkings de Tunis"></div>

    <div class="smartpark-map-toolbar">
      <button class="map-tool" type="button" id="map-recenter" title="Recentrer la carte sur les parkings affichés">
        <span class="map-tool__icon" aria-hidden="true">⌖</span><span class="map-tool__text">Recentrer</span>
      </button>
      <button class="map-tool" type="button" id="map-geolocate" title="Afficher ma position sur la carte">
        <span class="map-tool__icon" aria-hidden="true">◉</span><span class="map-tool__text">Ma position</span>
      </button>
    </div>

    <div class="smartpark-map-status" id="map-status" role="status" aria-live="polite"></div>

    <div class="smartpark-map-legend" aria-label="Légende de la carte">
      <span class="map-legend-item"><span class="map-legend-dot"></span>Disponible</span>
      <span class="map-legend-item"><span class="map-legend-dot is-busy"></span>Presque complet</span>
      <span class="map-legend-item"><span class="map-legend-dot is-full"></span>Complet</span>
    </div>

    <div class="smartpark-map-attrib">© <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a></div>
  </div>

  <div class="flex between center mb16">
    <p class="muted small"><strong id="count" style="color:var(--text)">6</strong> parkings trouvés</p>
    <span class="badge mint"><span class="dot"></span> Disponibilités en direct</span>
  </div>

  <div class="grid g3" id="results"></div>
<script src="<?= url('assets/front/vendor/leaflet/leaflet.js') ?>?v=1"></script>
<script src="<?= url('assets/front/js/data.js') ?>?v=1"></script>
<script src="<?= url('assets/front/js/common.js') ?>?v=1"></script>
<script src="<?= url('assets/front/js/map.js') ?>?v=1"></script>
<script src="<?= url('assets/front/js/search.js') ?>?v=1"></script>
</section>
