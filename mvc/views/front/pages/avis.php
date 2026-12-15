<?php
/** Vue MVC du module Avis / Réclamations — layout views/front/layout.php. */
$records  = isset($records) ? $records : array();
$parkings = isset($parkings) ? $parkings : array();
$stats    = isset($stats) ? $stats : array('total' => 0);
?>
<section class="section container page">
<?= flash_html() ?>
<div class="mb16"><?= back_button('user-space') ?></div>
<p class="tiny muted mb16">Réclamations enregistrées en base : <?= (int) $stats['total'] ?> (dont <?= count($records) ?> pour votre compte).</p>
  <div class="eyebrow">Mon espace</div>
  <h1 class="mt8" style="font-size:clamp(30px,4vw,48px)">Avis et réclamations</h1>
  <p class="muted mt8 mb32">Partagez votre expérience ou signalez un problème.</p>

  <div class="grid" style="grid-template-columns:minmax(0,1fr) 340px;gap:24px">
    <div>
      <h3 class="mb16">Historique</h3>
      <div class="panel">
        <?php if (!$records): ?>
          <p class="muted">Vous n'avez pas encore envoyé d'avis.</p>
        <?php else: ?>
          <div style="overflow-x:auto">
            <table class="table" style="width:100%">
              <thead><tr>
                <th>Réf.</th><th>Sujet</th><th>Parking</th><th>Priorité</th><th>Statut</th>
              </tr></thead>
              <tbody>
                <?php foreach ($records as $row): ?>
                  <tr>
                    <td>RC-<?= e($row['id']) ?></td>
                    <td><?= e($row['subject']) ?></td>
                    <td><?= e($row['parking']) ?></td>
                    <td><?= e($row['priority']) ?></td>
                    <td><?= e($row['status']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="panel" style="height:fit-content">
      <h3>Donner un avis</h3><div class="divider"></div>
      <form method="post" action="<?= e(url('avis/send')) ?>">
        <?= csrf_field() ?>
        <div class="field mb16">
          <label for="subject">Sujet</label>
          <textarea class="input" id="subject" name="subject" rows="3" minlength="8" maxlength="255" required placeholder="Ex : éclairage insuffisant"><?= old('subject') ?></textarea>
        </div>
        <div class="field mb16">
          <label for="parking">Parking concerné</label>
          <select class="input" id="parking" name="parking" required>
            <option value="">— Choisir —</option>
            <?php foreach ($parkings as $parking): ?>
              <option value="<?= e($parking) ?>"><?= e($parking) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <button class="btn full" type="submit">Envoyer mon avis →</button>
        <p class="tiny muted text-center mt16">Vos retours sont traités sous 48 h.</p>
      </form>
    </div>
  </div>
</section>
