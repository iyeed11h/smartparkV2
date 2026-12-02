<div class="login-shell">
  <div class="login-aside">
    <div class="login-aside-inner">
      <span class="logo-mark lg-mark">P</span>
      <h2>SmartPark<br><span class="grad">Récupération</span></h2>
      <p class="muted">Votre demande est transmise à un administrateur. Dès qu’il l’a validée, il vous communique un nouveau mot de passe.</p>
      <div class="login-points">
        <span><i>✓</i> Validation de l’e-mail</span>
        <span><i>✓</i> Jeton CSRF</span>
        <span><i>✓</i> Traitement par l’administrateur</span>
      </div>
    </div>
  </div>

  <main class="login-panel">
    <div class="login-card">
      <a class="login-home" href="<?= url('') ?>"><span class="arrow" aria-hidden="true">←</span> Retour à l'accueil</a>
      <div class="text-center">
        <span class="eyebrow">Mot de passe oublié</span>
        <h1 class="mt16">Récupérer l’accès</h1>
        <p class="muted small mt8">Saisissez l’e-mail de votre compte SmartPark.</p>
      </div>
      <div class="divider"></div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error mb16"><?= e($error) ?></div>
      <?php endif; ?>

      <?php if (!empty($sent)): ?>
        <div class="alert alert-success mb16">
          <strong>Demande transmise à l’administrateur.</strong><br>
          Si un compte correspond à <b><?= e($email) ?></b>, il apparaît maintenant dans le back office.
          Un administrateur réinitialisera votre mot de passe et vous le communiquera.
        </div>
      <?php endif; ?>

      <form method="post" action="<?= url('forgot-password') ?>" data-validate>
        <?= csrf_field() ?>
        <div class="field mb24">
          <label>E-mail</label>
          <input class="input" name="email" type="email" data-rule="required email" value="<?= e($email) ?>" placeholder="user@smartpark.tn" autocomplete="email" required>
        </div>
        <button class="btn lg full" type="submit">Envoyer la demande →</button>
      </form>

      <div class="divider"></div>
      <div class="login-foot">
        <a href="<?= url('login') ?>">← Retour à la connexion</a>
      </div>
    </div>
  </main>
</div>
