<?php include __DIR__ . '/../partials/head.php'; ?>
<body class="back login-body auth-body">
<div class="login-shell">
  <div class="login-aside">
    <div class="login-aside-inner">
      <span class="logo-mark lg-mark">P</span>
      <h2>SmartPark<br><span class="grad">Administration</span></h2>
      <p class="muted">Espace réservé au rôle <b>Admin</b>. Sessions PHP, mots de passe hachés et contrôle d’accès centralisé.</p>
      <div class="login-points">
        <span><i>✓</i> CRUD utilisateurs</span>
        <span><i>✓</i> Rôles & statuts</span>
        <span><i>✓</i> Thème clair / sombre</span>
      </div>
    </div>
  </div>

  <main class="login-panel">
    <div class="login-card">
      <a class="login-home" href="<?= url('') ?>"><span class="arrow" aria-hidden="true">←</span> Retour à l'accueil</a>
      <div class="text-center">
        <span class="eyebrow">Connexion sécurisée</span>
        <h1 class="mt16">Espace administrateur</h1>
        <p class="muted small mt8">Un conducteur connecté ici sera refusé.</p>
      </div>
      <div class="divider"></div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= url('admin/login') ?>" data-validate>
        <?= csrf_field() ?>
        <div class="field mb16">
          <label>E-mail administrateur</label>
          <input class="input" name="email" type="email" data-rule="required email" value="<?= old('email', 'admin@smartpark.tn') ?>">
        </div>
        <div class="field mb24">
          <label>Mot de passe</label>
          <input class="input" name="password" type="password" data-rule="required" placeholder="admin123">
        </div>
        <button class="btn lg full" type="submit">Ouvrir la session →</button>
      </form>

      <div class="divider"></div>
      <div class="login-foot">
        <a href="<?= url('login') ?>">Connexion utilisateur</a>
        <span class="tiny muted">Démo : admin@smartpark.tn / admin123</span>
      </div>
    </div>
  </main>
</div>
<script src="<?= url('assets/front/js/form-validation.js') ?>"></script>
<script>SPARK.initPage();</script>
</body>
</html>
