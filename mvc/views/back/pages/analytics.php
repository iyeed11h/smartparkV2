<?php
$days = isset($days) ? (int) $days : 30;
$summary = isset($summary) && is_array($summary) ? $summary : array();
$series = isset($series) && is_array($series) ? $series : array();
$breakdown = isset($breakdown) && is_array($breakdown) ? $breakdown : array();
$peak = isset($peak) && is_array($peak) ? $peak : array();
$statuses = isset($statuses) && is_array($statuses) ? $statuses : array();
$recent = isset($recent) && is_array($recent) ? $recent : array();
$exportUrl = isset($exportUrl) ? (string) $exportUrl : url('admin/analytics/export&range=' . $days);

$val = function ($key, $default = 0) use ($summary) {
    return isset($summary[$key]) ? $summary[$key] : $default;
};

$fmtMoney = function ($n) {
    return number_format((float) $n, 2, ',', ' ');
};
$fmtInt = function ($n) {
    return number_format((int) $n, 0, ',', ' ');
};

$deltaBadge = function ($delta, $suffix = '%') {
    $d = (float) $delta;
    $cls = 'analytics-delta neutral';
    $sign = '';
    if ($d > 0) {
        $cls = 'analytics-delta up';
        $sign = '+';
    } elseif ($d < 0) {
        $cls = 'analytics-delta down';
    }
    $label = $sign . number_format($d, 1, ',', ' ') . $suffix;
    return '<span class="' . $cls . '">' . e($label) . '</span>';
};

$seriesJson = e(json_encode(array_values($series)));
$statusesJson = e(json_encode(array_values($statuses)));
$breakdownJson = e(json_encode(array_values($breakdown)));
$peakJson = e(json_encode(array_values($peak)));
?>
<link rel="stylesheet" href="<?= e(url('assets/back/css/analytics.css')) ?>">

<div class="analytics-page" id="analytics-page"
     data-series="<?= $seriesJson ?>"
     data-statuses="<?= $statusesJson ?>"
     data-breakdown="<?= $breakdownJson ?>"
     data-peak="<?= $peakJson ?>">

  <section class="analytics-hero panel dash-reveal">
    <div class="analytics-hero-bg" aria-hidden="true">
      <span class="analytics-orb analytics-orb-a"></span>
      <span class="analytics-orb analytics-orb-b"></span>
    </div>
    <div class="page-head mb0 analytics-hero-content">
      <div>
        <div class="eyebrow">Pilotage</div>
        <h1>Analytique</h1>
        <p class="muted small">Performance des parkings, revenus et activité opérationnelle sur la période sélectionnée.</p>
      </div>
      <div class="analytics-controls">
        <div class="analytics-range" role="group" aria-label="Période">
          <?php foreach (array(7, 30, 90) as $r): ?>
            <a class="analytics-chip <?= $days === $r ? 'active' : '' ?>"
               href="<?= e(url('admin/analytics&range=' . $r)) ?>"
               <?= $days === $r ? 'aria-current="true"' : '' ?>>
              <?= $r ?> jours
            </a>
          <?php endforeach; ?>
        </div>
        <a class="btn primary analytics-export" href="<?= e($exportUrl) ?>">
          <span aria-hidden="true">↓</span> Exporter CSV
        </a>
      </div>
    </div>
  </section>

  <section class="analytics-kpis" aria-label="Indicateurs clés">
    <article class="card kpi-card analytics-kpi">
      <div class="kpi-top">
        <span class="kpi-ico" aria-hidden="true">DT</span>
        <span class="kpi-trend">Revenus</span>
      </div>
      <div class="kpi-value analytics-counter" data-count="<?= e((float) $val('revenue', 0)) ?>" data-format="money"><?= e($fmtMoney($val('revenue', 0))) ?></div>
      <div class="kpi-label">Revenus de la période</div>
      <div class="analytics-kpi-foot"><?= $deltaBadge($val('revenue_delta', 0)) ?><span class="muted small">vs période précédente</span></div>
    </article>

    <article class="card kpi-card analytics-kpi">
      <div class="kpi-top">
        <span class="kpi-ico" aria-hidden="true">#</span>
        <span class="kpi-trend">Réservations</span>
      </div>
      <div class="kpi-value analytics-counter" data-count="<?= e((int) $val('bookings', 0)) ?>" data-format="int"><?= e($fmtInt($val('bookings', 0))) ?></div>
      <div class="kpi-label">Réservations & billets</div>
      <div class="analytics-kpi-foot"><?= $deltaBadge($val('bookings_delta', 0)) ?><span class="muted small">vs période précédente</span></div>
    </article>

    <article class="card kpi-card analytics-kpi">
      <div class="kpi-top">
        <span class="kpi-ico" aria-hidden="true">%</span>
        <span class="kpi-trend">Occupation</span>
      </div>
      <div class="kpi-value analytics-counter" data-count="<?= e((float) $val('occupancy', 0)) ?>" data-format="pct"><?= e(number_format((float) $val('occupancy', 0), 1, ',', ' ')) ?>%</div>
      <div class="kpi-label">Taux d’occupation actuel</div>
      <div class="analytics-kpi-foot"><?= $deltaBadge($val('occupancy_delta', 0), ' pts') ?><span class="muted small">vs période précédente</span></div>
    </article>

    <article class="card kpi-card analytics-kpi">
      <div class="kpi-top">
        <span class="kpi-ico" aria-hidden="true">Ø</span>
        <span class="kpi-trend">Panier moyen</span>
      </div>
      <div class="kpi-value analytics-counter" data-count="<?= e((float) $val('avg_basket', 0)) ?>" data-format="money"><?= e($fmtMoney($val('avg_basket', 0))) ?></div>
      <div class="kpi-label">Panier moyen (DT)</div>
      <div class="analytics-kpi-foot"><span class="analytics-delta neutral"><?= e($fmtInt($val('tickets', 0))) ?> billets</span><span class="muted small">dans la période</span></div>
    </article>

    <article class="card kpi-card analytics-kpi">
      <div class="kpi-top">
        <span class="kpi-ico" aria-hidden="true">↕</span>
        <span class="kpi-trend">Flux</span>
      </div>
      <div class="kpi-value analytics-counter" data-count="<?= e((int) $val('entries', 0)) ?>" data-format="int"><?= e($fmtInt($val('entries', 0))) ?></div>
      <div class="kpi-label">Entrées enregistrées</div>
      <div class="analytics-kpi-foot"><span class="analytics-delta neutral"><?= e($fmtInt($val('exits', 0))) ?> sorties</span><span class="muted small">sur <?= (int) $days ?> jours</span></div>
    </article>

    <article class="card kpi-card analytics-kpi">
      <div class="kpi-top">
        <span class="kpi-ico" aria-hidden="true">P</span>
        <span class="kpi-trend">Parkings</span>
      </div>
      <div class="kpi-value analytics-counter" data-count="<?= e((int) $val('active_parkings', 0)) ?>" data-format="int"><?= e($fmtInt($val('active_parkings', 0))) ?></div>
      <div class="kpi-label">Parkings actifs</div>
      <div class="analytics-kpi-foot"><span class="analytics-delta neutral">Live</span><span class="muted small">capacité surveillée</span></div>
    </article>
  </section>

  <div class="analytics-main-grid">
    <section class="panel analytics-panel analytics-chart-panel">
      <div class="analytics-panel-head">
        <div>
          <h3>Revenus & réservations</h3>
          <p class="muted small mt8">Évolution quotidienne sur <?= (int) $days ?> jours.</p>
        </div>
        <div class="analytics-legend-inline" aria-label="Légende">
          <span><i class="analytics-dot revenue"></i>Revenus (DT)</span>
          <span><i class="analytics-dot bookings"></i>Réservations</span>
        </div>
      </div>
      <div class="analytics-chart-wrap" id="analytics-revenue-chart" role="img" aria-label="Graphique des revenus et réservations">
        <div class="analytics-chart-tooltip" id="analytics-chart-tooltip" aria-hidden="true"></div>
      </div>
      <?php if (empty($series)): ?>
        <div class="table-empty">Aucune donnée disponible pour cette période.</div>
      <?php endif; ?>
    </section>

    <section class="panel analytics-panel">
      <div class="analytics-panel-head">
        <div>
          <h3>Statuts des billets</h3>
          <p class="muted small mt8">Répartition des tickets sur la période.</p>
        </div>
      </div>
      <div class="analytics-donut-layout">
        <div class="analytics-donut-wrap" id="analytics-status-donut" role="img" aria-label="Répartition des statuts de billets"></div>
        <div class="analytics-donut-legend" id="analytics-status-legend">
          <?php foreach ($statuses as $s): ?>
            <?php
              $count = isset($s['count']) ? (int) $s['count'] : 0;
              $status = isset($s['status']) ? (string) $s['status'] : '';
              $color = isset($s['color']) ? (string) $s['color'] : '#8b7cff';
            ?>
            <div class="analytics-legend-item">
              <span class="analytics-legend-swatch" style="--swatch: <?= e($color) ?>"></span>
              <span class="analytics-legend-label"><?= e($status) ?></span>
              <span class="analytics-legend-value"><?= $count ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </div>

  <div class="analytics-secondary-grid">
    <section class="panel analytics-panel">
      <div class="analytics-panel-head">
        <div>
          <h3>Performance par parking</h3>
          <p class="muted small mt8">Revenus et volume de réservations par site.</p>
        </div>
      </div>
      <div class="analytics-bars" id="analytics-parking-bars" aria-label="Performance par parking">
        <?php if (empty($breakdown)): ?>
          <div class="table-empty">Aucun parking à afficher.</div>
        <?php endif; ?>
      </div>
    </section>

    <section class="panel analytics-panel">
      <div class="analytics-panel-head">
        <div>
          <h3>Heures de pointe</h3>
          <p class="muted small mt8">Entrées enregistrées par heure (0h–23h).</p>
        </div>
      </div>
      <div class="analytics-heatmap" id="analytics-peak-heatmap" role="img" aria-label="Carte thermique des heures d’entrée"></div>
      <div class="analytics-heatmap-scale" aria-hidden="true">
        <span>Faible</span>
        <span class="analytics-scale-bar"></span>
        <span>Fort</span>
      </div>
    </section>
  </div>

  <section class="panel analytics-panel">
    <div class="analytics-panel-head">
      <div>
        <h3>Billets récents</h3>
        <p class="muted small mt8">Dernières activités de billetterie.</p>
      </div>
      <span class="badge mint"><?= count($recent) ?> récents</span>
    </div>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Référence</th>
            <th>Parking</th>
            <th>Place</th>
            <th>Date</th>
            <th>Montant</th>
            <th>Statut</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($recent as $t): ?>
          <?php
            $status = isset($t['status']) ? (string) $t['status'] : '';
            $tone = 'violet';
            if (class_exists('TicketModel') && method_exists('TicketModel', 'statusTone')) {
                $tone = TicketModel::statusTone($status);
            }
            $amount = isset($t['amount']) ? (float) $t['amount'] : 0;
          ?>
          <tr>
            <td><strong><?= e(isset($t['code']) ? $t['code'] : '') ?></strong></td>
            <td><?= e(isset($t['parking']) ? $t['parking'] : '') ?></td>
            <td><span class="badge"><?= e(isset($t['spot']) ? $t['spot'] : '—') ?></span></td>
            <td class="muted"><?= e(isset($t['date']) ? $t['date'] : '') ?></td>
            <td class="price"><?= e($fmtMoney($amount)) ?> DT</td>
            <td><span class="badge <?= e($tone) ?>"><?= e($status) ?></span></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($recent)): ?>
          <tr><td colspan="6"><div class="table-empty">Aucun billet récent.</div></td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<script src="<?= e(url('assets/back/js/analytics.js')) ?>"></script>
