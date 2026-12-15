<?php
/**
 * Partial back office partagé : tableau du module CRUD.
 * Inclus par views/back/modules/<module>/manage.php.
 */
$records   = isset($records) ? $records : array();
$fields    = isset($fields) ? $fields : array();
$deleteUrl = isset($deleteUrl) ? $deleteUrl : '';
$adminUrl  = isset($adminUrl) ? $adminUrl : '';
$stats     = isset($stats) ? $stats : array('total' => 0);
$tableTitle = isset($tableTitle) ? $tableTitle : 'Tous les enregistrements';
?>
<h2 class="mb16"><?= e($tableTitle) ?></h2>
<?php if (!$records): ?><p class="muted">Aucune donnée.</p><?php else: ?>
<table class="table" style="width:100%">
  <thead><tr>
    <?php foreach ($fields as $key => $field): ?><th><?= e(isset($field['label']) ? $field['label'] : ucfirst($key)) ?></th><?php endforeach; ?>
    <th>Propriétaire (jointure)</th><th>Actions</th>
  </tr></thead>
  <tbody>
    <?php foreach ($records as $row): ?>
      <tr>
        <?php foreach ($fields as $key => $field):
          $cell = isset($row[$key]) ? $row[$key] : '';
          if (isset($field['format']) && $field['format'] === 'dt') {
              $cell = format_dt($cell);
          }
        ?><td><?= e($cell) ?></td><?php endforeach; ?>
        <td><?= e(isset($row['owner_name']) ? $row['owner_name'] : '') ?></td>
        <td style="white-space:nowrap">
          <a class="btn outline sm" href="<?= e($adminUrl) ?>&id=<?= e($row['id']) ?>">Modifier</a>
          <form method="post" action="<?= e($deleteUrl) ?>" class="inline-form" data-confirm="Supprimer cet enregistrement ?">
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
