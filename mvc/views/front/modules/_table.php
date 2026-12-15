<?php
/**
 * Partial front partage : tableau du module CRUD.
 * Inclus par views/front/modules/<module>/manage.php.
 */
$records   = isset($records) ? $records : array();
$fields    = isset($fields) ? $fields : array();
$edit      = isset($edit) ? $edit : null;
$manageUrl = isset($manageUrl) ? $manageUrl : '';
$deleteUrl = isset($deleteUrl) ? $deleteUrl : '';
$tableTitle = isset($tableTitle) ? $tableTitle : 'Historique';
?>
<h2 class="mb16"><?= e($tableTitle) ?></h2>
<?php if (!$records): ?>
  <p class="muted">Aucun enregistrement pour le moment.</p>
<?php else: ?>
  <div style="overflow-x:auto">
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
            <!-- Nom issu de la jointure SQL users <-> module. -->
            <td><?= e(isset($row['owner_name']) ? $row['owner_name'] : '') ?></td>
            <td style="white-space:nowrap">
              <a class="btn outline sm" href="<?= e($manageUrl) ?>&id=<?= e($row['id']) ?>">Modifier</a>
              <form method="post" action="<?= e($deleteUrl) ?>" class="inline-form" data-confirm="Supprimer cet élément ?">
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
