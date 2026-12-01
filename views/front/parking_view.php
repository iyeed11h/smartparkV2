<?= flash_html() ?>
<div class="page-head">
  <div><div class="eyebrow"><a href="<?= url('parkings') ?>">Parkings</a> · <?= e($parking['city']) ?></div><h1><?= e($parking['name']) ?></h1><p class="muted"><?= e($parking['address']) ?></p></div>
</div>
<?php if (!empty($parking['description'])): ?><p class="muted mb24"><?= e($parking['description']) ?></p><?php endif; ?>
<div class="panel mb24">
  <h2>Places actives à réserver</h2>
  <p class="muted small">Le tarif est calculé côté serveur. Une place ne peut pas avoir deux réservations qui se chevauchent.</p>
  <div class="divider"></div>
  <?php if (empty($spots)): ?>
    <p>Aucune place active dans ce parking.</p>
  <?php else: ?>
    <div class="table-wrap"><table><thead><tr><th>Place</th><th>Niveau</th><th>Tarif / heure</th><th>Réserver</th></tr></thead><tbody>
    <?php foreach ($spots as $spot): ?>
      <tr>
        <td><strong><?= e($spot['label']) ?></strong></td>
        <td><?= (int) $spot['level'] ?></td>
        <td><?= number_format((float) $spot['hourly_rate'], 3, ',', ' ') ?> DT</td>
        <td>
          <?php if (is_logged_in()): ?>
          <form method="post" action="<?= url('parking/book') ?>" data-validate class="flex center gap8 wrap">
            <?= csrf_field() ?>
            <input type="hidden" name="parking_id" value="<?= (int) $parking['id'] ?>">
            <input type="hidden" name="spot_id" value="<?= (int) $spot['id'] ?>">
            <label class="sr-only" for="start-<?= (int) $spot['id'] ?>">Début</label>
            <input class="input" id="start-<?= (int) $spot['id'] ?>" type="datetime-local" name="starts_at" min="<?= e($minStart) ?>" required aria-label="Début de la réservation">
            <label class="sr-only" for="duration-<?= (int) $spot['id'] ?>">Durée</label>
            <select class="input" id="duration-<?= (int) $spot['id'] ?>" name="duration" required aria-label="Durée en heures">
              <?php for ($h = 1; $h <= 12; $h++): ?><option value="<?= $h ?>"><?= $h ?> h</option><?php endfor; ?>
            </select>
            <button class="btn sm" type="submit">Réserver</button>
          </form>
          <?php else: ?>
            <a class="btn outline sm" href="<?= url('login') ?>">Connectez-vous pour réserver</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
  <?php endif; ?>
</div>
<a class="btn outline" href="<?= url('parkings') ?>">← Tous les parkings</a>
