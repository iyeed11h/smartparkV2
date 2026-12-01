<?= flash_html() ?>
<div class="page-head"><div><div class="eyebrow">Front office · Conducteur</div><h1>Mes réservations</h1><p class="muted small">Annulez une réservation avant son heure de début.</p></div><a class="btn outline" href="<?= url('parkings') ?>">Trouver un parking</a></div>
<?php if (!$dbReady): ?>
  <div class="alert alert-error">La base MySQL n’est pas disponible. Démarrez MySQL et importez <code>database.sql</code>.</div>
<?php elseif (empty($reservations)): ?>
  <div class="panel">Vous n’avez pas encore de réservation.</div>
<?php else: ?>
  <div class="panel table-wrap"><table><thead><tr><th>Parking</th><th>Place</th><th>Début</th><th>Fin</th><th>Total</th><th>Statut</th><th>Action</th></tr></thead><tbody>
  <?php foreach ($reservations as $reservation): ?>
    <tr>
      <td><?= e($reservation['parking_name']) ?><div class="muted tiny"><?= e($reservation['address']) ?>, <?= e($reservation['city']) ?></div></td>
      <td><?= e($reservation['spot_label']) ?> · niveau <?= (int) $reservation['level'] ?></td>
      <td><?= e(date('d/m/Y H:i', strtotime($reservation['starts_at']))) ?></td>
      <td><?= e(date('d/m/Y H:i', strtotime($reservation['ends_at']))) ?></td>
      <td><?= number_format((float) $reservation['total_price'], 3, ',', ' ') ?> DT</td>
      <td><span class="badge <?= $reservation['status'] === 'Confirmed' ? 'mint' : '' ?>"><?= e($reservation['status']) ?></span></td>
      <td>
        <?php if ($reservation['status'] === 'Confirmed' && strtotime($reservation['starts_at']) > time()): ?>
        <form method="post" action="<?= url('reservation/cancel') ?>" data-confirm="Annuler cette réservation ?">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $reservation['id'] ?>">
          <button class="btn ghost sm danger" type="submit">Annuler</button>
        </form>
        <?php else: ?>—<?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?php endif; ?>
