(function () {
  'use strict';

  var root = document.getElementById('analytics-page');
  if (!root) return;

  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function parseJSON(attr, fallback) {
    try {
      var v = root.getAttribute(attr);
      if (!v) return fallback;
      var parsed = JSON.parse(v);
      return parsed == null ? fallback : parsed;
    } catch (e) {
      return fallback;
    }
  }

  function esc(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function fmtMoney(n) {
    var num = Number(n) || 0;
    return num.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' DT';
  }
  function fmtInt(n) {
    return (Number(n) || 0).toLocaleString('fr-FR');
  }
  function fmtPct(n) {
    return (Number(n) || 0).toLocaleString('fr-FR', { minimumFractionDigits: 1, maximumFractionDigits: 1 }) + '%';
  }

  var series = parseJSON('data-series', []);
  var statuses = parseJSON('data-statuses', []);
  var breakdown = parseJSON('data-breakdown', []);
  var peak = parseJSON('data-peak', []);

  // Counters
  function animateCounters() {
    var counters = root.querySelectorAll('.analytics-counter');
    counters.forEach(function (el) {
      var target = Number(el.getAttribute('data-count') || '0');
      var format = el.getAttribute('data-format') || 'int';
      var duration = reduceMotion ? 0 : 900;
      var start = null;
      var from = 0;

      function render(val) {
        if (format === 'money') el.textContent = fmtMoney(val);
        else if (format === 'pct') el.textContent = fmtPct(val);
        else el.textContent = fmtInt(Math.round(val));
      }

      if (duration === 0) { render(target); return; }

      function step(ts) {
        if (!start) start = ts;
        var p = Math.min((ts - start) / duration, 1);
        var ease = 1 - Math.pow(1 - p, 3);
        render(from + (target - from) * ease);
        if (p < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    });
  }

  // Revenue chart
  function drawRevenueChart() {
    var wrap = document.getElementById('analytics-revenue-chart');
    if (!wrap) return;
    if (!series.length) {
      wrap.innerHTML = '<div class="table-empty">Aucune donnée disponible.</div>';
      return;
    }

    var W = 860, H = 320;
    var pad = { top: 20, right: 52, bottom: 34, left: 56 };
    var iw = W - pad.left - pad.right;
    var ih = H - pad.top - pad.bottom;
    var maxRev = 0, maxBook = 0;
    series.forEach(function (d) {
      maxRev = Math.max(maxRev, Number(d.revenue) || 0);
      maxBook = Math.max(maxBook, Number(d.bookings) || 0);
    });
    maxRev = maxRev > 0 ? maxRev * 1.15 : 1;
    maxBook = maxBook > 0 ? maxBook * 1.15 : 1;

    function x(i) { return pad.left + (i / Math.max(series.length - 1, 1)) * iw; }
    function yRev(v) { return pad.top + ih - (v / maxRev) * ih; }
    function yBook(v) { return pad.top + ih - (v / maxBook) * ih; }

    var gridLines = 4;
    var grid = '';
    for (var g = 0; g <= gridLines; g++) {
      var gv = (maxRev / gridLines) * g;
      var yy = yRev(gv);
      grid += '<line x1="' + pad.left + '" y1="' + yy + '" x2="' + (W - pad.right) + '" y2="' + yy + '" class="an-grid"/>';
      grid += '<text x="' + (pad.left - 10) + '" y="' + (yy + 4) + '" text-anchor="end" class="an-axis">' + esc(Math.round(gv)) + '</text>';
      var bv = (maxBook / gridLines) * g;
      grid += '<text x="' + (W - pad.right + 10) + '" y="' + (yy + 4) + '" text-anchor="start" class="an-axis an-axis-right">' + esc(Math.round(bv)) + '</text>';
    }

    var labels = '';
    var every = series.length > 14 ? Math.ceil(series.length / 8) : (series.length > 7 ? 2 : 1);
    series.forEach(function (d, i) {
      if (i % every === 0 || i === series.length - 1) {
        labels += '<text x="' + x(i) + '" y="' + (H - 10) + '" text-anchor="middle" class="an-axis">' + esc(d.label || '') + '</text>';
      }
    });

    var ptsRev = series.map(function (d, i) { return x(i) + ',' + yRev(Number(d.revenue) || 0); }).join(' ');
    var ptsBook = series.map(function (d, i) { return x(i) + ',' + yBook(Number(d.bookings) || 0); }).join(' ');
    var areaPts = ptsRev + ' ' + x(series.length - 1) + ',' + (pad.top + ih) + ' ' + x(0) + ',' + (pad.top + ih);

    var circles = '';
    series.forEach(function (d, i) {
      circles += '<circle cx="' + x(i) + '" cy="' + yRev(Number(d.revenue) || 0) + '" r="3.5" class="an-point an-point-rev" data-i="' + i + '"/>';
      circles += '<circle cx="' + x(i) + '" cy="' + yBook(Number(d.bookings) || 0) + '" r="3" class="an-point an-point-book" data-i="' + i + '"/>';
    });

    var svg = '' +
      '<svg viewBox="0 0 ' + W + ' ' + H + '" class="analytics-svg" role="presentation" aria-hidden="true">' +
        '<defs>' +
          '<linearGradient id="an-rev-grad" x1="0" y1="0" x2="0" y2="1">' +
            '<stop offset="0%" stop-color="var(--an-revenue)" stop-opacity="0.35"/>' +
            '<stop offset="100%" stop-color="var(--an-revenue)" stop-opacity="0"/>' +
          '</linearGradient>' +
        '</defs>' +
        '<g>' + grid + labels + '</g>' +
        '<polygon points="' + areaPts + '" fill="url(#an-rev-grad)" class="an-area" />' +
        '<polyline points="' + ptsRev + '" class="an-line an-line-rev" fill="none"/>' +
        '<polyline points="' + ptsBook + '" class="an-line an-line-book" fill="none"/>' +
        '<g class="an-points">' + circles + '</g>' +
        '<line id="an-crosshair" x1="0" y1="' + pad.top + '" x2="0" y2="' + (pad.top + ih) + '" class="an-crosshair" />' +
        '<rect x="' + pad.left + '" y="' + pad.top + '" width="' + iw + '" height="' + ih + '" fill="transparent" class="an-hover-zone"/>' +
      '</svg>';

    wrap.innerHTML = svg + '<div class="analytics-chart-tooltip" id="analytics-chart-tooltip" aria-hidden="true"></div>';

    var tooltip = wrap.querySelector('#analytics-chart-tooltip');
    var crosshair = wrap.querySelector('#an-crosshair');
    var hoverZone = wrap.querySelector('.an-hover-zone');
    var svgEl = wrap.querySelector('svg');

    function showTip(i, clientX, clientY) {
      i = Math.max(0, Math.min(series.length - 1, i));
      var d = series[i];
      var xx = x(i);
      crosshair.setAttribute('x1', xx);
      crosshair.setAttribute('x2', xx);
      crosshair.style.opacity = '1';
      tooltip.innerHTML = '<div class="an-tip-date">' + esc(d.label || d.date || '') + '</div>' +
        '<div class="an-tip-row"><span class="analytics-dot revenue"></span>Revenus: <strong>' + esc(fmtMoney(d.revenue)) + '</strong></div>' +
        '<div class="an-tip-row"><span class="analytics-dot bookings"></span>Réservations: <strong>' + esc(fmtInt(d.bookings)) + '</strong></div>';
      tooltip.classList.add('visible');
      var rect = wrap.getBoundingClientRect();
      var left = clientX - rect.left + 14;
      var top = clientY - rect.top - 10;
      if (left + 180 > rect.width) left = clientX - rect.left - 190;
      if (top < 0) top = 0;
      tooltip.style.left = left + 'px';
      tooltip.style.top = top + 'px';
    }

    function hideTip() {
      tooltip.classList.remove('visible');
      crosshair.style.opacity = '0';
    }

    function onMove(evt) {
      var pt = evt.touches ? evt.touches[0] : evt;
      var rect = svgEl.getBoundingClientRect();
      var px = pt.clientX - rect.left;
      var ratio = px / rect.width;
      var svgX = ratio * W;
      var rel = (svgX - pad.left) / iw;
      var idx = Math.round(rel * (series.length - 1));
      if (idx < 0 || idx >= series.length) { hideTip(); return; }
      showTip(idx, pt.clientX, pt.clientY);
    }

    hoverZone.addEventListener('mousemove', onMove);
    hoverZone.addEventListener('touchmove', onMove, { passive: true });
    hoverZone.addEventListener('mouseleave', hideTip);
    hoverZone.addEventListener('touchend', hideTip);

    if (!reduceMotion) {
      var lines = wrap.querySelectorAll('.an-line');
      lines.forEach(function (line) {
        var len = line.getTotalLength ? line.getTotalLength() : 800;
        line.style.strokeDasharray = len;
        line.style.strokeDashoffset = len;
        line.getBoundingClientRect();
        line.style.transition = 'stroke-dashoffset 900ms ease';
        line.style.strokeDashoffset = '0';
      });
      var area = wrap.querySelector('.an-area');
      if (area) { area.style.opacity = '0'; area.style.transition = 'opacity 700ms ease 250ms'; requestAnimationFrame(function(){ area.style.opacity = '1'; }); }
    }
  }

  // Donut
  function drawDonut() {
    var wrap = document.getElementById('analytics-status-donut');
    var legend = document.getElementById('analytics-status-legend');
    if (!wrap) return;
    var total = 0;
    statuses.forEach(function (s) { total += Number(s.count) || 0; });
    var size = 220, cx = 110, cy = 110, r = 72, sw = 26;
    var circ = 2 * Math.PI * r;

    if (total <= 0) {
      wrap.innerHTML = '<div class="table-empty">Aucun billet sur la période.</div>';
      return;
    }

    var offset = 0;
    var segs = '';
    statuses.forEach(function (s) {
      var val = Number(s.count) || 0;
      var frac = val / total;
      var dash = frac * circ;
      var gap = circ - dash;
      var color = esc(s.color || '#8b7cff');
      segs += '<circle cx="' + cx + '" cy="' + cy + '" r="' + r + '" fill="none" stroke="' + color + '" stroke-width="' + sw + '" ' +
        'stroke-dasharray="' + dash + ' ' + gap + '" stroke-dashoffset="' + (-offset) + '" class="an-donut-seg" data-status="' + esc(s.status || '') + '" data-count="' + val + '"></circle>';
      offset += dash;
    });

    wrap.innerHTML = '<svg viewBox="0 0 ' + size + ' ' + size + '" class="analytics-donut-svg" role="presentation" aria-hidden="true">' +
      '<circle cx="' + cx + '" cy="' + cy + '" r="' + r + '" fill="none" stroke="rgba(255,255,255,0.06)" stroke-width="' + sw + '"></circle>' +
      segs +
      '<text x="' + cx + '" y="' + (cy - 2) + '" text-anchor="middle" class="an-donut-total">' + esc(fmtInt(total)) + '</text>' +
      '<text x="' + cx + '" y="' + (cy + 18) + '" text-anchor="middle" class="an-donut-label">billets</text>' +
      '</svg>';

    if (!reduceMotion) {
      wrap.querySelectorAll('.an-donut-seg').forEach(function (seg) {
        var da = seg.getAttribute('stroke-dasharray');
        seg.setAttribute('stroke-dasharray', '0 ' + circ);
        requestAnimationFrame(function () {
          seg.style.transition = 'stroke-dasharray 800ms ease';
          seg.setAttribute('stroke-dasharray', da);
        });
      });
    }

    if (legend) {
      legend.innerHTML = statuses.map(function (s) {
        var count = Number(s.count) || 0;
        var pct = total > 0 ? Math.round((count / total) * 100) : 0;
        return '<div class="analytics-legend-item">' +
          '<span class="analytics-legend-swatch" style="--swatch:' + esc(s.color || '#8b7cff') + '"></span>' +
          '<span class="analytics-legend-label">' + esc(s.status || '') + '</span>' +
          '<span class="analytics-legend-value">' + esc(fmtInt(count)) + ' <small class="muted">(' + pct + '%)</small></span>' +
        '</div>';
      }).join('');
    }
  }

  // Bars
  function drawBars() {
    var wrap = document.getElementById('analytics-parking-bars');
    if (!wrap) return;
    if (!breakdown.length) {
      wrap.innerHTML = '<div class="table-empty">Aucun parking à afficher.</div>';
      return;
    }
    var maxRev = 0;
    breakdown.forEach(function (b) { maxRev = Math.max(maxRev, Number(b.revenue) || 0); });
    if (maxRev <= 0) maxRev = 1;

    wrap.innerHTML = breakdown.map(function (b) {
      var rev = Number(b.revenue) || 0;
      var bookings = Number(b.bookings) || 0;
      var pct = Math.max(2, (rev / maxRev) * 100);
      var color = esc(b.color || '#38e8d0');
      var occ = Number(b.occupancy) || 0;
      return '<div class="analytics-bar-row">' +
        '<div class="analytics-bar-meta">' +
          '<span class="analytics-bar-name">' + esc(b.name || '') + '</span>' +
          '<span class="analytics-bar-stats"><strong>' + esc(fmtMoney(rev)) + '</strong> <span class="muted">' + esc(fmtInt(bookings)) + ' rés.</span></span>' +
        '</div>' +
        '<div class="analytics-bar-track" aria-hidden="true">' +
          '<span class="analytics-bar-fill" style="--bar-w:' + pct.toFixed(2) + '%;--bar-color:' + color + '"></span>' +
        '</div>' +
        '<div class="analytics-bar-foot muted small">Occupation ' + esc(fmtPct(occ)) + '</div>' +
      '</div>';
    }).join('');

    if (!reduceMotion) {
      wrap.querySelectorAll('.analytics-bar-fill').forEach(function (el) {
        var w = el.style.getPropertyValue('--bar-w');
        el.style.width = '0%';
        requestAnimationFrame(function () {
          el.style.transition = 'width 700ms ease';
          el.style.width = w;
        });
      });
    } else {
      wrap.querySelectorAll('.analytics-bar-fill').forEach(function (el) {
        el.style.width = el.style.getPropertyValue('--bar-w');
      });
    }
  }

  // Heatmap
  function drawHeatmap() {
    var wrap = document.getElementById('analytics-peak-heatmap');
    if (!wrap) return;
    if (!peak.length) {
      wrap.innerHTML = '<div class="table-empty">Aucune donnée d’entrée.</div>';
      return;
    }
    var max = 0;
    peak.forEach(function (p) { max = Math.max(max, Number(p.entries) || 0); });
    wrap.innerHTML = '<div class="analytics-heatmap-grid">' + peak.map(function (p) {
      var entries = Number(p.entries) || 0;
      var intensity = Number(p.intensity) || 0;
      var level = intensity >= 75 ? 4 : intensity >= 50 ? 3 : intensity >= 25 ? 2 : intensity > 0 ? 1 : 0;
      return '<div class="analytics-heat-cell level-' + level + '" tabindex="0" ' +
        'aria-label="' + esc(p.label || '') + ' : ' + esc(fmtInt(entries)) + ' entrées" ' +
        'data-tip="' + esc((p.label || '') + ' — ' + fmtInt(entries) + ' entrée' + (entries > 1 ? 's' : '')) + '">' +
        '<span class="analytics-heat-hour">' + esc(p.label || '') + '</span>' +
        '<span class="analytics-heat-val">' + esc(fmtInt(entries)) + '</span>' +
      '</div>';
    }).join('') + '</div>';

    var tip = document.createElement('div');
    tip.className = 'analytics-heat-tooltip';
    wrap.appendChild(tip);
    wrap.querySelectorAll('.analytics-heat-cell').forEach(function (cell) {
      function show() {
        tip.textContent = cell.getAttribute('data-tip') || '';
        tip.classList.add('visible');
        var r = cell.getBoundingClientRect();
        var wr = wrap.getBoundingClientRect();
        tip.style.left = (r.left - wr.left + r.width / 2) + 'px';
        tip.style.top = (r.top - wr.top - 8) + 'px';
      }
      function hide() { tip.classList.remove('visible'); }
      cell.addEventListener('mouseenter', show);
      cell.addEventListener('mouseleave', hide);
      cell.addEventListener('focus', show);
      cell.addEventListener('blur', hide);
    });
  }

  animateCounters();
  drawRevenueChart();
  drawDonut();
  drawBars();
  drawHeatmap();
})();
