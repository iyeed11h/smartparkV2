<?php
/**
 * Vue back office — demandes de réinitialisation de mot de passe.
 * Contrôleur : mvc/controllers/PasswordResetController.php.
 * Variables : $requests (toutes), $pending (en attente), $counts.
 */
$requests = isset($requests) ? $requests : array();
$pending  = isset($pending) ? $pending : array();
$counts   = isset($counts) ? $counts : array('pending' => 0, 'treated' => 0, 'refused' => 0, 'total' => 0);

function pr_badge($status)
{
    if ($status === 'Traitée') {
        return 'mint';
    }
    if ($status === 'Refusée') {
        return 'red';
    }
    return 'orange';
}
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Sécurité des comptes</div>
    <h1>Demandes de mot de passe</h1>
    <p class="muted small">Les conducteurs qui ont oublié leur mot de passe apparaissent ici. Définissez un nouveau mot de passe puis communiquez-le leur.</p>
  </div>
  <a class="btn ghost" href="<?= url('admin/users') ?>">♙ Gérer les utilisateurs</a>
</div>

<div class="flex gap8 wrap mb24">
  <span class="badge orange"><?= (int) $counts['pending'] ?> en attente</span>
  <span class="badge mint"><?= (int) $counts['treated'] ?> traitée(s)</span>
  <span class="badge red"><?= (int) $counts['refused'] ?> refusée(s)</span>
  <span class="badge"><?= (int) $counts['total'] ?> au total</span>
</div>

<section class="panel mb24" id="password-requests">
  <div class="flex between center wrap gap16 mb16">
    <h2 style="margin:0">Demandes en attente</h2>
    <span class="badge orange"><?= count($pending) ?></span>
  </div>

  <?php if (!$pending): ?>
    <div class="table-empty">
      <strong>Aucune demande en attente.</strong>
      <p class="muted small mt8">Les nouvelles demandes envoyées depuis la page « Mot de passe oublié » s’afficheront ici automatiquement.</p>
    </div>
  <?php else: ?>
    <div class="pr-list">
      <?php foreach ($pending as $row): ?>
        <article class="pr-card" data-pr-card>
          <header class="pr-card-head">
            <div>
              <strong><?= e($row['name'] !== '' ? $row['name'] : 'Compte #' . $row['user_id']) ?></strong>
              <span class="muted small"><?= e($row['email']) ?></span>
            </div>
            <div class="flex gap8 wrap center">
              <span class="badge orange">En attente</span>
              <span class="muted tiny">Demandé le <?= e($row['requested_at']) ?></span>
            </div>
          </header>

          <?php if ($row['note'] !== ''): ?>
            <p class="muted small pr-note">Message : <?= e($row['note']) ?></p>
          <?php endif; ?>

          <form method="post" action="<?= url('admin/password-requests/approve') ?>" class="pr-form" data-pr-form>
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= e($row['id']) ?>">

            <div class="pr-fields">
              <div class="field">
                <label>Nouveau mot de passe</label>
                <div class="pr-input-row">
                  <input class="input" type="password" name="password" minlength="6" required
                         data-rule="required password" autocomplete="new-password" placeholder="6 caractères minimum">
                  <button class="btn ghost sm pr-reveal" type="button" data-toggle-password>Voir</button>
                </div>
              </div>
              <div class="field">
                <label>Confirmer</label>
                <input class="input" type="password" name="password_confirm" minlength="6" required
                       data-rule="required password" autocomplete="new-password" placeholder="Répéter le mot de passe">
              </div>
              <div class="field">
                <label>Note (optionnel)</label>
                <input class="input" type="text" name="note" maxlength="160" placeholder="Ex. communiqué par téléphone">
              </div>
            </div>

            <div class="flex gap8 wrap center pr-actions">
              <button class="btn sm" type="button" data-pr-generate>🎲 Générer un mot de passe</button>
              <button class="btn sm mint" type="submit">✓ Réinitialiser</button>
              <button class="btn ghost sm danger" type="submit" formnovalidate
                      formaction="<?= url('admin/password-requests/reject') ?>"
                      data-confirm="Refuser cette demande de réinitialisation ?">✕ Refuser</button>
            </div>
          </form>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<section class="panel">
  <div class="flex between center wrap gap16 mb16">
    <h2 style="margin:0">Historique</h2>
    <span class="muted small">Toutes les demandes, les plus récentes d’abord.</span>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Utilisateur</th><th>E-mail</th><th>Demandé le</th><th>Statut</th><th>Traité le</th><th>Note</th></tr>
      </thead>
      <tbody>
        <?php if (!$requests): ?>
          <tr><td colspan="6" class="table-empty">Aucune demande pour le moment.</td></tr>
        <?php endif; ?>
        <?php foreach ($requests as $row): ?>
          <tr>
            <td><strong><?= e($row['name'] !== '' ? $row['name'] : 'Compte #' . $row['user_id']) ?></strong></td>
            <td class="muted"><?= e($row['email']) ?></td>
            <td class="muted small"><?= e($row['requested_at']) ?></td>
            <td><span class="badge <?= pr_badge($row['status']) ?>"><?= e($row['status']) ?></span></td>
            <td class="muted small"><?= e($row['handled_at'] !== '' ? $row['handled_at'] : '—') ?></td>
            <td class="muted small"><?= e($row['note'] !== '' ? $row['note'] : '—') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<p class="tiny muted mt24">Le nouveau mot de passe est haché en base (bcrypt) et n’est jamais renvoyé vers le front.
Communiquez-le au conducteur par un canal de confiance, puis invitez-le à le changer depuis son profil.</p>
