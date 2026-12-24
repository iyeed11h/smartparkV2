<?php
/**
 * Vue back office — tableau du module Véhicule (Amen Jebri).
 * Même entité que le front, avec le propriétaire issu de la jointure users
 * et le nombre de documents liés.
 */
$records   = isset($records) ? $records : array();
$adminUrl  = isset($adminUrl) ? $adminUrl : '';
$deleteUrl = isset($deleteUrl) ? $deleteUrl : '';
?>
<h2 class="mb16">Tous les véhicules</h2>
<?php if (!$records): ?>
  <p class="muted">Aucune donnée.</p>
<?php else: ?>
  <div style="overflow-x:auto">
    <table class="table" style="width:100%">
      <thead><tr>
        <th>Immatriculation</th><th>Marque</th><th>Type</th><th>Rôle</th><th>Documents</th>
        <th>Propriétaire (jointure)</th><th>Actions</th>
      </tr></thead>
      <tbody>
        <?php foreach ($records as $row): ?>
          <tr>
            <td><?= e($row['plate']) ?></td>
            <td><?= e($row['brand']) ?></td>
            <td><?= e($row['type']) ?></td>
            <td><?= e($row['role']) ?></td>
            <td style="white-space:nowrap">
              <?php if ((int) $row['doc_expired'] > 0): ?>
                <span class="badge red">⚠ <?= (int) $row['doc_expired'] ?></span>
              <?php elseif ((int) $row['doc_soon'] > 0): ?>
                <span class="badge orange">⏳ <?= (int) $row['doc_soon'] ?></span>
              <?php elseif ((int) $row['doc_total'] > 0): ?>
                <span class="badge mint">✓ <?= (int) $row['doc_total'] ?></span>
              <?php else: ?>
                <span class="tiny muted">—</span>
              <?php endif; ?>
              <a class="btn ghost sm" href="<?= e(url('vehicule-documents/manage')) ?>&vehicle_id=<?= e($row['id']) ?>">Gérer</a>
            </td>
            <td><?= e(isset($row['owner_name']) ? $row['owner_name'] : '') ?></td>
            <td style="white-space:nowrap">
              <a class="btn outline sm" href="<?= e($adminUrl) ?>&id=<?= e($row['id']) ?>">Modifier</a>
              <?php if ($row['role'] === 'Principal'): ?>
                <span class="tiny muted" title="Le véhicule principal ne peut pas être supprimé">🔒 Principal non supprimable</span>
              <?php else: ?>
                <form method="post" action="<?= e($deleteUrl) ?>" class="inline-form" data-confirm="Supprimer ce véhicule ?">
                  <?= csrf_field() ?>
                  <input type="hidden" name="admin_context" value="1">
                  <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                  <button class="btn ghost sm" type="submit">Supprimer</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
