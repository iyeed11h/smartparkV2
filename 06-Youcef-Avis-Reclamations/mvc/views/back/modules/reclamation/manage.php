<?php
/**
 * Vue back office dédiée au module Reclamation (Youcef).
 * Modele : models/ComplaintRecordModel.php — Controleur : controllers/ComplaintController.php.
 * Meme entite que le front, avec la colonne Proprietaire issue de la jointure users.
 * 2e table : reclamation_messages (suivi conversationnel + notes internes).
 */
$stats = isset($stats) ? $stats : array('total' => 0);
$threads = isset($threads) ? $threads : array();
$currentUserId = isset($currentUserId) ? (string) $currentUserId : '';
$statusTones = array('À traiter' => 'orange', 'En cours' => 'blue', 'Résolu' => 'mint');
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Module Réclamation</div>
    <h1>Administrer les réclamations</h1>
    <p class="muted small">CRUD complet, validation serveur et jointure avec la table users.</p>
  </div>
  <span class="badge mint"><?= e($stats['total']) ?> enregistrement(s)</span>
</div>

<div class="mb16"><?= back_button('admin', '← Retour au tableau de bord') ?></div>

<?= flash_html() ?>

<div class="panel mb24">
  <?php include __DIR__ . '/../_form.php'; ?>
</div>

<div class="panel" style="overflow-x:auto">
  <?php include __DIR__ . '/../_table.php'; ?>
</div>

<div class="panel thread-panel" style="padding:24px;margin-top:24px">
  <div class="eyebrow">Suivi conversationnel</div>
  <h2 class="mb8">Discussions des réclamations</h2>
  <p class="muted small mb16">Répondez au conducteur ou ajoutez une note interne — les notes internes ne sont jamais visibles côté conducteur.</p>
  <?php if (!$records): ?>
    <p class="muted">Aucune réclamation à suivre.</p>
  <?php else: ?>
    <?php foreach ($records as $row):
        $msgs = isset($threads[(string) $row['id']]) ? $threads[(string) $row['id']] : array();
        $tone = isset($statusTones[$row['status']]) ? $statusTones[$row['status']] : 'blue';
    ?>
      <div class="thread-card">
        <div class="thread-head">
          <div>
            <span class="badge blue">RC-<?= e($row['id']) ?></span>
            <strong><?= e($row['subject']) ?></strong>
            <span class="tiny muted">· <?= e($row['parking']) ?> · <?= e(isset($row['owner_name']) ? $row['owner_name'] : '—') ?></span>
          </div>
          <span class="badge <?= e($tone) ?>"><?= e($row['status']) ?></span>
        </div>
        <div class="divider"></div>
        <h4 class="thread-title">Discussion <span class="badge <?= count($msgs) ? 'mint' : 'blue' ?>"><?= count($msgs) ?> message<?= count($msgs) > 1 ? 's' : '' ?></span></h4>
        <?php if (!$msgs): ?>
          <p class="tiny muted">Aucun message pour l’instant. Écrivez au conducteur ci-dessous.</p>
        <?php else: ?>
          <div class="thread-list">
            <?php foreach ($msgs as $msg):
                $mine = (string) $msg['sender_id'] === $currentUserId;
                $internal = !empty($msg['is_internal']);
            ?>
              <div class="msg<?= $mine ? ' mine' : '' ?><?= $internal ? ' internal' : '' ?>">
                <div class="msg-meta">
                  <strong><?= e($msg['sender_name']) ?></strong>
                  <span class="badge <?= $internal ? 'orange' : ($mine ? 'blue' : 'violet') ?>"><?= $internal ? 'Note interne' : e($msg['sender_role'] !== '' ? $msg['sender_role'] : 'Équipe') ?></span>
                  <span class="tiny muted"><?= e($msg['created_label']) ?></span>
                  <?php if ($mine): ?>
                    <span class="tiny <?= $msg['read_at'] !== '' ? 'msg-read' : 'msg-sent' ?>"><?= $msg['read_at'] !== '' ? '✓ Lu' : 'Envoyé' ?></span>
                  <?php endif; ?>
                </div>
                <div class="msg-body"><?= nl2br(e($msg['message'])) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <form method="post" action="<?= e(url('reclamations/message')) ?>" class="thread-form">
          <?= csrf_field() ?>
          <input type="hidden" name="complaint_id" value="<?= e($row['id']) ?>">
          <input type="hidden" name="back" value="admin">
          <textarea class="input" name="message" rows="2" minlength="2" maxlength="500" required placeholder="Répondre au conducteur…"></textarea>
          <button class="btn thin" type="submit">Répondre</button>
          <label class="thread-internal">
            <input type="checkbox" name="is_internal" value="1"> Note interne (admin uniquement)
          </label>
        </form>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
<script src="<?= url('assets/js/module.validation.js') ?>"></script>
