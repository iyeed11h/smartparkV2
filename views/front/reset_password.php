<div class="login-shell">
  <div class="login-aside">
    <div class="login-aside-inner">
      <span class="logo-mark lg-mark">P</span>
      <h2>SmartPark<br><span class="grad">Réinitialisation</span></h2>
      <p class="muted">Simulation pédagogique : le lien est généré et consigné localement. Aucun mot de passe n’est modifié.</p>
      <div class="login-points">
        <span><i>✓</i> E-mail enregistré</span>
        <span><i>✓</i> Jeton CSRF</span>
        <span><i>✓</i> Aucun envoi réel</span>
      </div>
    </div>
  </div>

  <main class="login-panel">
    <div class="login-card">
      <div class="text-center">
        <span class="eyebrow">Réinitialisation</span>
        <h1 class="mt16">Nouveau lien</h1>
        <p class="muted small mt8">Un lien de réinitialisation sera envoyé (simulation).</p>
      </div>
      <div class="divider"></div>

      <?php if ($sent): ?>
        <div class="alert alert-success mb16">Demande enregistrée pour <?= e($email) ?>. Consultez storage/mail.log.</div>
      <?php endif; ?>

      <form method="post" action="<?= url('reset-password') ?>" data-validate>
        <?= csrf_field() ?>
        <div class="field mb24">
          <label>Adresse e-mail</label>
          <input class="input" type="email" name="email" data-rule="required email" value="<?= e($email) ?>">
        </div>
        <button class="btn lg full" type="submit">Envoyer le lien →</button>
      </form>

      <div class="divider"></div>
      <div class="login-foot">
        <a href="<?= url('login') ?>">← Retour à la connexion</a>
        <a href="<?= url('forgot-password') ?>">Demande oubliée ?</a>
      </div>
    </div>
  </main>
</div>
