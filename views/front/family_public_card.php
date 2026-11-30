<section class="section container narrow">
  <?= flash_html() ?>
  <div class="card text-center">
    <?php if (!$family): ?>
      <span class="badge">Carte publique</span>
      <h1 class="mt16">Fiche introuvable</h1>
      <p class="muted">Le jeton « <?= e($token) ?> » ne correspond à aucune fiche.</p>
    <?php else: ?>
      <span class="badge mint">Carte publique</span>
      <h1 class="mt16"><?= e($family['name']) ?></h1>
      <p class="muted"><?= e($family['address']) ?></p>
      <div class="mt24"><?= QrCode::svg('smartpark-family:' . $family['token'], 180) ?></div>
      <p class="tiny muted mt16">Publiée le <?= e($family['created']) ?> · <?= e(count($family['members'])) ?> membre(s)</p>
      <p class="tiny muted">Seules les informations non personnelles sont affichées.</p>
    <?php endif; ?>
    <div class="mt24"><a class="btn outline" href="<?= url('') ?>">Retour à l’accueil</a></div>
  </div>
</section>
