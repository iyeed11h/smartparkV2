<?php
/**
 * Vue front — formulaire du module Véhicule (Amen Jebri).
 * Partial dédié : la marque est une liste filtrable par première lettre.
 * Variables fournies par ModuleCrudController::crudData().
 */
$fields    = isset($fields) ? $fields : array();
$values    = isset($values) ? $values : array();
$errors    = isset($errors) ? $errors : array();
$rules     = isset($rules) ? $rules : array();
$edit      = isset($edit) ? $edit : null;
$saveUrl   = isset($saveUrl) ? $saveUrl : '';
$manageUrl = isset($manageUrl) ? $manageUrl : '';

$currentBrand  = isset($values['brand']) ? trim((string) $values['brand']) : '';
$brands        = VehicleRecordModel::brands();
$letters       = VehicleRecordModel::brandLetters();
$currentLetter = $currentBrand !== '' ? VehicleRecordModel::brandLetter($currentBrand) : '';
?>
<h2 class="mb16"><?= $edit ? 'Modifier le véhicule' : 'Ajouter un véhicule' ?></h2>

<?php if ($errors): ?>
  <div class="alert alert-error" role="alert">
    <strong>Veuillez corriger :</strong>
    <ul class="mt8" style="padding-left:20px"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>

<?php if ($rules): ?>
  <ul class="muted small" style="padding-left:18px"><?php foreach ($rules as $rule): ?><li><?= e($rule) ?></li><?php endforeach; ?></ul>
<?php endif; ?>

<form method="post" action="<?= e($saveUrl) ?>" class="mt16" data-module-form>
  <?= csrf_field() ?>
  <?php if ($edit): ?><input type="hidden" name="id" value="<?= e($edit['id']) ?>"><?php endif; ?>

  <label class="field" style="display:block;margin-bottom:14px">
    <span class="muted" style="display:block;margin-bottom:6px">Immatriculation *</span>
    <input class="input" type="text" name="plate" data-validate-field
           value="<?= e(isset($values['plate']) ? $values['plate'] : '') ?>" required
           style="width:100%" <?= module_field_attributes($fields['plate']) ?>>
  </label>

  <div style="display:grid;grid-template-columns:110px minmax(0,1fr);gap:10px;margin-bottom:14px">
    <label class="field" style="display:block">
      <span class="muted" style="display:block;margin-bottom:6px">Lettre</span>
      <select class="input" id="brand-letter" style="width:100%">
        <option value="">Toutes</option>
        <?php foreach ($letters as $letter): ?>
          <option value="<?= e($letter) ?>" <?= $currentLetter === $letter ? 'selected' : '' ?>><?= e($letter) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="field" style="display:block">
      <span class="muted" style="display:block;margin-bottom:6px">Marque *</span>
      <select class="input" name="brand" id="brand" data-validate-field required style="width:100%">
        <option value="">— Choisir —</option>
        <?php foreach ($brands as $brand): ?>
          <option value="<?= e($brand) ?>" data-letter="<?= e(VehicleRecordModel::brandLetter($brand)) ?>"
            <?= $currentBrand === $brand ? 'selected' : '' ?>><?= e($brand) ?></option>
        <?php endforeach; ?>
        <?php if ($currentBrand !== '' && !in_array($currentBrand, $brands, true)): ?>
          <option value="<?= e($currentBrand) ?>" data-letter="<?= e($currentLetter) ?>" selected><?= e($currentBrand) ?> (actuel)</option>
        <?php endif; ?>
      </select>
    </label>
  </div>

  <label class="field" style="display:block;margin-bottom:14px">
    <span class="muted" style="display:block;margin-bottom:6px">Type *</span>
    <select class="input" name="type" data-validate-field required style="width:100%">
      <option value="">— Choisir —</option>
      <?php foreach ($fields['type']['options'] as $option): ?>
        <option value="<?= e($option) ?>" <?= (isset($values['type']) && (string) $values['type'] === (string) $option) ? 'selected' : '' ?>><?= e($option) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  <label class="field" style="display:block;margin-bottom:14px">
    <span class="muted" style="display:block;margin-bottom:6px">Rôle *</span>
    <select class="input" name="role" data-validate-field required style="width:100%">
      <option value="">— Choisir —</option>
      <?php foreach ($fields['role']['options'] as $option): ?>
        <option value="<?= e($option) ?>" <?= (isset($values['role']) && (string) $values['role'] === (string) $option) ? 'selected' : '' ?>><?= e($option) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  <?php if (!$edit): ?>
    <div class="divider"></div>
    <h3 class="mb8">Document valide obligatoire</h3>
    <p class="tiny muted mb16">Un véhicule ne peut pas être ajouté sans un document valide (Valide = Oui et date d’expiration non dépassée).</p>

    <label class="field" style="display:block;margin-bottom:14px">
      <span class="muted" style="display:block;margin-bottom:6px">Type de document *</span>
      <select class="input" name="doc_type" required style="width:100%">
        <option value="">— Choisir —</option>
        <?php foreach (VehicleDocumentRecordModel::types() as $docType): ?>
          <option value="<?= e($docType) ?>" <?= (isset($values['doc_type']) && (string) $values['doc_type'] === (string) $docType) ? 'selected' : '' ?>><?= e($docType) ?></option>
        <?php endforeach; ?>
      </select>
    </label>

    <label class="field" style="display:block;margin-bottom:14px">
      <span class="muted" style="display:block;margin-bottom:6px">Numéro du document *</span>
      <input class="input" type="text" name="doc_numero" required minlength="3" maxlength="40"
             value="<?= e(isset($values['doc_numero']) ? $values['doc_numero'] : '') ?>"
             placeholder="Ex. ASS-2026-001" style="width:100%">
    </label>

    <div style="display:grid;grid-template-columns:1fr 120px;gap:10px;margin-bottom:14px">
      <label class="field" style="display:block">
        <span class="muted" style="display:block;margin-bottom:6px">Date d’expiration *</span>
        <input class="input" type="date" name="doc_date_expiration" required min="<?= e(date('Y-m-d')) ?>"
               value="<?= e(isset($values['doc_date_expiration']) ? $values['doc_date_expiration'] : '') ?>" style="width:100%">
      </label>
      <label class="field" style="display:block">
        <span class="muted" style="display:block;margin-bottom:6px">Valide ? *</span>
        <select class="input" name="doc_valide" required style="width:100%">
          <?php $curValide = isset($values['doc_valide']) && (string) $values['doc_valide'] !== '' ? (string) $values['doc_valide'] : 'Oui'; ?>
          <option value="Oui" <?= $curValide === 'Oui' ? 'selected' : '' ?>>Oui</option>
          <option value="Non" <?= $curValide === 'Non' ? 'selected' : '' ?>>Non</option>
        </select>
      </label>
    </div>
  <?php else: ?>
    <p class="tiny muted">Le rôle Principal exige au moins un document valide : gérez les documents du véhicule avant de le passer en Principal.</p>
  <?php endif; ?>

  <button class="btn primary" type="submit"><?= $edit ? 'Enregistrer' : 'Ajouter' ?></button>
  <?php if ($edit): ?><a class="btn outline" href="<?= e($manageUrl) ?>">Annuler</a><?php endif; ?>
</form>
