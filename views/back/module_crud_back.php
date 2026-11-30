<?php
/**
 * Vue générique back office : même CRUD, avec la jointure users affichée à l'Admin.
 */
$label     = isset($label) ? $label : 'Élément';
$records   = isset($records) ? $records : array();
$fields    = isset($fields) ? $fields : array();
$rules     = isset($rules) ? $rules : array();
$errors    = isset($errors) ? $errors : array();
$values    = isset($values) ? $values : array();
$edit      = isset($edit) ? $edit : null;
$saveUrl   = isset($saveUrl) ? $saveUrl : '';
$deleteUrl = isset($deleteUrl) ? $deleteUrl : '';
$manageUrl = isset($manageUrl) ? $manageUrl : '';
$adminUrl  = isset($adminUrl) ? $adminUrl : $manageUrl;
$stats     = isset($stats) ? $stats : array('total' => 0);
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Gestion <?= e(strtolower($label)) ?></div>
    <h1>Administrer les <?= e(strtolower($label)) ?>s</h1>
    <p class="muted small">CRUD complet, validation serveur et jointure avec la table users.</p>
  </div>
  <span class="badge mint"><?= e($stats['total']) ?> enregistrement(s)</span>
</div>

<?= flash_html() ?>

<div class="panel mb24">
  <h2 class="mb16"><?= $edit ? 'Modifier #' . e($edit['id']) : 'Nouvel enregistrement' ?></h2>
  <?php if ($errors): ?>
    <div class="alert alert-error" role="alert">
      <strong>Erreurs de validation :</strong>
      <ul class="mt8" style="padding-left:20px"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>
  <?php if ($rules): ?>
    <ul class="muted small" style="padding-left:18px"><?php foreach ($rules as $rule): ?><li><?= e($rule) ?></li><?php endforeach; ?></ul>
  <?php endif; ?>

  <form method="post" action="<?= e($saveUrl) ?>" data-module-form>
    <?= csrf_field() ?>
    <input type="hidden" name="context" value="admin">
    <?php if ($edit): ?><input type="hidden" name="id" value="<?= e($edit['id']) ?>"><?php endif; ?>
    <?php foreach ($fields as $key => $field):
      $type = isset($field['type']) ? $field['type'] : 'text';
      $lib  = isset($field['label']) ? $field['label'] : ucfirst($key);
      $req  = !empty($field['required']);
      $val  = isset($values[$key]) ? $values[$key] : '';
    ?>
      <label class="field" style="display:block;margin-bottom:14px">
        <span class="muted" style="display:block;margin-bottom:6px"><?= e($lib) ?><?= $req ? ' *' : '' ?></span>
        <?php if ($type === 'textarea'): ?>
          <textarea class="input" name="<?= e($key) ?>" data-validate-field rows="3" style="width:100%" <?= $req ? 'required' : '' ?>><?= e($val) ?></textarea>
        <?php else: ?>
          <input class="input" type="<?= e($type === 'number' ? 'number' : ($type === 'date' ? 'date' : 'text')) ?>"
                 name="<?= e($key) ?>" data-validate-field value="<?= e($val) ?>" style="width:100%"
                 <?= $req ? 'required' : '' ?> <?= $type === 'number' ? 'min="1"' : '' ?>>
        <?php endif; ?>
      </label>
    <?php endforeach; ?>
    <button class="btn primary" type="submit">Enregistrer</button>
  </form>
</div>

<div class="panel" style="overflow-x:auto">
  <h2 class="mb16">Tous les enregistrements</h2>
  <?php if (!$records): ?><p class="muted">Aucune donnée.</p><?php else: ?>
  <table class="table" style="width:100%">
    <thead><tr>
      <?php foreach ($fields as $key => $field): ?><th><?= e(isset($field['label']) ? $field['label'] : ucfirst($key)) ?></th><?php endforeach; ?>
      <th>Propriétaire (jointure)</th><th>Actions</th>
    </tr></thead>
    <tbody>
      <?php foreach ($records as $row): ?>
        <tr>
          <?php foreach ($fields as $key => $field): ?><td><?= e(isset($row[$key]) ? $row[$key] : '') ?></td><?php endforeach; ?>
          <td><?= e(isset($row['owner_name']) ? $row['owner_name'] : '') ?></td>
          <td style="white-space:nowrap">
            <a class="btn outline sm" href="<?= e($adminUrl) ?>&id=<?= e($row['id']) ?>">Modifier</a>
            <form method="post" action="<?= e($deleteUrl) ?>" class="inline-form" data-confirm="Supprimer cet enregistrement ?">
              <?= csrf_field() ?>
              <input type="hidden" name="context" value="admin">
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
