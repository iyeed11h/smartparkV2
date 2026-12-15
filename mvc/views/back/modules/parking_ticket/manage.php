<?php
/**
 * Vue back office — 2e table du module Parking : parking_tickets.
 * Modele : models/TicketModel.php
 * Controleur : controllers/ParkingTicketController.php
 */
$records        = isset($records) ? $records : array();
$owners         = isset($owners) ? $owners : array();
$filters        = isset($filters) ? $filters : array('status' => '', 'parking' => '', 'q' => '');
$parkingOptions = isset($parkingOptions) ? $parkingOptions : array();
$statuses       = isset($statuses) ? $statuses : array();
$stats          = isset($stats) ? $stats : array(
    'total' => 0, 'parked' => 0, 'reserved' => 0, 'entries_today' => 0,
    'exits_today' => 0, 'revenue' => 0,
);
$filteredAmount = isset($filteredAmount) ? $filteredAmount : 0;
$filteredTotal  = isset($filteredTotal) ? $filteredTotal : 0;
$cancelUrl      = isset($cancelUrl) ? $cancelUrl : '';
$deleteUrl      = isset($deleteUrl) ? $deleteUrl : '';
$resetUrl       = isset($resetUrl) ? $resetUrl : '';
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Module Parking</div>
    <h1>Billets de parking</h1>
    <p class="muted small">Deuxième table du module Parking : billets QR, statuts, places et propriétaires (jointure users).</p>
  </div>
  <span class="badge mint"><?= (int) $stats['total'] ?> billet(s)</span>
</div>

<div class="mb16"><?= back_button('admin/parkings', '← Gestion des parkings') ?></div>

<?= flash_html() ?>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px" class="mb24">
  <div class="panel"><span class="badge">Total</span><div class="price mt8"><?= (int) $stats['total'] ?></div></div>
  <div class="panel"><span class="badge violet">Réservés</span><div class="price mt8"><?= (int) $stats['reserved'] ?></div></div>
  <div class="panel"><span class="badge mint">Entrés</span><div class="price mt8"><?= (int) $stats['parked'] ?></div></div>
  <div class="panel"><span class="badge blue">Entrées aujourd’hui</span><div class="price mt8"><?= (int) $stats['entries_today'] ?></div></div>
  <div class="panel"><span class="badge orange">Recettes</span><div class="price mt8"><?= format_dt($stats['revenue']) ?></div></div>
</div>

<div class="panel mb24">
  <h2 class="mb16">Filtrer les billets</h2>
  <form method="get" action="<?= e(url('admin/parking-tickets')) ?>">
    <input type="hidden" name="page" value="admin/parking-tickets">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;align-items:end">
      <label class="field" style="display:block">
        <span class="muted" style="display:block;margin-bottom:6px">Statut</span>
        <select class="input" name="status" style="width:100%">
          <option value="">Tous les statuts</option>
          <?php foreach ($statuses as $status): ?>
            <option value="<?= e($status) ?>" <?= $filters['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
          <?php endforeach; ?>
        </select>
      </label>

      <label class="field" style="display:block">
        <span class="muted" style="display:block;margin-bottom:6px">Parking</span>
        <select class="input" name="parking" style="width:100%">
          <option value="">Tous les parkings</option>
          <?php foreach ($parkingOptions as $parking): ?>
            <option value="<?= e($parking) ?>" <?= $filters['parking'] === $parking ? 'selected' : '' ?>><?= e($parking) ?></option>
          <?php endforeach; ?>
        </select>
      </label>

      <label class="field" style="display:block">
        <span class="muted" style="display:block;margin-bottom:6px">Recherche</span>
        <input class="input" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Code, place, référence…" style="width:100%">
      </label>

      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <button class="btn primary" type="submit">Filtrer</button>
        <a class="btn outline" href="<?= e($resetUrl) ?>">Réinitialiser</a>
      </div>
    </div>
  </form>
</div>

<div class="panel" style="overflow-x:auto">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap" class="mb16">
    <h2 style="margin:0">Billets enregistrés</h2>
    <span class="badge"><?= (int) $filteredTotal ?> résultat(s) · <?= format_dt($filteredAmount) ?></span>
  </div>

  <?php if (!$records): ?>
    <p class="muted">Aucun billet ne correspond aux filtres.</p>
  <?php else: ?>
    <table class="table" style="width:100%">
      <thead><tr>
        <th>Code</th><th>Parking</th><th>Place</th><th>Date</th><th>Créneau</th>
        <th>Heures</th><th>Montant</th><th>Statut</th><th>Propriétaire (jointure)</th><th>Actions</th>
      </tr></thead>
      <tbody>
        <?php foreach ($records as $row): ?>
          <tr>
            <td>
              <b><?= e($row['code']) ?></b>
              <?php if ($row['reservation_ref'] !== ''): ?>
                <div class="muted small"><?= e($row['reservation_ref']) ?></div>
              <?php endif; ?>
            </td>
            <td><?= e($row['parking']) ?></td>
            <td><?= e($row['spot']) ?></td>
            <td><?= e($row['date'] !== '' ? date('d/m/Y', strtotime($row['date'])) : '—') ?></td>
            <td><?= e($row['slot'] !== '' ? $row['slot'] : '—') ?></td>
            <td><?= e((string) $row['hours']) ?> h</td>
            <td><?= format_dt($row['amount']) ?></td>
            <td><span class="badge <?= e(TicketModel::statusTone($row['status'])) ?>"><?= e($row['status']) ?></span></td>
            <td><?= e(isset($owners[(string) $row['user_id']]) ? $owners[(string) $row['user_id']] : 'Utilisateur #' . $row['user_id']) ?></td>
            <td style="white-space:nowrap">
              <?php if ($row['status'] === 'Réservé'): ?>
                <form method="post" action="<?= e($cancelUrl) ?>" class="inline-form" data-confirm="Annuler ce billet ?">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                  <button class="btn ghost sm" type="submit">Annuler</button>
                </form>
              <?php endif; ?>

              <?php if ($row['status'] !== 'Entré'): ?>
                <form method="post" action="<?= e($deleteUrl) ?>" class="inline-form" data-confirm="Supprimer ce billet ?">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                  <button class="btn ghost sm" type="submit">Supprimer</button>
                </form>
              <?php else: ?>
                <span class="badge mint">En cours</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
