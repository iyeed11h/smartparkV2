<section class="section container">
  <?= flash_html() ?>
  <div class="flex between center wrap gap16">
    <div>
      <div class="eyebrow">Espace utilisateur</div>
      <h1>Bonjour <?= e($user['name']) ?> 👋</h1>
      <p class="muted mt8">Votre espace SmartPark. Aucun outil de gestion n'est visible ici.</p>
    </div>
    <span class="badge mint"><?= e($user['role']) ?></span>
  </div>

  <div class="grid g4 mt32">
    <div class="card"><span class="badge">Identifiant</span><div class="price mt16"><?= e($user['id']) ?></div></div>
    <div class="card"><span class="badge mint">Rôle</span><div class="price mt16" style="font-size:24px"><?= e($user['role']) ?></div></div>
    <div class="card"><span class="badge violet">Statut</span><div class="price mt16" style="font-size:24px"><?= e($user['status']) ?></div></div>
    <div class="card"><span class="badge orange">Inscrit le</span><div class="price mt16" style="font-size:24px"><?= e($user['created']) ?></div></div>
  </div>

  <div class="bento mt32">
    <a class="card" href="<?= url('profile') ?>"><h3>👤 Mon profil</h3><p class="muted">Voir mes informations de compte.</p></a>
    <a class="card" href="<?= url('family') ?>"><h3>👨‍👩‍👧 Familles</h3><p class="muted">Créer et partager une fiche famille.</p></a>
    <a class="card" href="<?= url('forgot-password') ?>"><h3>🔑 Mot de passe</h3><p class="muted">Demander une réinitialisation.</p></a>
    <a class="card" href="<?= url('logout') ?>"><h3>🚪 Déconnexion</h3><p class="muted">Fermer ma session en sécurité.</p></a>
  </div>
</section>
