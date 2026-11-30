<?php
/** Vue MVC générée depuis views/front/reservations.html — layout views/front/layout.php. */
?>
<section class="section container page">
<?= flash_html() ?>
<p class="tiny muted mb16">Modèle <code>ReservationModel</code> : <?= count($reservations) ?> réservations, <?= (int) $stats['paid'] ?> payées.</p>
  <div class="flex between center wrap gap24 mb32">
    <div><div class="eyebrow">Mon espace</div><h1 class="mt8" style="font-size:clamp(30px,4vw,48px)">Mes réservations</h1>
    <p class="muted mt8">Suivez, modifiez ou annulez vos réservations.</p></div>
    <a class="btn" href="<?= url('recherche') ?>">+ Nouvelle réservation</a>
  </div>

  <div class="flex gap8 wrap mb24" id="tabs"></div>
  <div class="grid" id="list" style="gap:16px"></div>
<script src="<?= url('assets/front/js/data.js') ?>"></script>
<script src="<?= url('assets/front/js/common.js') ?>"></script>
<script src="<?= url('assets/front/js/reservations.js') ?>"></script>
</section>
