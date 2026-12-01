<?= flash_html() ?>
<div class="page-head">
  <div><div class="eyebrow">Front office · Parkings</div><h1>Consultez les parkings et choisissez une place</h1><p class="muted small">Consultez les parkings actifs et réservez une place pour un créneau futur.</p></div>
</div>
<?php if (!$dbReady): ?>
  <div class="alert alert-error">La base MySQL n’est pas disponible. Démarrez MySQL et importez <code>database.sql</code>.</div>
<?php elseif (empty($parkings)): ?>
  <div class="panel"><p>Aucun parking actif n’est encore publié.</p></div>
<?php else: ?>
  <div class="grid g2">
    <?php foreach ($parkings as $parking): ?>
      <article class="card">
        <div class="eyebrow"><?= e($parking['city']) ?></div>
        <h2 class="mt8"><?= e($parking['name']) ?></h2>
        <p class="muted"><?= e($parking['address']) ?></p>
        <?php if ($parking['description']): ?><p><?= e($parking['description']) ?></p><?php endif; ?>
        <p class="badge mint"><?= (int) $parking['spots_active'] ?> place(s) active(s)</p>
        <p class="muted small"><?= (int) $parking['spots_total'] ?> place(s) au total</p>
        <a class="btn mt16" href="<?= url('parking/view&id=' . (int) $parking['id']) ?>">Voir les places →</a>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
