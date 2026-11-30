<?php if (empty($families)): ?>
  <div class="card text-center muted">Aucune fiche famille pour le moment. Créez-en une pour commencer.</div>
<?php else: ?>
  <div class="grid g3">
    <?php foreach ($families as $f): ?>
      <?php include __DIR__ . '/../family_card.php'; ?>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
