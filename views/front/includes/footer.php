<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a class="logo" href="<?= url('') ?>"><span class="logo-mark">P</span>SmartPark</a>
        <p class="muted mt16"><?= e(t('tagline')) ?>. Gérez vos accès et vos utilisateurs en toute sécurité.</p>
        <div class="flex gap8 mt16">
          <span class="badge mint">MVC PHP</span>
          <span class="badge violet">CSRF</span>
          <span class="badge lime">bcrypt</span>
        </div>
      </div>
      <div>
        <h4 class="mb16">Compte</h4>
        <?php if (is_logged_in()): ?>
          <a href="<?= url('user-space') ?>">Mon espace</a>
          <a href="<?= url('family') ?>">Familles</a>
          <a href="<?= url('profile') ?>">Mon profil</a>
          <a href="<?= url('logout') ?>">Déconnexion</a>
        <?php else: ?>
          <a href="<?= url('login') ?>">Connexion</a>
          <a href="<?= url('register') ?>">Créer un compte</a>
          <a href="<?= url('forgot-password') ?>">Mot de passe oublié</a>
        <?php endif; ?>
      </div>
      <?php if (has_role(array('Admin'))): ?>
        <div>
          <h4 class="mb16">Administration</h4>
          <a href="<?= url('admin') ?>">Tableau de bord</a>
          <a href="<?= url('admin/users') ?>">Utilisateurs</a>
          <a href="<?= url('legacy/admin') ?>">Ancienne démo</a>
        </div>
      <?php endif; ?>
      <div>
        <h4 class="mb16">Contact</h4>
        <span class="muted">Tunis, Tunisie</span>
        <span class="muted">contact@smartpark.tn</span>
        <a class="mt16" href="<?= url('legacy/index') ?>">Version statique</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2026 SmartPark. Tous droits réservés.</span>
      <span>Projet Web 2A — Gestion utilisateurs & rôles</span>
    </div>
  </div>
</footer>
