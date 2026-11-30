<div class="login-shell">
  <div class="login-aside">
    <div class="login-aside-inner">
      <span class="logo-mark lg-mark">P</span>
      <h2>SmartPark<br><span class="grad">Espace conducteur</span></h2>
      <p class="muted">Un seul compte pour votre espace personnel, vos fiches famille et vos accès. Sessions PHP et mots de passe hachés.</p>
      <div class="login-points">
        <span><i>✓</i> Espace personnel</span>
        <span><i>✓</i> Module famille & QR code</span>
        <span><i>✓</i> Accès réservé par rôle</span>
      </div>
    </div>
  </div>

  <main class="login-panel">
    <div class="login-card">
      <a class="login-home" href="<?= url('') ?>"><span class="arrow" aria-hidden="true">←</span> Retour à l'accueil</a>
      <div class="text-center">
        <span class="eyebrow">Connexion sécurisée</span>
        <h1 class="mt16"><?= e(t('login_title')) ?></h1>
        <p class="muted small mt8">Accédez aux fonctionnalités selon votre rôle.</p>
      </div>
      <div class="divider"></div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= url('login') ?>" data-validate>
        <?= csrf_field() ?>
        <div class="field mb16">
          <label><?= e(t('email')) ?></label>
          <input class="input" name="email" type="email" data-rule="required email" value="<?= old('email', 'user@smartpark.tn') ?>" placeholder="user@smartpark.tn">
        </div>
        <div class="field mb24">
          <label><?= e(t('password')) ?></label>
          <input class="input" name="password" type="password" data-rule="required" placeholder="••••••••">
        </div>
        <button class="btn lg full" type="submit"><?= e(t('login_submit')) ?> →</button>
      </form>

      <div class="divider"></div>
      <p class="tiny upper muted">Comptes de démonstration — cliquez pour remplir</p>
      <ul class="demo-list mt16">
        <li><span>👤 Admin</span><code>admin123</code><button type="button" class="btn outline sm" data-fill="admin@smartpark.tn" data-pass="admin123">Utiliser</button></li>
        <li><span>🛠️ Agent</span><code>agent123</code><button type="button" class="btn outline sm" data-fill="agent@smartpark.tn" data-pass="agent123">Utiliser</button></li>
        <li><span>🚗 Conducteur</span><code>user123</code><button type="button" class="btn outline sm" data-fill="user@smartpark.tn" data-pass="user123">Utiliser</button></li>
      </ul>
      <div class="divider"></div>
      <div class="login-foot">
        <a href="<?= url('admin/login') ?>">Connexion administrateur dédiée</a>
        <a href="<?= url('forgot-password') ?>">Mot de passe oublié</a>
        <a href="<?= url('register') ?>">Créer un compte</a>
        <span class="tiny muted">bcrypt · session PHP · jeton CSRF</span>
      </div>
    </div>
  </main>
</div>
