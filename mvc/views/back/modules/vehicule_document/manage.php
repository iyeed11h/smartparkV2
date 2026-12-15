<?php
/**
 * Vue back office — documents du véhicule (2e table du module Véhicule).
 * Modele : models/VehicleDocumentRecordModel.php
 * Controleur : controllers/VehicleDocumentController.php
 */
$records         = isset($records) ? $records : array();
$values          = isset($values) ? $values : array();
$errors          = isset($errors) ? $errors : array();
$rules           = isset($rules) ? $rules : array();
$edit            = isset($edit) ? $edit : null;
$vehicles        = isset($vehicles) ? $vehicles : array();
$docTypes        = isset($docTypes) ? $docTypes : array();
$selectedVehicle = isset($selectedVehicle) ? (string) $selectedVehicle : '';
$saveUrl         = isset($saveUrl) ? $saveUrl : '';
$manageUrl       = isset($manageUrl) ? $manageUrl : '';
$deleteUrl       = isset($deleteUrl) ? $deleteUrl : '';
$stats           = isset($stats) ? $stats : array('total' => 0, 'valide' => 0, 'bientot' => 0, 'expire' => 0, 'non_valide' => 0);

$currentVehicle = isset($values['vehicle_id']) && (string) $values['vehicle_id'] !== ''
    ? (string) $values['vehicle_id']
    : $selectedVehicle;
$currentType    = isset($values['type_document']) ? (string) $values['type_document'] : '';
$currentNumero  = isset($values['numero']) ? (string) $values['numero'] : '';
$currentExp     = isset($values['date_expiration']) ? (string) $values['date_expiration'] : '';
$currentValide  = isset($values['valide']) && (string) $values['valide'] !== '' ? (string) $values['valide'] : 'Oui';
?>
<div class="page-head">
  <div>
    <div class="eyebrow">Back office · Module Véhicule</div>
    <h1>Documents des véhicules</h1>
    <p class="muted small">Assurance, carte grise, visite technique et vignette : validité, expiration et propriétaire du véhicule.</p>
  </div>
  <span class="badge mint"><?= (int) $stats['total'] ?> document(s)</span>
</div>

<div class="mb16"><?= back_button('admin/vehicule', '← Gestion des véhicules') ?></div>

<?= flash_html() ?>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px" class="mb24">
  <div class="panel"><span class="badge">Total</span><div class="price mt8"><?= (int) $stats['total'] ?></div></div>
  <div class="panel"><span class="badge mint">Valides</span><div class="price mt8"><?= (int) $stats['valide'] ?></div></div>
  <div class="panel"><span class="badge orange">Bientôt expirés</span><div class="price mt8"><?= (int) $stats['bientot'] ?></div></div>
  <div class="panel"><span class="badge red">À régulariser</span><div class="price mt8"><?= (int) $stats['expire'] + (int) $stats['non_valide'] ?></div></div>
</div>

<div class="panel mb24">
  <h2 class="mb16"><?= $edit ? 'Modifier le document #' . e($edit['id']) : 'Nouveau document' ?></h2>

  <?php if ($errors): ?>
    <div class="alert alert-error" role="alert">
      <strong>Erreurs de validation :</strong>
      <ul class="mt8" style="padding-left:20px"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <?php if ($rules): ?>
    <ul class="muted small" style="padding-left:18px"><?php foreach ($rules as $rule): ?><li><?= e($rule) ?></li><?php endforeach; ?></ul>
  <?php endif; ?>

  <?php if (!$vehicles): ?>
    <div class="alert alert-error">Aucun véhicule enregistré : créez d’abord un véhicule.</div>
  <?php else: ?>
    <form method="post" action="<?= e($saveUrl) ?>" data-module-form>
      <?= csrf_field() ?>
      <input type="hidden" name="admin_context" value="1">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= e($edit['id']) ?>"><?php endif; ?>

      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px">
        <label class="field" style="display:block">
          <span class="muted" style="display:block;margin-bottom:6px">Véhicule *</span>
          <select class="input" name="vehicle_id" data-validate-field required style="width:100%">
            <option value="">— Choisir —</option>
            <?php foreach ($vehicles as $vehicleId => $vehicleLabel): ?>
              <option value="<?= e($vehicleId) ?>" <?= $currentVehicle === (string) $vehicleId ? 'selected' : '' ?>><?= e($vehicleLabel) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <label class="field" style="display:block">
          <span class="muted" style="display:block;margin-bottom:6px">Type de document *</span>
          <select class="input" name="type_document" data-validate-field required style="width:100%">
            <option value="">— Choisir —</option>
            <?php foreach ($docTypes as $type): ?>
              <option value="<?= e($type) ?>" <?= $currentType === (string) $type ? 'selected' : '' ?>><?= e($type) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <label class="field" style="display:block">
          <span class="muted" style="display:block;margin-bottom:6px">Numéro du document *</span>
          <input class="input" type="text" name="numero" data-validate-field required
                 value="<?= e($currentNumero) ?>" style="width:100%"
                 minlength="3" maxlength="40" pattern="^[A-Za-z0-9 .\-\/]+$"
                 title="Lettres, chiffres, espaces, points, tirets ou slashs."
                 placeholder="Ex. ASS-2026-001">
        </label>

        <label class="field" style="display:block">
          <span class="muted" style="display:block;margin-bottom:6px">Date d’expiration *</span>
          <input class="input" type="date" name="date_expiration" data-validate-field required
                 value="<?= e($currentExp) ?>" style="width:100%">
        </label>

        <label class="field" style="display:block">
          <span class="muted" style="display:block;margin-bottom:6px">Document valide ? *</span>
          <select class="input" name="valide" data-validate-field required style="width:100%">
            <option value="Oui" <?= $currentValide === 'Oui' ? 'selected' : '' ?>>Oui, valide</option>
            <option value="Non" <?= $currentValide === 'Non' ? 'selected' : '' ?>>Non, non valide</option>
          </select>
        </label>
      </div>

      <button class="btn primary mt16" type="submit">Enregistrer</button>
    </form>
  <?php endif; ?>
</div>

<div class="panel" style="overflow-x:auto">
  <h2 class="mb16">Tous les documents</h2>
  <?php if (!$records): ?>
    <p class="muted">Aucun document enregistré.</p>
  <?php else: ?>
    <table class="table" style="width:100%">
      <thead><tr>
        <th>Véhicule</th><th>Type</th><th>Numéro</th><th>Expiration</th><th>Valide</th><th>Statut</th>
        <th>Propriétaire (jointure)</th><th>Actions</th>
      </tr></thead>
      <tbody>
        <?php foreach ($records as $row): ?>
          <tr>
            <td><?= e($row['vehicle_label']) ?></td>
            <td><?= e($row['type_document']) ?></td>
            <td><?= e($row['numero']) ?></td>
            <td><?= e($row['date_expiration'] !== '' ? date('d/m/Y', strtotime($row['date_expiration'])) : '—') ?></td>
            <td><span class="badge <?= $row['valide'] === 'Oui' ? 'mint' : 'orange' ?>"><?= e($row['valide']) ?></span></td>
            <td><span class="badge <?= e($row['statut_tone']) ?>"><?= e($row['statut']) ?></span></td>
            <td><?= e(isset($row['owner_name']) ? $row['owner_name'] : '') ?></td>
            <td style="white-space:nowrap">
              <a class="btn outline sm" href="<?= e($manageUrl) ?>&id=<?= e($row['id']) ?>">Modifier</a>
              <form method="post" action="<?= e($deleteUrl) ?>" class="inline-form" data-confirm="Supprimer ce document ?">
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
