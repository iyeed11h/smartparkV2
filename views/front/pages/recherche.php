<?php
/** Vue MVC générée depuis views/front/recherche.html — layout views/front/layout.php. */
?>
<section class="section container page">
<?= flash_html() ?>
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
      <button class="btn outline sm" id="map-btn">🗺️ Carte</button>
      <select class="input" id="sort" style="width:180px">
        <option value="distance">Trier par distance</option>
        <option value="price">Prix le plus bas</option>
        <option value="free">Plus de places libres</option>
      </select>
    </div>
  </div>

  <!-- carte simplifiée (cachée au début) -->
  <div id="map" class="map3d hidden mb24" style="height:240px"></div>

  <div class="flex between center mb16">
    <p class="muted small"><strong id="count" style="color:var(--text)">6</strong> parkings trouvés</p>
    <span class="badge mint"><span class="dot"></span> Disponibilités en direct</span>
  </div>

  <div class="grid g3" id="results"></div>
<script src="<?= url('assets/front/js/data.js') ?>"></script>
<script src="<?= url('assets/front/js/common.js') ?>"></script>
<script src="<?= url('assets/front/js/search.js') ?>"></script>
</section>
