<?php
/**
 * Vue MVC du module Véhicules — layout views/front/layout.php.
 * Liste réelle (PDO) des véhicules du conducteur, avec modification,
 * suppression et accès aux documents du véhicule.
 */
$vehicles = isset($vehicles) ? $vehicles : array();
$stats    = isset($stats) ? $stats : array('total' => 0, 'primary' => 0, 'secondary' => 0);

$docTotal   = 0;
$docExpired = 0;
$docSoon    = 0;
foreach ($vehicles as $vehicle) {
    $docTotal   += (int) $vehicle['doc_total'];
    $docExpired += (int) $vehicle['doc_expired'];
    $docSoon    += (int) $vehicle['doc_soon'];
}
?>
<section class="section container page">
<?= flash_html() ?>
<div class="mb16"><?= back_button('user-space') ?></div>

<div class="flex between center wrap gap24 mb32">
  <div>
    <div class="eyebrow">Mon espace</div>
    <h1 class="mt8" style="font-size:clamp(30px,4vw,48px)">Mes véhicules</h1>
    <p class="muted mt8">
      <?= (int) $stats['total'] ?> véhicule(s) · <?= (int) $docTotal ?> document(s)
      <?php if ($docExpired > 0): ?> · <span style="color:#ff9a9a"><?= (int) $docExpired ?> à régulariser</span><?php endif; ?>
      <?php if ($docSoon > 0): ?> · <span style="color:var(--orange)"><?= (int) $docSoon ?> expire bientôt</span><?php endif; ?>
    </p>
  </div>
  <div class="flex gap8 wrap">
    <a class="btn primary" href="<?= e(url('vehicule/manage')) ?>">+ Ajouter un véhicule</a>
    <a class="btn outline" href="<?= e(url('vehicule-documents/manage')) ?>">📄 Documents</a>
  </div>
</div>

<?php if (!$vehicles): ?>
  <div class="card" style="padding:28px">
    <h3>Aucun véhicule enregistré</h3>
    <p class="muted mt8">Ajoutez votre premier véhicule pour gérer ses papiers : assurance, carte grise, visite technique et vignette.</p>
    <a class="btn primary mt16" href="<?= e(url('vehicule/manage')) ?>">Ajouter mon véhicule</a>
  </div>
<?php else: ?>
  <div class="grid g2">
    <?php foreach ($vehicles as $vehicle): ?>
      <div class="card">
        <div class="flex between center">
          <div style="font-size:34px">🚗</div>
          <div class="flex gap8 wrap">
            <span class="badge <?= $vehicle['role'] === 'Principal' ? 'mint' : 'violet' ?>"><?= e($vehicle['role']) ?></span>
            <?php if ((int) $vehicle['doc_expired'] > 0): ?>
              <span class="badge red">⚠ <?= (int) $vehicle['doc_expired'] ?> à régulariser</span>
            <?php elseif ((int) $vehicle['doc_soon'] > 0): ?>
              <span class="badge orange">⏳ <?= (int) $vehicle['doc_soon'] ?> expire bientôt</span>
            <?php elseif ((int) $vehicle['doc_total'] > 0): ?>
              <span class="badge mint">✓ Documents valides</span>
            <?php else: ?>
              <span class="badge">Sans document</span>
            <?php endif; ?>
          </div>
        </div>
        <h3 class="mt16"><?= e($vehicle['brand']) ?></h3>
        <p class="muted small mt8"><?= e($vehicle['plate']) ?> · <?= e($vehicle['type']) ?></p>
        <div class="divider"></div>
        <div class="flex gap8 wrap">
          <a class="btn outline sm" href="<?= e(url('vehicule/manage')) ?>&id=<?= e($vehicle['id']) ?>">Modifier</a>
          <a class="btn ghost sm" href="<?= e(url('vehicule-documents/manage')) ?>&vehicle_id=<?= e($vehicle['id']) ?>">Documents (<?= (int) $vehicle['doc_total'] ?>)</a>
          <?php if ($vehicle['role'] === 'Principal'): ?>
            <span class="tiny muted" title="Le véhicule principal ne peut pas être supprimé">🔒 Principal non supprimable</span>
          <?php else: ?>
            <form method="post" action="<?= e(url('vehicule/delete')) ?>" class="inline-form" data-confirm="Supprimer ce véhicule ?">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= e($vehicle['id']) ?>">
              <button class="btn danger sm" type="submit">Supprimer</button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
</section>
