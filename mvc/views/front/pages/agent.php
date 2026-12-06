<?php
/**
 * Vue Console Agent — layout views/front/layout.php.
 * Validation des billets QR, entrées / sorties et suivi temps réel.
 */
$stats = isset($stats) && is_array($stats) ? $stats : array();
$parked = isset($parked) && is_array($parked) ? $parked : array();
$recent = isset($recent) && is_array($recent) ? $recent : array();
$sampleReserved = isset($sample_reserved) ? $sample_reserved : null;
$sampleParked = isset($sample_parked) ? $sample_parked : null;
$u = current_user();
$money = function ($n) { return number_format((float) $n, 3, ',', ' ') . ' DT'; };
?>
<section class="section container page agent-console" id="agent-root"
         data-feed-url="<?= url('agent/feed') ?>"
         data-validate-url="<?= url('agent/validate') ?>"
         data-csrf="<?= e(csrf_token()) ?>">
  <?= flash_html() ?>

  <div class="agent-hero">
    <div>
      <div class="eyebrow">Temps réel · Barrière connectée</div>
      <h1 class="mt8">Console <span class="grad">Agent</span></h1>
      <p class="muted mt8">Scannez ou saisissez un billet pour ouvrir la barrière, suivre les véhicules stationnés et clôturer les sorties.</p>
    </div>
    <div class="agent-live">
      <span class="live-dot"></span>
      <div><b>En service</b><small><?= e($u ? $u['name'] : 'Agent') ?> · <span id="agent-clock"><?= date('H:i') ?></span></small></div>
    </div>
  </div>

  <div class="agent-kpis">
    <div class="agent-kpi">
      <span class="kpi-ico mint">◉</span>
      <div><small>Véhicules stationnés</small><strong data-kpi="parked"><?= (int) (isset($stats['parked']) ? $stats['parked'] : 0) ?></strong></div>
    </div>
    <div class="agent-kpi">
      <span class="kpi-ico violet">↘</span>
      <div><small>Entrées aujourd’hui</small><strong data-kpi="entries_today"><?= (int) (isset($stats['entries_today']) ? $stats['entries_today'] : 0) ?></strong></div>
    </div>
    <div class="agent-kpi">
      <span class="kpi-ico blue">↗</span>
      <div><small>Sorties aujourd’hui</small><strong data-kpi="exits_today"><?= (int) (isset($stats['exits_today']) ? $stats['exits_today'] : 0) ?></strong></div>
    </div>
    <div class="agent-kpi">
      <span class="kpi-ico orange">DT</span>
      <div><small>Recettes aujourd’hui</small><strong data-kpi="revenue_today"><?= $money(isset($stats['revenue_today']) ? $stats['revenue_today'] : 0) ?></strong></div>
    </div>
  </div>

  <div class="agent-grid">
    <div class="agent-panel scanner-panel">
      <div class="scanner-head">
        <div class="scanner-radar" aria-hidden="true"><span></span><i></i></div>
        <div>
          <h3>Valider un billet</h3>
          <p class="muted small mt8">Entrée si le billet est réservé, sortie s’il est déjà entré.</p>
        </div>
      </div>

      <form id="agent-form" class="scan-form" autocomplete="off">
        <label class="sr-only" for="ticket-code">Code du billet</label>
        <div class="scan-input-wrap">
          <span class="scan-prefix">▣</span>
          <input id="ticket-code" class="scan-input" type="text" inputmode="text" spellcheck="false"
                 placeholder="SP-XXXXXX" maxlength="40" autofocus>
        </div>
        <div class="scan-actions">
          <button class="btn" type="submit" data-action="auto">⚡ Valider</button>
          <button class="btn outline" type="button" data-action="in">↓ Entrée</button>
          <button class="btn outline" type="button" data-action="out">↑ Sortie</button>
        </div>
      </form>

      <div class="scan-tools">
        <button class="btn ghost sm" type="button" id="camera-btn">📷 Scanner avec la caméra</button>
        <button class="btn ghost sm" type="button" id="clear-btn">Effacer</button>
      </div>

      <div id="camera-wrap" class="camera-wrap hidden">
        <video id="camera" playsinline muted></video>
        <div class="camera-bar"><span id="camera-status">Initialisation…</span><button class="btn danger sm" type="button" id="camera-stop">Arrêter</button></div>
      </div>

      <div id="agent-result" class="agent-result hidden" role="status" aria-live="polite"></div>

      <div class="demo-codes">
        <span class="tiny muted">Codes de démonstration :</span>
        <?php if ($sampleReserved): ?>
          <button type="button" class="code-chip" data-demo="<?= e($sampleReserved['code']) ?>"><?= e($sampleReserved['code']) ?> · réservé</button>
        <?php endif; ?>
        <?php if ($sampleParked): ?>
          <button type="button" class="code-chip" data-demo="<?= e($sampleParked['code']) ?>"><?= e($sampleParked['code']) ?> · stationné</button>
        <?php endif; ?>
      </div>
    </div>

    <div class="agent-panel">
      <div class="panel-head">
        <div>
          <h3>Véhicules stationnés</h3>
          <p class="muted small mt8">Entrées actives · mise à jour automatique</p>
        </div>
        <span class="badge mint"><span class="dot"></span> <span id="parked-count"><?= count($parked) ?></span> actifs</span>
      </div>
      <div id="parked-list" class="parked-list">
        <?php if (!$parked): ?>
          <div class="empty-mini">Aucun véhicule stationné pour le moment.</div>
        <?php else: ?>
          <?php foreach ($parked as $ticket): ?>
            <div class="parked-item" data-code="<?= e($ticket['code']) ?>">
              <div class="parked-main">
                <span class="parked-code"><?= e($ticket['code']) ?></span>
                <strong><?= e($ticket['parking']) ?></strong>
                <small>Place <?= e($ticket['spot']) ?> · <?= e($ticket['owner']) ?></small>
              </div>
              <div class="parked-side">
                <span class="badge mint"><?= e($ticket['elapsed']) ?></span>
                <button class="btn ghost sm" type="button" data-checkout="<?= e($ticket['code']) ?>">Sortie ↑</button>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="agent-panel mt24">
    <div class="panel-head">
      <div>
        <h3>Dernières validations</h3>
        <p class="muted small mt8">Journal des passages récents.</p>
      </div>
      <span class="badge"><?= (int) (isset($stats['total']) ? $stats['total'] : 0) ?> billets</span>
    </div>
    <div style="overflow-x:auto">
      <table class="table agent-table">
        <thead><tr><th>Billet</th><th>Parking</th><th>Place</th><th>Conducteur</th><th>Entrée</th><th>Sortie</th><th>Statut</th></tr></thead>
        <tbody id="recent-body">
          <?php if (!$recent): ?>
            <tr><td colspan="7" class="muted">Aucune validation enregistrée.</td></tr>
          <?php else: ?>
            <?php foreach ($recent as $ticket): ?>
              <tr>
                <td><b><?= e($ticket['code']) ?></b></td>
                <td><?= e($ticket['parking']) ?></td>
                <td><?= e($ticket['spot']) ?></td>
                <td><?= e($ticket['owner']) ?></td>
                <td><?= e($ticket['entry_label'] ?: '—') ?></td>
                <td><?= e($ticket['exit_label'] ?: '—') ?></td>
                <td><span class="badge <?= e($ticket['status_tone']) ?>"><?= e($ticket['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<link rel="stylesheet" href="<?= url('assets/front/css/agent.css') ?>?v=1">
<link rel="stylesheet" href="<?= url('assets/front/css/tickets.css') ?>?v=1">
<script src="<?= url('assets/front/js/common.js') ?>?v=1"></script>
<script src="<?= url('assets/front/js/agent.js') ?>?v=1"></script>
