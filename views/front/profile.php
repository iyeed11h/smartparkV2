<section class="section container narrow">
  <?= flash_html() ?>
  <div class="section-head">
    <div class="eyebrow">Mon compte</div>
    <h1>Mon profil</h1>
  </div>
  <div class="card">
    <div class="flex between center wrap gap16">
      <div>
        <h2><?= e($user['name']) ?></h2>
        <p class="muted mt8"><?= e($user['email']) ?></p>
      </div>
      <span class="badge mint"><?= e($user['role']) ?></span>
    </div>
    <div class="divider"></div>
    <dl class="profile-list">
      <dt>Identifiant</dt><dd><?= e($user['id']) ?></dd>
      <dt>Rôle</dt><dd><?= e($user['role']) ?></dd>
      <dt>Statut</dt><dd><?= e($user['status']) ?></dd>
      <dt>Inscrit le</dt><dd><?= e($user['created']) ?></dd>
    </dl>
    <div class="flex gap12 wrap mt24">
      <a class="btn" href="<?= url('user-space') ?>">Mon espace</a>
      <a class="btn outline" href="<?= url('logout') ?>">Déconnexion</a>
    </div>
  </div>
</section>
