<?php
/**
 * Partial back office partagé : formulaire d'un module CRUD.
 * Inclus par views/back/modules/<module>/manage.php.
 * Le contexte admin vient de la route (isAdminContext), pas d'un champ POST.
 */
$fields  = isset($fields) ? $fields : array();
$values  = isset($values) ? $values : array();
$errors  = isset($errors) ? $errors : array();
$rules   = isset($rules) ? $rules : array();
$edit    = isset($edit) ? $edit : null;
$saveUrl = isset($saveUrl) ? $saveUrl : '';
$label   = isset($label) ? $label : 'Élément';
?>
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
  <input type="hidden" name="admin_context" value="1">
  <?php if ($edit): ?><input type="hidden" name="id" value="<?= e($edit['id']) ?>"><?php endif; ?>
  <?php foreach ($fields as $key => $field):
    $type = isset($field['type']) ? $field['type'] : 'text';
    $lib  = isset($field['label']) ? $field['label'] : ucfirst($key);
    $req  = !empty($field['required']);
    $val  = isset($values[$key]) ? $values[$key] : '';
  ?>
    <label class="field" style="display:block;margin-bottom:14px">
      <span class="muted" style="display:block;margin-bottom:6px"><?= e($lib) ?><?= $req ? ' *' : '' ?></span>
      <?php $attributes = module_field_attributes($field); ?>
      <?php if ($type === 'textarea'): ?>
        <textarea class="input" name="<?= e($key) ?>" data-validate-field rows="3" style="width:100%" <?= $req ? 'required' : '' ?> <?= $attributes ?>><?= e($val) ?></textarea>
      <?php elseif ($type === 'select' || !empty($field['options'])): ?>
        <select class="input" name="<?= e($key) ?>" data-validate-field style="width:100%" <?= $req ? 'required' : '' ?> <?= $attributes ?>>
          <option value="">— Choisir —</option>
          <?php foreach (!empty($field['options']) ? $field['options'] : array() as $optValue => $optLabel): ?>
            <?php if (is_int($optValue)) { $optValue = $optLabel; } ?>
            <option value="<?= e($optValue) ?>" <?= (string) $val === (string) $optValue ? 'selected' : '' ?>><?= e($optLabel) ?></option>
          <?php endforeach; ?>
        </select>
      <?php else: ?>
        <input class="input" type="<?= e($type === 'number' ? 'number' : ($type === 'date' ? 'date' : 'text')) ?>"
               name="<?= e($key) ?>" data-validate-field value="<?= e($val) ?>" style="width:100%"
               <?= $req ? 'required' : '' ?> <?= $attributes ?>>
      <?php endif; ?>
    </label>
  <?php endforeach; ?>
  <button class="btn primary" type="submit">Enregistrer</button>
</form>
