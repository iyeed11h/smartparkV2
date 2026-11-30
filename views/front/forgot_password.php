<div class="login-shell">
  <div class="login-aside">
    <div class="login-aside-inner">
      <span class="logo-mark lg-mark">P</span>
      <h2>SmartPark<br><span class="grad">Récupération</span></h2>
      <p class="muted">Demande simulée pour la démonstration : le message est enregistré dans <code>storage/mail.log</code>, aucun e-mail n’est envoyé.</p>
      <div class="login-points">
        <span><i>✓</i> Validation de l’e-mail</span>
        <span><i>✓</i> Jeton CSRF</span>
        <span><i>✓</i> Trace locale de la demande</span>
      </div>
    </div>
  </div>

  <main class="login-panel">
    <div class="login-card">
      <div class="text-center">
        <span class="eyebrow">Mot de passe oublié</span>
        <h1 class="mt16">Récupérer l’accès</h1>
        <p class="muted small mt8">Saisissez votre e-mail pour enregistrer la demande.</p>
      </div>
      <div class="divider"></div>

      <?php if (!empty($sent)): ?>
        <div class="alert alert-success mb16">Demande enregistrée. Consultez <code>storage/mail.log</code> en démonstration.</div>
      <?php endif; ?>

      <form method="post" action="<?= url('forgot-password') ?>" data-validate>
        <?= csrf_field() ?>
        <div class="field mb24">
          <label>E-mail</label>
          <input class="input" name="email" type="email" data-rule="required email" value="<?= e($email) ?>" placeholder="user@smartpark.tn">
        </div>
        <button class="btn lg full" type="submit">Envoyer la demande →</button>
      </form>

      <div class="divider"></div>
      <div class="login-foot">
        <a href="<?= url('reset-password') ?>">Réinitialiser avec un e-mail</a>
        <a href="<?= url('login') ?>">← Retour à la connexion</a>
      </div>
    </div>
  </main>
</div>
