<div class="login-shell">
  <div class="login-aside">
    <div class="login-aside-inner">
      <span class="logo-mark lg-mark">P</span>
      <h2>SmartPark<br><span class="grad">Nouveau compte</span></h2>
      <p class="muted">Inscription publique : le rôle « Conducteur » est attribué automatiquement. Aucun outil d’administration n’est accessible.</p>
      <div class="login-points">
        <span><i>✓</i> Espace personnel immédiat</span>
        <span><i>✓</i> Fiches famille & QR code</span>
        <span><i>✓</i> Mot de passe haché (bcrypt)</span>
      </div>
    </div>
  </div>

  <main class="login-panel">
    <div class="login-card">
      <div class="text-center">
        <span class="eyebrow">Inscription</span>
        <h1 class="mt16">Créer un compte</h1>
        <p class="muted small mt8">Quelques champs, validés côté client et côté serveur.</p>
      </div>
      <div class="divider"></div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= url('register') ?>" data-validate>
        <?= csrf_field() ?>
        <div class="field mb16">
          <label>Nom complet</label>
          <input class="input" name="name" type="text" data-rule="required name" value="<?= old('name') ?>" placeholder="Prénom Nom">
        </div>
        <div class="field mb16">
          <label>E-mail</label>
          <input class="input" name="email" type="email" data-rule="required email" value="<?= old('email') ?>" placeholder="vous@exemple.tn">
        </div>
        <div class="field mb16">
          <label>Mot de passe</label>
          <input class="input" name="password" type="password" data-rule="required password" placeholder="6 caractères minimum">
        </div>
        <div class="field mb24">
          <label>Confirmer le mot de passe</label>
          <input class="input" name="confirm" type="password" data-rule="required password" placeholder="••••••••">
        </div>
        <button class="btn lg full" type="submit">Créer mon compte →</button>
      </form>

      <div class="divider"></div>
      <div class="login-foot">
        <a href="<?= url('login') ?>">Déjà inscrit ? Se connecter</a>
        <span class="tiny muted">Rôle attribué : Conducteur</span>
      </div>
    </div>
  </main>
</div>
