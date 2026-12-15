<?php
/**
 * Vue back office — journal des abonnements (2e table du module Abonnement).
 * Modele : models/SubscriptionLogRecordModel.php
 * Controleur : controllers/SubscriptionLogController.php
 */
$records   = isset($records) ? $records : array();
$stats     = isset($stats) ? $stats : array('total' => 0);
$manageUrl = isset($manageUrl) ? $manageUrl : '';
$deleteUrl = isset($deleteUrl) ? $deleteUrl : '';
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Module Abonnement</div>
    <h1>Journal des abonnements</h1>
    <p class="muted small">Deuxième table du module Abonnement : événements, dates et détails (jointure users).</p>
  </div>
  <span class="badge mint"><?= (int) $stats['total'] ?> entrée(s)</span>
</div>

<div class="mb16">
  <?= back_button('admin/abonnements', '← Gestion des abonnements') ?>
  <a class="btn outline sm" href="<?= url('admin/abonnements') ?>">Gestion des abonnements</a>
</div>

<?= flash_html() ?>

<div class="panel mb24">
  <?php include __DIR__ . '/../_form.php'; ?>
</div>

<div class="panel" style="overflow-x:auto">
  <h2 class="mb16">Tous les événements</h2>
  <?php if (!$records): ?>
    <p class="muted">Aucune entrée dans le journal.</p>
  <?php else: ?>
    <table class="table" style="width:100%">
      <thead><tr>
        <th>Abonnement</th><th>Événement</th><th>Date</th><th>Détails</th>
        <th>Propriétaire (jointure)</th><th>Actions</th>
      </tr></thead>
      <tbody>
        <?php foreach ($records as $row): ?>
          <tr>
            <td><?= e($row['subscription_label']) ?></td>
            <td><span class="badge <?= e($row['action_tone']) ?>"><?= e($row['action']) ?></span></td>
            <td><?= e($row['log_date_label']) ?></td>
            <td><?= e($row['details']) ?></td>
            <td><?= e(isset($row['owner_name']) ? $row['owner_name'] : '') ?></td>
            <td style="white-space:nowrap">
              <a class="btn outline sm" href="<?= e($manageUrl) ?>&id=<?= e($row['id']) ?>">Modifier</a>
              <form method="post" action="<?= e($deleteUrl) ?>" class="inline-form" data-confirm="Supprimer cette entrée du journal ?">
                <?= csrf_field() ?>
                <input type="hidden" name="admin_context" value="1">
                <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                <button class="btn ghost sm" type="submit">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
<script src="<?= url('assets/js/module.validation.js') ?>"></script>
