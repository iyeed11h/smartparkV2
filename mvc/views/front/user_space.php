<section class="section container">
  <?= flash_html() ?>
  <div class="flex between center wrap gap16">
    <div>
      <div class="eyebrow">Espace utilisateur</div>
      <h1>Bonjour <?= e($user['name']) ?> 👋</h1>
      <p class="muted mt8">Retrouvez ici tous vos modules SmartPark : gérez vos données et accédez aux services.</p>
    </div>
    <span class="badge mint"><?= e($user['role']) ?></span>
  </div>

  <div class="grid g4 mt32">
    <div class="card"><span class="badge">Identifiant</span><div class="price mt16"><?= e($user['id']) ?></div></div>
    <div class="card"><span class="badge mint">Rôle</span><div class="price mt16" style="font-size:24px"><?= e($user['role']) ?></div></div>
    <div class="card"><span class="badge violet">Statut</span><div class="price mt16" style="font-size:24px"><?= e($user['status']) ?></div></div>
    <div class="card"><span class="badge orange">Inscrit le</span><div class="price mt16" style="font-size:24px"><?= e($user['created']) ?></div></div>
  </div>

  <!-- Tous les modules sont ici : la navbar reste légère. -->
  <h2 class="mt32">Mes données</h2>
  <p class="muted mt8">Créer, modifier et supprimer vos enregistrements (CRUD lié à votre compte).</p>
  <div class="bento mt24">
    <a class="card" href="<?= url('parkings/manage') ?>"><h3>🅿️ Mes parkings</h3><p class="muted">Gérer mes parkings et leurs places.</p></a>
    <a class="card" href="<?= url('reservation/manage') ?>"><h3>📅 Mes réservations</h3><p class="muted">Suivre et modifier mes réservations.</p></a>
    <a class="card" href="<?= url('service/manage') ?>"><h3>🧼 Mes services</h3><p class="muted">Gérer mes prestations complémentaires.</p></a>
    <a class="card" href="<?= url('abonnements/manage') ?>"><h3>🎫 Mes abonnements</h3><p class="muted">Gérer mes formules d’abonnement.</p></a>
    <a class="card" href="<?= url('vehicule/manage') ?>"><h3>🚗 Mes véhicules</h3><p class="muted">Gérer mes véhicules enregistrés.</p></a>
    <a class="card" href="<?= url('reclamations/manage') ?>"><h3>💬 Mes réclamations</h3><p class="muted">Suivre mes avis et réclamations.</p></a>
  </div>

  <h2 class="mt32">Services SmartPark</h2>
  <p class="muted mt8">Consulter les pages publiques des modules.</p>
  <div class="bento mt24">
    <a class="card" href="<?= url('recherche') ?>"><h3>🔍 Rechercher</h3><p class="muted">Trouver un parking disponible.</p></a>
    <a class="card" href="<?= url('reservations') ?>"><h3>📅 Réservations</h3><p class="muted">Voir les réservations et leur statut.</p></a>
    <a class="card" href="<?= url('paiement') ?>"><h3>💳 Paiement</h3><p class="muted">Régler une réservation en ligne.</p></a>
    <a class="card" href="<?= url('notifications') ?>"><h3>🔔 Notifications</h3><p class="muted">Suivre les alertes et billets en temps réel.</p></a>
    <?php if (has_role(array('Admin', 'Agent'))): ?>
      <a class="card" href="<?= url('agent') ?>"><h3>🛡 Console Agent</h3><p class="muted">Valider les entrées / sorties et scanner les QR.</p></a>
    <?php endif; ?>
    <?php if (has_role(array('Admin'))): ?>
      <a class="card" href="<?= url('admin/analytics') ?>"><h3>📈 Analytique</h3><p class="muted">Revenus, occupation et export CSV.</p></a>
    <?php endif; ?>
    <a class="card" href="<?= url('services') ?>"><h3>🧼 Services</h3><p class="muted">Découvrir les services complémentaires.</p></a>
    <a class="card" href="<?= url('abonnement') ?>"><h3>🎫 Abonnement</h3><p class="muted">Comparer les formules disponibles.</p></a>
    <a class="card" href="<?= url('vehicules') ?>"><h3>🚗 Véhicules</h3><p class="muted">Gérer et consulter mes véhicules.</p></a>
    <a class="card" href="<?= url('avis') ?>"><h3>⭐ Avis</h3><p class="muted">Donner mon avis sur un parking.</p></a>
  </div>

  <h2 class="mt32">Mon compte</h2>
  <div class="bento mt24">
    <a class="card" href="<?= url('profile') ?>"><h3>👤 Mon profil</h3><p class="muted">Voir mes informations de compte.</p></a>
    <a class="card" href="<?= url('forgot-password') ?>"><h3>🔑 Mot de passe</h3><p class="muted">Demander une réinitialisation.</p></a>
    <a class="card" href="<?= url('logout') ?>"><h3>🚪 Déconnexion</h3><p class="muted">Fermer ma session en sécurité.</p></a>
  </div>
</section>
