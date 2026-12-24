<?php
/**
 * Vue front — tableau du module Véhicule (Amen Jebri).
 * Partial dédié : ajoute le nombre de documents et les actions Modifier /
 * Documents / Supprimer pour chaque véhicule.
 */
$records   = isset($records) ? $records : array();
$manageUrl = isset($manageUrl) ? $manageUrl : '';
$deleteUrl = isset($deleteUrl) ? $deleteUrl : '';
?>
<h2 class="mb16">Mes véhicules enregistrés</h2>
<?php if (!$records): ?>
  <p class="muted">Aucun véhicule pour le moment. Ajoutez votre premier véhicule avec le formulaire.</p>
<?php else: ?>
  <div style="overflow-x:auto">
    <table class="table" style="width:100%">
      <thead><tr>
        <th>Immatriculation</th><th>Marque</th><th>Type</th><th>Rôle</th><th>Documents</th><th>Actions</th>
      </tr></thead>
      <tbody>
        <?php foreach ($records as $row): ?>
          <tr>
            <td><?= e($row['plate']) ?></td>
            <td><?= e($row['brand']) ?></td>
            <td><?= e($row['type']) ?></td>
            <td><span class="badge <?= $row['role'] === 'Principal' ? 'mint' : 'violet' ?>"><?= e($row['role']) ?></span></td>
            <td style="white-space:nowrap">
              <?php if ((int) $row['doc_expired'] > 0): ?>
                <span class="badge red">⚠ <?= (int) $row['doc_expired'] ?> à régulariser</span>
              <?php elseif ((int) $row['doc_soon'] > 0): ?>
                <span class="badge orange">⏳ <?= (int) $row['doc_soon'] ?> bientôt</span>
              <?php elseif ((int) $row['doc_total'] > 0): ?>
                <span class="badge mint">✓ <?= (int) $row['doc_total'] ?> valide(s)</span>
              <?php else: ?>
                <span class="tiny muted">Aucun document</span>
              <?php endif; ?>
              <a class="btn ghost sm" href="<?= e(url('vehicule-documents/manage')) ?>&vehicle_id=<?= e($row['id']) ?>">Gérer</a>
            </td>
            <td style="white-space:nowrap">
              <a class="btn outline sm" href="<?= e($manageUrl) ?>&id=<?= e($row['id']) ?>">Modifier</a>
              <?php if ($row['role'] === 'Principal'): ?>
                <span class="tiny muted" title="Le véhicule principal ne peut pas être supprimé">🔒 Principal non supprimable</span>
              <?php else: ?>
                <form method="post" action="<?= e($deleteUrl) ?>" class="inline-form" data-confirm="Supprimer ce véhicule ?">
                  <?= csrf_field() ?>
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
