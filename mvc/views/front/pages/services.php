<?php
/** Vue MVC du module Services — layout views/front/layout.php. */
$services       = isset($services) ? $services : array();
$categories     = isset($categories) ? $categories : array();
$myReservations = isset($myReservations) ? $myReservations : array();
$parkings       = isset($parkings) ? $parkings : array();
$slots          = isset($slots) ? $slots : array();
$errors         = isset($errors) ? $errors : array();
$values         = isset($values) ? $values : array();

/** Valeur courante d'un champ du formulaire de réservation. */
if (!function_exists('service_value')) {
    function service_value($values, $key, $default = '')
    {
        return isset($values[$key]) ? (string) $values[$key] : $default;
    }
}
$selectedService = service_value($values, 'service', isset($services[0]) ? $services[0]['name'] : '');
$selectedParking = service_value($values, 'parking', isset($parkings[0]) ? $parkings[0] : '');
$selectedDate    = service_value($values, 'date', date('Y-m-d'));
$selectedSlot    = service_value($values, 'slot', isset($slots[0]) ? $slots[0] : '08:00');
?>
<section class="section container page">
<?= flash_html() ?>
<div class="mb16"><?= back_button('user-space') ?></div>
  <p class="tiny muted mb16">Modèle <code>ServiceModel</code> : <?= count($services) ?> services dans <?= count($categories) ?> catégories.</p>
  <div class="flex between center wrap gap24 mb32">
    <div>
      <div class="eyebrow">Nouveau module</div>
      <h1 class="mt8" style="font-size:clamp(30px,4vw,48px)">Services complémentaires</h1>
      <p class="muted mt8">Lavage, maintenance et recharge pendant votre stationnement.</p>
    </div>
    <span class="badge lime">✨ Nouveau</span>
  </div>

  <div class="grid" style="grid-template-columns:minmax(0,1fr) 340px;gap:24px">
    <!-- Formulaire de réservation : enregistré dans service_reservations -->
    <div class="panel">
      <h3>Réserver un service</h3>
      <p class="muted small mt8">Choisissez le service, le créneau et le parking.</p>
      <div class="divider"></div>

      <?php if ($errors): ?>
        <div class="alert alert-error" role="alert">
          <strong>Veuillez corriger :</strong>
          <ul class="mt8" style="padding-left:20px"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>

      <form method="post" action="<?= e(url('services')) ?>" class="mt16">
        <?= csrf_field() ?>

        <label class="field" style="display:block;margin-bottom:16px">
          <span class="tiny upper muted">1. Service</span>
          <select class="input mt8" name="service" required>
            <?php foreach ($services as $service): ?>
              <option value="<?= e($service['name']) ?>" <?= $selectedService === $service['name'] ? 'selected' : '' ?>>
                <?= e($service['name']) ?> — <?= format_dt($service['price']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </label>

        <label class="field" style="display:block;margin-bottom:16px">
          <span class="tiny upper muted">2. Date</span>
          <input class="input mt8" type="date" name="date" required min="<?= e(date('Y-m-d')) ?>" value="<?= e($selectedDate) ?>">
        </label>

        <label class="field" style="display:block;margin-bottom:16px">
          <span class="tiny upper muted">3. Créneau souhaité</span>
          <select class="input mt8" name="slot" required>
            <?php foreach ($slots as $slot): ?>
              <option value="<?= e($slot) ?>" <?= $selectedSlot === $slot ? 'selected' : '' ?>><?= e($slot) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <label class="field" style="display:block;margin-bottom:16px">
          <span class="tiny upper muted">4. Parking</span>
          <select class="input mt8" name="parking" required>
            <?php foreach ($parkings as $parking): ?>
              <option value="<?= e($parking) ?>" <?= $selectedParking === $parking ? 'selected' : '' ?>><?= e($parking) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <button class="btn lg full" type="submit">Réserver ce service →</button>
      </form>
    </div>

    <!-- Réservations de services du compte connecté -->
    <div class="panel" style="height:fit-content">
      <div class="flex between center"><h3>Mes services réservés</h3><span class="badge mint"><?= count($myReservations) ?></span></div>
      <div class="divider"></div>

      <?php if (!$myReservations): ?>
        <p class="muted small">Aucune réservation de service pour le moment.</p>
      <?php else: ?>
        <?php foreach ($myReservations as $reservation): ?>
          <div class="flex between gap12 mb16" style="align-items:flex-start">
            <div>
              <b><?= e($reservation['service']) ?></b>
              <p class="muted small mt8"><?= e($reservation['parking']) ?> · <?= e($reservation['date']) ?> · <?= e($reservation['slot']) ?></p>
            </div>
            <div style="text-align:right;white-space:nowrap">
              <span class="badge mint"><?= e($reservation['status']) ?></span>
              <p class="muted small mt8"><?= format_dt($reservation['amount']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

      <a class="btn outline sm full mt16" href="<?= e(url('service-reservations/manage')) ?>">Gérer mes réservations de services</a>
    </div>
  </div>
</section>
