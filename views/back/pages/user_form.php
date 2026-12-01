<?php $editing = $user !== null; ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Utilisateurs</div>
    <h1><?= $editing ? 'Modifier l’utilisateur' : 'Nouvel utilisateur' ?></h1>
    <p class="muted small">Les champs marqués d’une règle sont validés côté client et côté serveur.</p>
  </div>
  <a class="btn outline" href="<?= url('admin/users') ?>">← Retour à la liste</a>
</div>

<div class="card" style="max-width:760px">
  <?php if (!empty($error)): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="<?= url('admin/users/save') ?>" data-validate>
    <?= csrf_field() ?>
    <?php if ($editing): ?><input type="hidden" name="id" value="<?= e($user['id']) ?>"><?php endif; ?>
    <div class="grid g2">
      <div class="field mb16">
        <label>Nom complet</label>
        <input class="input" name="name" data-rule="required name" value="<?= $editing ? e($user['name']) : old('name') ?>">
      </div>
      <div class="field mb16">
        <label>Adresse e-mail</label>
        <input class="input" name="email" type="email" data-rule="required email" value="<?= $editing ? e($user['email']) : old('email') ?>">
      </div>
    </div>
    <div class="grid g2">
      <div class="field mb16">
        <label>Rôle</label>
        <select class="input" name="role">
          <?php foreach (array('Conducteur', 'Agent', 'Admin') as $r): ?>
            <option value="<?= e($r) ?>" <?= ($editing && $user['role'] === $r) || (!$editing && $r === 'Conducteur') ? 'selected' : '' ?>><?= e($r) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field mb16">
        <label>Statut</label>
        <select class="input" name="status">
          <option value="Active" <?= (!$editing || $user['status'] === 'Active') ? 'selected' : '' ?>>Active</option>
          <option value="Inactive" <?= ($editing && $user['status'] === 'Inactive') ? 'selected' : '' ?>>Inactive</option>
        </select>
      </div>
    </div>
    <div class="field mb24">
      <label><?= $editing ? 'Nouveau mot de passe (laisser vide pour garder l’actuel)' : 'Mot de passe' ?></label>
      <input class="input" name="password" type="password" data-rule="<?= $editing ? '' : 'required ' ?>password" placeholder="6 caractères minimum">
    </div>
    <div class="flex gap12 wrap">
      <button class="btn" type="submit">Enregistrer</button>
      <a class="btn outline" href="<?= url('admin/users') ?>">Annuler</a>
    </div>
  </form>
</div>
