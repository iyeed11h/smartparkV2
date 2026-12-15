<?php
/**
 * Vue front — journal des abonnements (2e table du module Abonnement).
 * Modele : models/SubscriptionLogRecordModel.php
 * Controleur : controllers/SubscriptionLogController.php
 */
$records   = isset($records) ? $records : array();
$manageUrl = isset($manageUrl) ? $manageUrl : '';
$deleteUrl = isset($deleteUrl) ? $deleteUrl : '';
?>
<section class="container" style="padding-top:44px;padding-bottom:60px">
  <?= flash_html() ?>
  <div class="mb16">
    <?= back_button('user-space') ?>
    <a class="btn outline sm" href="<?= url('abonnements/manage') ?>">Mes abonnements</a>
  </div>

  <div class="section-head">
    <div class="eyebrow">Espace conducteur · Module Abonnement</div>
    <h1>Journal de mes abonnements</h1>
    <p class="muted">Historique des créations, renouvellements, suspensions et résiliations.</p>
  </div>

  <div class="bento mt32" style="grid-template-columns:minmax(0,1fr) minmax(0,1.35fr)">
    <div class="card" style="padding:24px">
      <?php include __DIR__ . '/../_form.php'; ?>
    </div>

    <div class="card" style="padding:24px">
      <h2 class="mb16">Historique</h2>
      <?php if (!$records): ?>
        <p class="muted">Aucun événement enregistré pour le moment.</p>
      <?php else: ?>
        <div style="overflow-x:auto">
          <table class="table" style="width:100%">
            <thead><tr>
              <th>Abonnement</th><th>Événement</th><th>Date</th><th>Détails</th><th>Actions</th>
            </tr></thead>
            <tbody>
              <?php foreach ($records as $row): ?>
                <tr>
                  <td><?= e($row['subscription_label']) ?></td>
                  <td><span class="badge <?= e($row['action_tone']) ?>"><?= e($row['action']) ?></span></td>
                  <td><?= e($row['log_date_label']) ?></td>
                  <td><?= e($row['details']) ?></td>
                  <td style="white-space:nowrap">
                    <a class="btn outline sm" href="<?= e($manageUrl) ?>&id=<?= e($row['id']) ?>">Modifier</a>
                    <form method="post" action="<?= e($deleteUrl) ?>" class="inline-form" data-confirm="Supprimer cette entrée du journal ?">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                      <button class="btn ghost sm" type="submit">Supprimer</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<script src="<?= url('assets/js/module.validation.js') ?>"></script>
