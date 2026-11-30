<section class="section container">
  <?= flash_html() ?>
  <a class="btn outline sm" href="<?= url('family') ?>">← Mes familles</a>

  <div class="family-head mt24">
    <div>
      <div class="eyebrow">Fiche famille</div>
      <h1><?= e($family['name']) ?></h1>
      <p class="muted mt8"><?= e($family['address']) ?> · <?= e($family['phone']) ?> · <?= e($family['email']) ?></p>
      <?php if (!empty($family['owner_name'])): ?>
        <p class="small mt8">Propriétaire (jointure <code>users</code>) : <strong><?= e($family['owner_name']) ?></strong></p>
      <?php endif; ?>
    </div>
    <div><?= QrCode::svg('smartpark-family:' . $family['token'], 120) ?></div>
  </div>

  <div class="bento mt32">
    <div class="card">
      <h3>Membres (<?= e(count($family['members'])) ?>)</h3>
      <table class="table member-list">
        <thead><tr><th>Nom</th><th>Lien</th><th>Naissance</th></tr></thead>
        <tbody>
          <?php if (empty($family['members'])): ?>
            <tr><td colspan="3" class="muted">Aucun membre ajouté.</td></tr>
          <?php else: ?>
            <?php foreach ($family['members'] as $m): ?>
              <?php include __DIR__ . '/family_member.php'; ?>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="card">
      <h3>Ajouter un membre</h3>
      <form method="post" action="<?= url('family/member/add') ?>" data-validate class="mt16">
        <?= csrf_field() ?>
        <input type="hidden" name="family_id" value="<?= e($family['id']) ?>">
        <div class="field mb16"><label>Nom</label><input class="input" name="name" data-rule="required name"></div>
        <div class="field mb16"><label>Lien</label><input class="input" name="relation" value="Membre"></div>
        <div class="field mb16"><label>Date de naissance</label><input class="input" name="birth" type="date"></div>
        <button class="btn" type="submit">Ajouter</button>
      </form>
    </div>
  </div>

  <p class="tiny muted mt24">
    Carte publique : <a href="<?= url('family/public&token=' . rawurlencode($family['token'])) ?>">ouvrir</a>
    · jeton <?= e($family['token']) ?>
  </p>
</section>
