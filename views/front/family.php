<section class="section container">
  <?= flash_html() ?>
  <div class="flex between center wrap gap16">
    <div>
      <div class="eyebrow">Module famille</div>
      <h1>Mes fiches famille</h1>
      <p class="muted mt8">Créez une fiche, ajoutez des membres et partagez une carte publique.</p>
    </div>
    <a class="btn" href="<?= url('family/create') ?>">+ Nouvelle famille</a>
  </div>

  <div class="grid g4 mt32">
    <div class="card"><span class="badge">Fiches</span><div class="price mt16"><?= e($stats['families']) ?></div></div>
    <div class="card"><span class="badge mint">Membres</span><div class="price mt16"><?= e($stats['members']) ?></div></div>
  </div>

  <?php if (!empty($error)): ?>
    <div class="alert alert-error mt24"><?= e($error) ?></div>
  <?php endif; ?>

  <?php if (!empty($showForm)): ?>
    <?php include __DIR__ . '/family/_form.php'; ?>
  <?php endif; ?>

  <div class="mt32">
    <?php include __DIR__ . '/family/_list.php'; ?>
  </div>
</section>
