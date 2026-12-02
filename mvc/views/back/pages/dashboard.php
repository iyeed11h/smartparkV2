<?php
$stats = isset($stats) && is_array($stats) ? $stats : array();
$users = isset($users) && is_array($users) ? $users : array();
$modules = isset($modules) && is_array($modules) ? $modules : array();
$recordsTotal = isset($recordsTotal) ? (int) $recordsTotal : 0;
$pendingPassword = isset($pendingPassword) && is_array($pendingPassword) ? $pendingPassword : array();
$pendingPasswordCount = isset($pendingPasswordCount) ? (int) $pendingPasswordCount : count($pendingPassword);
$system = isset($system) && is_array($system) ? $system : array();

$statsTotal = isset($stats['total']) ? (int) $stats['total'] : 0;
$statsActive = isset($stats['active']) ? (int) $stats['active'] : 0;
$statsInactive = isset($stats['inactive']) ? (int) $stats['inactive'] : 0;
$statsAdmins = isset($stats['admins']) ? (int) $stats['admins'] : 0;

$moduleMax = 0;
foreach ($modules as $m) {
    $c = isset($m['count']) ? (int) $m['count'] : 0;
    if ($c > $moduleMax) $moduleMax = $c;
}
if ($moduleMax < 1) $moduleMax = 1;

$systemDb = isset($system['database']) ? (string) $system['database'] : 'Non disponible';
$systemAi = isset($system['assistant']) ? (string) $system['assistant'] : 'Non disponible';
$systemMail = isset($system['mail']) ? (string) $system['mail'] : 'Non disponible';

$recentUsers = array_slice($users, 0, 5);
$pendingPreview = array_slice($pendingPassword, 0, 5);
?>
<div id="dash-root" class="dash-root">
  <section class="dash-hero dash-reveal">
    <div class="dash-hero-bg" aria-hidden="true">
      <span class="dash-orb dash-orb-a"></span>
      <span class="dash-orb dash-orb-b"></span>
      <span class="dash-grid-wave"></span>
    </div>
    <div class="dash-hero-content page-head mb0">
      <div>
        <div class="eyebrow">Back office · Pilotage</div>
        <h1>Vue d’ensemble</h1>
        <p class="muted small">Supervisez les utilisateurs, les modules et l’activité du système en temps réel.</p>
        <div class="dash-live-meta">
          <span class="dash-clock-wrap">
            <span class="dash-live-dot" aria-hidden="true"></span>
            <span id="dash-clock" class="dash-clock">--:--:--</span>
          </span>
          <span class="muted small">Heure locale</span>
        </div>
      </div>
      <div class="dash-hero-side">
        <span class="status-pill">Session admin active</span>
      </div>
    </div>
  </section>

  <section class="dash-kpis dash-reveal" aria-label="Indicateurs clés">
    <article class="card kpi-card dash-kpi" style="--kpi-color: var(--lab-accent)">
      <div class="kpi-top">
        <span class="kpi-ico" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </span>
        <span class="kpi-trend">Total</span>
      </div>
      <div class="kpi-value" data-count="<?= $statsTotal ?>"><?= $statsTotal ?></div>
      <div class="kpi-label">Utilisateurs</div>
      <div class="dash-kpi-track" aria-hidden="true"><span style="--tw:100%"></span></div>
    </article>

    <article class="card kpi-card dash-kpi" style="--kpi-color: #4ade80">
      <div class="kpi-top">
        <span class="kpi-ico" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
        </span>
        <span class="kpi-trend">Actifs</span>
      </div>
      <div class="kpi-value" data-count="<?= $statsActive ?>"><?= $statsActive ?></div>
      <div class="kpi-label">Comptes actifs</div>
      <div class="dash-kpi-track" aria-hidden="true"><span style="--tw:<?= $statsTotal > 0 ? (int) round(($statsActive / max($statsTotal, 1)) * 100) : 0 ?>%"></span></div>
    </article>

    <article class="card kpi-card dash-kpi" style="--kpi-color: #60a5fa">
      <div class="kpi-top">
        <span class="kpi-ico" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
        </span>
        <span class="kpi-trend">Modules</span>
      </div>
      <div class="kpi-value" data-count="<?= $recordsTotal ?>"><?= $recordsTotal ?></div>
      <div class="kpi-label">Enregistrements modules</div>
      <div class="dash-kpi-track" aria-hidden="true"><span style="--tw:100%"></span></div>
    </article>

    <article class="card kpi-card dash-kpi" style="--kpi-color: <?= $pendingPasswordCount > 0 ? '#ff7a59' : '#fbbf24' ?>">
      <div class="kpi-top">
        <span class="kpi-ico" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/><circle cx="12" cy="16" r="1"/></svg>
        </span>
        <span class="kpi-trend"><?= $pendingPasswordCount > 0 ? 'À traiter' : 'Calme' ?></span>
      </div>
      <div class="kpi-value" data-count="<?= $pendingPasswordCount ?>"><?= $pendingPasswordCount ?></div>
      <div class="kpi-label">Demandes MDP en attente</div>
      <div class="dash-kpi-track" aria-hidden="true"><span style="--tw:<?= $pendingPasswordCount > 0 ? min(100, 30 + $pendingPasswordCount * 10) : 100 ?>%"></span></div>
    </article>
  </section>

  <div class="dash-main-grid">
    <section class="panel dash-panel dash-reveal">
      <div class="dash-panel-head">
        <div>
          <h3>Répartition des modules</h3>
          <p class="muted small mt8">Volume d’enregistrements par domaine fonctionnel.</p>
        </div>
        <span class="badge mint"><?= $recordsTotal ?> au total</span>
      </div>
      <div class="dash-modules">
        <?php foreach ($modules as $m): ?>
          <?php
            $mLabel = isset($m['label']) ? (string) $m['label'] : 'Module';
            $mIcon = isset($m['icon']) ? (string) $m['icon'] : '◈';
            $mCount = isset($m['count']) ? (int) $m['count'] : 0;
            $mUrl = isset($m['url']) ? (string) $m['url'] : '#';
            $mColor = isset($m['color']) ? (string) $m['color'] : 'var(--lab-accent)';
            $mPct = (int) round(($mCount / $moduleMax) * 100);
          ?>
          <a class="dash-module-row" href="<?= e($mUrl) ?>" style="--mod-color: <?= e($mColor) ?>">
            <span class="dash-module-icon" aria-hidden="true"><?= e($mIcon) ?></span>
            <span class="dash-module-body">
              <span class="dash-module-meta">
                <span class="dash-module-label"><?= e($mLabel) ?></span>
                <span class="dash-module-value"><?= $mCount ?></span>
              </span>
              <span class="dash-bar" aria-hidden="true">
                <span class="dash-bar-fill" data-width="<?= $mPct ?>" style="--w: <?= $mPct ?>%; width: 0;"></span>
              </span>
            </span>
            <span class="dash-module-arrow" aria-hidden="true">→</span>
          </a>
        <?php endforeach; ?>
        <?php if (empty($modules)): ?>
          <div class="table-empty">Aucun module configuré.</div>
        <?php endif; ?>
      </div>
    </section>

    <section class="panel dash-panel dash-reveal">
      <div class="dash-panel-head">
        <div>
          <h3>Demandes de mot de passe</h3>
          <p class="muted small mt8">Demandes de réinitialisation en attente de traitement.</p>
        </div>
        <?php if ($pendingPasswordCount > 0): ?>
          <span class="badge red dash-count-badge"><?= $pendingPasswordCount ?></span>
        <?php endif; ?>
      </div>

      <?php if ($pendingPasswordCount > 0): ?>
        <div class="dash-pending-list">
          <?php foreach ($pendingPreview as $req): ?>
            <?php
              $reqName = isset($req['name']) ? (string) $req['name'] : 'Utilisateur';
              $reqEmail = isset($req['email']) ? (string) $req['email'] : '';
              $reqDate = isset($req['requested_at']) ? (string) $req['requested_at'] : '';
            ?>
            <div class="dash-pending-item">
              <div class="dash-pending-avatar" aria-hidden="true"><?= e(strtoupper(substr($reqName, 0, 1))) ?></div>
              <div class="dash-pending-body">
                <strong><?= e($reqName) ?></strong>
                <span class="muted small"><?= e($reqEmail) ?></span>
              </div>
              <div class="dash-pending-date muted small"><?= e($reqDate) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="dash-panel-foot">
          <a class="btn sm primary" href="<?= e(url('admin/password-requests')) ?>">Traiter les demandes</a>
        </div>
      <?php else: ?>
        <div class="dash-empty">
          <div class="dash-empty-icon" aria-hidden="true">✓</div>
          <strong>Aucune demande en attente</strong>
          <p class="muted small">Toutes les demandes de réinitialisation ont été traitées.</p>
        </div>
      <?php endif; ?>
    </section>
  </div>

  <section class="panel dash-panel dash-reveal">
    <div class="dash-panel-head">
      <div>
        <h3>Actions rapides</h3>
        <p class="muted small mt8">Accès direct aux modules et à la gestion des comptes.</p>
      </div>
    </div>
    <div class="quick-grid dash-quick-grid">
      <?php foreach ($modules as $m): ?>
        <?php
          $mLabel = isset($m['label']) ? (string) $m['label'] : 'Module';
          $mIcon = isset($m['icon']) ? (string) $m['icon'] : '◈';
          $mUrl = isset($m['url']) ? (string) $m['url'] : '#';
          $mColor = isset($m['color']) ? (string) $m['color'] : 'var(--lab-accent)';
          $mCount = isset($m['count']) ? (int) $m['count'] : 0;
        ?>
        <a class="card quick-card dash-quick" href="<?= e($mUrl) ?>" style="--kpi-color: <?= e($mColor) ?>">
          <span class="kpi-ico" aria-hidden="true"><?= e($mIcon) ?></span>
          <span><b><?= e($mLabel) ?></b><small><?= $mCount ?> enregistrement<?= $mCount > 1 ? 's' : '' ?></small></span>
        </a>
      <?php endforeach; ?>
      <a class="card quick-card dash-quick" href="<?= e(url('admin/users')) ?>" style="--kpi-color: #4ade80">
        <span class="kpi-ico" aria-hidden="true">♙</span>
        <span><b>Utilisateurs</b><small>Gérer les comptes et rôles</small></span>
      </a>
      <a class="card quick-card dash-quick" href="<?= e(url('admin/users/create')) ?>" style="--kpi-color: var(--lab-accent)">
        <span class="kpi-ico" aria-hidden="true">＋</span>
        <span><b>Nouvel utilisateur</b><small>Créer un compte</small></span>
      </a>
    </div>
  </section>

  <div class="dash-bottom-grid">
    <section class="panel dash-panel dash-reveal">
      <div class="dash-panel-head">
        <div>
          <h3>Derniers utilisateurs</h3>
          <p class="muted small mt8">Les 5 comptes les plus récents.</p>
        </div>
        <a class="btn sm" href="<?= e(url('admin/users')) ?>">Tout voir →</a>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Nom</th>
              <th>E-mail</th>
              <th>Rôle</th>
              <th>Statut</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($recentUsers as $user): ?>
            <?php
              $uName = isset($user['name']) ? (string) $user['name'] : '';
              $uEmail = isset($user['email']) ? (string) $user['email'] : '';
              $uRole = isset($user['role']) ? (string) $user['role'] : '';
              $uStatus = isset($user['status']) ? (string) $user['status'] : '';
              $uCreated = isset($user['created']) ? (string) $user['created'] : '';
              $statusClass = strtolower($uStatus) === 'active' ? 'mint' : 'red';
            ?>
            <tr>
              <td><strong><?= e($uName) ?></strong></td>
              <td class="muted"><?= e($uEmail) ?></td>
              <td><span class="badge violet"><?= e($uRole) ?></span></td>
              <td><span class="badge <?= $statusClass ?>"><?= e($uStatus) ?></span></td>
              <td class="muted"><?= e($uCreated) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($recentUsers)): ?>
            <tr><td colspan="5"><div class="table-empty">Aucun utilisateur trouvé.</div></td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="panel dash-panel dash-reveal">
      <div class="dash-panel-head">
        <div>
          <h3>État du système</h3>
          <p class="muted small mt8">Services essentiels de la plateforme.</p>
        </div>
      </div>
      <div class="dash-system-list">
        <div class="dash-system-item">
          <span class="dash-system-dot" aria-hidden="true"></span>
          <div class="dash-system-body">
            <strong>Base de données</strong>
            <span class="muted small"><?= e($systemDb) ?></span>
          </div>
          <span class="badge mint">En ligne</span>
        </div>
        <div class="dash-system-item">
          <span class="dash-system-dot" aria-hidden="true"></span>
          <div class="dash-system-body">
            <strong>Assistant IA</strong>
            <span class="muted small"><?= e($systemAi) ?></span>
          </div>
          <span class="badge mint">Actif</span>
        </div>
        <div class="dash-system-item">
          <span class="dash-system-dot" aria-hidden="true"></span>
          <div class="dash-system-body">
            <strong>E-mails</strong>
            <span class="muted small"><?= e($systemMail) ?></span>
          </div>
          <span class="badge mint">Opérationnel</span>
        </div>
      </div>
      <div class="dash-system-foot muted small">
        <span class="dash-live-dot" aria-hidden="true"></span>
        Surveillance en temps réel
      </div>
    </section>
  </div>
</div>
