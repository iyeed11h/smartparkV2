<?php
/**
 * Vue générique front : formulaire + liste du module (CRUD).
 * Variables fournies par ModuleCrudController::crudData().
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
?>
<section class="container" style="padding-top:44px;padding-bottom:60px">
  <?= flash_html() ?>
  <div class="section-head">
    <div class="eyebrow">Espace conducteur</div>
    <h1>Mes <?= e(strtolower($label)) ?>s</h1>
    <p class="muted">Créez, modifiez et supprimez vos données. Chaque ligne est liée à votre compte.</p>
  </div>

  <div class="bento mt32" style="grid-template-columns:minmax(0,1fr) minmax(0,1.2fr)">
    <div class="card" style="padding:24px">
      <h2 class="mb16"><?= $edit ? 'Modifier' : 'Ajouter' ?> <?= e(strtolower($label)) ?></h2>

      <?php if ($errors): ?>
        <div class="alert alert-error" role="alert">
          <strong>Veuillez corriger :</strong>
          <ul class="mt8" style="padding-left:20px"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>

      <?php if ($rules): ?>
        <ul class="muted small" style="padding-left:18px"><?php foreach ($rules as $rule): ?><li><?= e($rule) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>

      <!-- Validation HTML5 + CSRF : doublée côté serveur dans le modèle. -->
      <form method="post" action="<?= e($saveUrl) ?>" class="mt16" data-module-form>
        <?= csrf_field() ?>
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
        <button class="btn primary" type="submit"><?= $edit ? 'Enregistrer' : 'Ajouter' ?></button>
        <?php if ($edit): ?><a class="btn outline" href="<?= e($manageUrl) ?>">Annuler</a><?php endif; ?>
      </form>
    </div>

    <div class="card" style="padding:24px">
      <h2 class="mb16">Historique</h2>
      <?php if (!$records): ?>
        <p class="muted">Aucun enregistrement pour le moment.</p>
      <?php else: ?>
        <div style="overflow-x:auto">
          <table class="table" style="width:100%">
            <thead><tr>
              <?php foreach ($fields as $key => $field): ?><th><?= e(isset($field['label']) ? $field['label'] : ucfirst($key)) ?></th><?php endforeach; ?>
              <th>Auteur</th><th>Actions</th>
            </tr></thead>
            <tbody>
              <?php foreach ($records as $row): ?>
                <tr>
                  <?php foreach ($fields as $key => $field): ?><td><?= e(isset($row[$key]) ? $row[$key] : '') ?></td><?php endforeach; ?>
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
    </div>
  </div>
</section>
<script src="<?= url('assets/js/module.validation.js') ?>"></script>
