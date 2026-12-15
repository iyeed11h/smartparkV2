<?php
/**
 * Vue front — documents du véhicule (2e table du module Véhicule).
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
<section class="container" style="padding-top:44px;padding-bottom:60px">
  <?= flash_html() ?>
  <div class="mb16"><?= back_button('vehicule/manage', '← Mes véhicules') ?></div>

  <div class="section-head">
    <div class="eyebrow">Espace conducteur · Module Véhicule</div>
    <h1>Documents du véhicule</h1>
    <p class="muted">Assurance, carte grise, visite technique et vignette : indiquez si chaque document est valide et sa date d’expiration.</p>
  </div>

  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px" class="mt24 mb24">
    <div class="panel"><span class="badge">Total</span><div class="price mt8"><?= (int) $stats['total'] ?></div></div>
    <div class="panel"><span class="badge mint">Valides</span><div class="price mt8"><?= (int) $stats['valide'] ?></div></div>
    <div class="panel"><span class="badge orange">Bientôt expirés</span><div class="price mt8"><?= (int) $stats['bientot'] ?></div></div>
    <div class="panel"><span class="badge red">À régulariser</span><div class="price mt8"><?= (int) $stats['expire'] + (int) $stats['non_valide'] ?></div></div>
  </div>

  <div class="bento" style="grid-template-columns:minmax(0,1fr) minmax(0,1.3fr)">
    <div class="card" style="padding:24px">
      <h2 class="mb16"><?= $edit ? 'Modifier le document' : 'Ajouter un document' ?></h2>

      <?php if ($errors): ?>
        <div class="alert alert-error" role="alert">
          <strong>Veuillez corriger :</strong>
          <ul class="mt8" style="padding-left:20px"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>

      <?php if ($rules): ?>
        <ul class="muted small" style="padding-left:18px"><?php foreach ($rules as $rule): ?><li><?= e($rule) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>

      <?php if (!$vehicles): ?>
        <div class="alert alert-error">Ajoutez d’abord un véhicule avant de créer un document.</div>
        <a class="btn primary mt16" href="<?= e(url('vehicule/manage')) ?>">Ajouter un véhicule</a>
      <?php else: ?>
        <form method="post" action="<?= e($saveUrl) ?>" class="mt16" data-module-form>
          <?= csrf_field() ?>
          <?php if ($edit): ?><input type="hidden" name="id" value="<?= e($edit['id']) ?>"><?php endif; ?>

          <label class="field" style="display:block;margin-bottom:14px">
            <span class="muted" style="display:block;margin-bottom:6px">Véhicule *</span>
            <select class="input" name="vehicle_id" data-validate-field required style="width:100%">
              <option value="">— Choisir —</option>
              <?php foreach ($vehicles as $vehicleId => $vehicleLabel): ?>
                <option value="<?= e($vehicleId) ?>" <?= $currentVehicle === (string) $vehicleId ? 'selected' : '' ?>><?= e($vehicleLabel) ?></option>
              <?php endforeach; ?>
            </select>
          </label>

          <label class="field" style="display:block;margin-bottom:14px">
            <span class="muted" style="display:block;margin-bottom:6px">Type de document *</span>
            <select class="input" name="type_document" data-validate-field required style="width:100%">
              <option value="">— Choisir —</option>
              <?php foreach ($docTypes as $type): ?>
                <option value="<?= e($type) ?>" <?= $currentType === (string) $type ? 'selected' : '' ?>><?= e($type) ?></option>
              <?php endforeach; ?>
            </select>
          </label>

          <label class="field" style="display:block;margin-bottom:14px">
            <span class="muted" style="display:block;margin-bottom:6px">Numéro du document *</span>
            <input class="input" type="text" name="numero" data-validate-field required
                   value="<?= e($currentNumero) ?>" style="width:100%"
                   minlength="3" maxlength="40" pattern="^[A-Za-z0-9 .\-\/]+$"
                   title="Lettres, chiffres, espaces, points, tirets ou slashs."
                   placeholder="Ex. ASS-2026-001">
          </label>

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px">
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

          <button class="btn primary" type="submit"><?= $edit ? 'Enregistrer' : 'Ajouter' ?></button>
          <?php if ($edit): ?><a class="btn outline" href="<?= e($manageUrl) ?>">Annuler</a><?php endif; ?>
        </form>
      <?php endif; ?>
    </div>

    <div class="card" style="padding:24px">
      <h2 class="mb16">Mes documents</h2>
      <?php if (!$records): ?>
        <p class="muted">Aucun document enregistré pour le moment.</p>
      <?php else: ?>
        <div style="overflow-x:auto">
          <table class="table" style="width:100%">
            <thead><tr>
              <th>Véhicule</th><th>Type</th><th>Numéro</th><th>Expiration</th><th>Valide</th><th>Statut</th><th>Actions</th>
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
                  <td style="white-space:nowrap">
                    <a class="btn outline sm" href="<?= e($manageUrl) ?>&id=<?= e($row['id']) ?>">Modifier</a>
                    <form method="post" action="<?= e($deleteUrl) ?>" class="inline-form" data-confirm="Supprimer ce document ?">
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
