<?php
/**
 * Vue back office dédiée à la gestion des utilisateurs (MVC).
 * Modèle : models/UserModel.php — Contrôleur : controllers/UserController.php.
 * Variables : $users, $q, $role, $stats.
 */
$filtered = array_filter($users, function ($user) use ($q, $role) {
    $matchQ = $q === '' || stripos($user['name'] . ' ' . $user['email'], $q) !== false;
    $matchRole = $role === '' || $user['role'] === $role;
    return $matchQ && $matchRole;
});
$me = current_user();
$stats = isset($stats) ? $stats : array('total' => 0, 'active' => 0, 'inactive' => 0, 'admins' => 0);
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Module Utilisateurs</div>
    <h1><?= e(t('users_title')) ?></h1>
    <p class="muted small">CRUD complet, rôles, statuts et réinitialisation de mot de passe.</p>
  </div>
  <a class="btn" href="<?= url('admin/users/create') ?>">＋ Nouvel utilisateur</a>
</div>

<div class="flex gap8 wrap mb16">
  <span class="badge"><?= e($stats['total']) ?> compte(s)</span>
  <span class="badge mint"><?= e($stats['active']) ?> actif(s)</span>
  <span class="badge red"><?= e($stats['inactive']) ?> inactif(s)</span>
  <span class="badge violet"><?= e($stats['admins']) ?> admin(s)</span>
</div>

<div class="panel mb24">
  <form class="toolbar" method="get" action="<?= url('admin/users') ?>">
    <div class="flex center gap8 wrap">
      <input class="input" name="q" value="<?= e($q) ?>" placeholder="Rechercher un utilisateur…" style="min-width:240px">
      <select class="input" name="role" style="min-width:170px">
        <option value="">Tous les rôles</option>
        <?php foreach (array('Admin', 'Agent', 'Conducteur') as $r): ?>
          <option value="<?= e($r) ?>" <?= $role === $r ? 'selected' : '' ?>><?= e($r) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn sm" type="submit">Filtrer</button>
      <?php if ($q !== '' || $role !== ''): ?>
        <a class="btn ghost sm" href="<?= url('admin/users') ?>">Réinitialiser</a>
      <?php endif; ?>
    </div>
    <span class="badge mint"><?= count($filtered) ?> resultat(s)</span>
  </form>
  <div class="divider"></div>
  <div class="table-wrap">
    <table id="users-table">
      <thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>Statut</th><th>Créé le</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (empty($filtered)): ?>
        <tr><td colspan="6" class="table-empty">Aucun utilisateur ne correspond à ce filtre.</td></tr>
      <?php endif; ?>
      <?php foreach ($filtered as $user): ?>
        <tr>
          <td data-col="name"><strong><?= e($user['name']) ?></strong><?= (string) $user['id'] === (string) $me['id'] ? ' <span class="badge">vous</span>' : '' ?></td>
          <td data-col="email" class="muted"><?= e($user['email']) ?></td>
          <td data-col="role"><span class="badge <?= $user['role'] === 'Admin' ? 'violet' : '' ?>"><?= e($user['role']) ?></span></td>
          <td data-col="status"><span class="badge <?= $user['status'] === 'Active' ? 'mint' : 'red' ?>"><?= e($user['status']) ?></span></td>
          <td class="muted small"><?= e($user['created']) ?></td>
          <td>
            <div class="flex gap8 wrap">
              <a class="btn outline sm" href="<?= url('admin/users/edit&id=' . urlencode($user['id'])) ?>">Modifier</a>
              <?php if ((string) $user['id'] !== (string) $me['id']): ?>
                <form method="post" action="<?= url('admin/users/toggle') ?>" class="inline-form">
                  <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($user['id']) ?>">
                  <button class="btn ghost sm" type="submit"><?= $user['status'] === 'Active' ? 'Désactiver' : 'Activer' ?></button>
                </form>
                <form method="post" action="<?= url('admin/users/delete') ?>" class="inline-form" data-confirm="Supprimer définitivement cet utilisateur ?">
                  <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($user['id']) ?>">
                  <button class="btn ghost sm danger" type="submit">Supprimer</button>
                </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<p class="tiny muted">Règles métier : l’inscription publique crée toujours un <b>Conducteur</b>.
Seul le back office peut changer un rôle. Le dernier administrateur actif et votre propre compte
ne peuvent pas être supprimés.</p>
