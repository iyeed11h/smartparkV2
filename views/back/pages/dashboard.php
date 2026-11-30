<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Pilotage</div>
    <h1>Vue d’ensemble</h1>
    <p class="muted small">Gestion des utilisateurs et contrôle d’accès.</p>
  </div>
  <span class="status-pill">Session admin active</span>
</div>

<div class="grid g4 mb24">
  <div class="card kpi-card" style="--kpi-color: var(--lab-accent)">
    <div class="kpi-top"><span class="kpi-ico">♙</span><span class="kpi-trend">Total</span></div>
    <div class="kpi-value"><?= (int) $stats['total'] ?></div>
    <div class="kpi-label">Utilisateurs enregistrés</div>
  </div>
  <div class="card kpi-card" style="--kpi-color: #c6f24e">
    <div class="kpi-top"><span class="kpi-ico">✓</span><span class="kpi-trend">Actifs</span></div>
    <div class="kpi-value"><?= (int) $stats['active'] ?></div>
    <div class="kpi-label">Comptes autorisés</div>
  </div>
  <div class="card kpi-card" style="--kpi-color: #ffb84d">
    <div class="kpi-top"><span class="kpi-ico">!</span><span class="kpi-trend">Inactifs</span></div>
    <div class="kpi-value"><?= (int) $stats['inactive'] ?></div>
    <div class="kpi-label">Accès suspendus</div>
  </div>
  <div class="card kpi-card" style="--kpi-color: var(--lab-accent-2)">
    <div class="kpi-top"><span class="kpi-ico">★</span><span class="kpi-trend">Rôles</span></div>
    <div class="kpi-value"><?= (int) $stats['admins'] ?></div>
    <div class="kpi-label">Administrateurs</div>
  </div>
</div>

<div class="quick-grid mb24">
  <a class="card quick-card" href="<?= url('admin/users/create') ?>" style="--kpi-color: var(--lab-accent)">
    <span class="kpi-ico">＋</span><span><b>Nouvel utilisateur</b><small>Créer un compte et choisir le rôle</small></span>
  </a>
  <a class="card quick-card" href="<?= url('admin/users') ?>" style="--kpi-color: #c6f24e">
    <span class="kpi-ico">☰</span><span><b>Gérer les comptes</b><small>Modifier, activer, supprimer</small></span>
  </a>
  <a class="card quick-card" href="<?= url('legacy/admin') ?>" style="--kpi-color: var(--lab-accent-2)">
    <span class="kpi-ico">▦</span><span><b>Ancienne démo</b><small>Tableau de bord statique</small></span>
  </a>
</div>

<div class="panel">
  <div class="flex between center wrap gap16 mb16">
    <div><h3>Derniers utilisateurs</h3><p class="muted small mt8">Les 5 comptes les plus récents.</p></div>
    <a class="btn sm" href="<?= url('admin/users') ?>">Tout voir →</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>Statut</th></tr></thead>
      <tbody>
      <?php foreach (array_slice($users, 0, 5) as $user): ?>
        <tr>
          <td><strong><?= e($user['name']) ?></strong></td>
          <td class="muted"><?= e($user['email']) ?></td>
          <td><span class="badge violet"><?= e($user['role']) ?></span></td>
          <td><span class="badge <?= $user['status'] === 'Active' ? 'mint' : 'red' ?>"><?= e($user['status']) ?></span></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
