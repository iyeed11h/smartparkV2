<?php
/**
 * Vue back office dédiée au formulaire utilisateur (MVC).
 * Modèle : models/UserModel.php — Contrôleur : controllers/UserController.php.
 * Variables : $user (null en création), $values, $errors.
 */
$editing = $user !== null;
$me = current_user();
$isSelf = $editing && (string) $user['id'] === (string) $me['id'];
$errors = isset($errors) ? $errors : array();
$values = isset($values) ? $values : array();

$value = function ($key, $default = '') use ($values, $editing, $user) {
    if (isset($values[$key])) {
        return (string) $values[$key];
    }
    if ($editing && isset($user[$key])) {
        return (string) $user[$key];
    }
    return (string) $default;
};
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Module Utilisateurs</div>
    <h1><?= $editing ? 'Modifier l’utilisateur' : 'Nouvel utilisateur' ?></h1>
    <p class="muted small">Validation identique côté client (JavaScript) et côté serveur (PHP).</p>
  </div>
  <a class="btn outline" href="<?= url('admin/users') ?>">← Retour à la liste</a>
</div>

<div class="card" style="max-width:760px">
  <?php if (!empty($errors)): ?>
    <div class="alert alert-error" role="alert">
      <strong>Veuillez corriger :</strong>
      <ul class="mt8" style="padding-left:20px">
        <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="<?= url('admin/users/save') ?>" data-validate>
    <?= csrf_field() ?>
    <?php if ($editing): ?><input type="hidden" name="id" value="<?= e($user['id']) ?>"><?php endif; ?>

    <div class="grid g2">
      <div class="field mb16">
        <label>Nom complet *</label>
        <input class="input" name="name" value="<?= e($value('name')) ?>" required minlength="3" maxlength="80"
               data-rule="required name" placeholder="3 caractères minimum">
      </div>
      <div class="field mb16">
        <label>Adresse e-mail *</label>
        <input class="input" name="email" type="email" value="<?= e($value('email')) ?>" required
               data-rule="required email" placeholder="nom@exemple.tn">
      </div>
    </div>

    <div class="grid g2">
      <div class="field mb16">
        <label>Rôle *</label>
        <?php if ($isSelf): ?>
          <input type="hidden" name="role" value="Admin">
          <p><span class="badge violet">Admin</span></p>
          <p class="tiny muted">Vous ne pouvez pas retirer votre propre rôle Admin.</p>
        <?php else: ?>
          <select class="input" name="role" required data-rule="required role">
            <?php foreach (array('Conducteur', 'Agent', 'Admin') as $r): ?>
              <option value="<?= e($r) ?>" <?= $value('role', 'Conducteur') === $r ? 'selected' : '' ?>><?= e($r) ?></option>
            <?php endforeach; ?>
          </select>
        <?php endif; ?>
      </div>
      <div class="field mb16">
        <label>Statut *</label>
        <?php if ($isSelf): ?>
          <input type="hidden" name="status" value="Active">
          <p><span class="badge mint">Active</span></p>
          <p class="tiny muted">Vous ne pouvez pas désactiver votre propre compte.</p>
        <?php else: ?>
          <select class="input" name="status" required data-rule="required status">
            <?php foreach (array('Active', 'Inactive') as $s): ?>
              <option value="<?= e($s) ?>" <?= $value('status', 'Active') === $s ? 'selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
          </select>
        <?php endif; ?>
      </div>
    </div>

    <div class="grid g2">
      <div class="field mb16">
        <label><?= $editing ? 'Nouveau mot de passe (laisser vide pour garder l’actuel)' : 'Mot de passe *' ?></label>
        <input class="input" name="password" type="password" autocomplete="new-password"
               <?= $editing ? '' : 'required' ?> minlength="6"
               data-rule="<?= $editing ? '' : 'required ' ?>password" placeholder="6 caractères minimum">
      </div>
      <div class="field mb16">
        <label>Confirmation du mot de passe<?= $editing ? '' : ' *' ?></label>
        <input class="input" name="password_confirm" type="password" autocomplete="new-password"
               <?= $editing ? '' : 'required' ?> minlength="6"
               data-rule="<?= $editing ? '' : 'required ' ?>confirm" placeholder="Répéter le mot de passe">
      </div>
    </div>

    <div class="flex gap12 wrap">
      <button class="btn" type="submit">Enregistrer</button>
      <a class="btn outline" href="<?= url('admin/users') ?>">Annuler</a>
    </div>
  </form>
</div>
