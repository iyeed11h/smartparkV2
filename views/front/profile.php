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

  <!-- Accès rapide aux modules depuis le profil : la navbar reste légère. -->
  <div class="card mt24">
    <h2 class="mb16">Mes modules</h2>
    <p class="muted mb16">Gérer directement mes données SmartPark.</p>
    <div class="flex gap12 wrap">
      <a class="btn outline sm" href="<?= url('parkings/manage') ?>">🅿️ Mes parkings</a>
      <a class="btn outline sm" href="<?= url('reservation/manage') ?>">📅 Mes réservations</a>
      <a class="btn outline sm" href="<?= url('service/manage') ?>">🧼 Mes services</a>
      <a class="btn outline sm" href="<?= url('abonnements/manage') ?>">🎫 Mes abonnements</a>
      <a class="btn outline sm" href="<?= url('vehicule/manage') ?>">🚗 Mes véhicules</a>
      <a class="btn outline sm" href="<?= url('reclamations/manage') ?>">💬 Mes réclamations</a>
    </div>
  </div>
</section>
