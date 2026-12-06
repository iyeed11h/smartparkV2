/* ============================================================
   agent.js — console Agent : validation QR, temps réel, caméra
   ============================================================ */
(function () {
  'use strict';

  var root = document.getElementById('agent-root');
  if (!root) return;

  var feedUrl = root.getAttribute('data-feed-url');
  var validateUrl = root.getAttribute('data-validate-url');
  var csrf = root.getAttribute('data-csrf') || '';
  var input = document.getElementById('ticket-code');
  var form = document.getElementById('agent-form');
  var result = document.getElementById('agent-result');
  var parkedList = document.getElementById('parked-list');
  var parkedCount = document.getElementById('parked-count');
  var recentBody = document.getElementById('recent-body');
  var clock = document.getElementById('agent-clock');
  var busy = false;

  function escapeHtml(value) {
    if (typeof window.esc === 'function') return window.esc(value);
    return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function money(n) {
    return Number(n || 0).toFixed(3).replace('.', ',') + ' DT';
  }

  function toast(message) {
    if (typeof window.toast === 'function') window.toast(message);
  }

  function beep(ok) {
    try {
      var Ctx = window.AudioContext || window.webkitAudioContext;
      if (!Ctx) return;
      var ctx = new Ctx();
      var osc = ctx.createOscillator();
      var gain = ctx.createGain();
      osc.type = 'sine';
      osc.frequency.value = ok ? 880 : 220;
      gain.gain.setValueAtTime(0.06, ctx.currentTime);
      gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.22);
      osc.connect(gain);
      gain.connect(ctx.destination);
      osc.start();
      osc.stop(ctx.currentTime + 0.23);
    } catch (e) { /* silencieux */ }
  }

  function post(url, values) {
    var body = new FormData();
    Object.keys(values).forEach(function (key) { body.append(key, values[key]); });
    body.append('csrf_token', csrf);
    return fetch(url, {
      method: 'POST',
      body: body,
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(function (response) {
      return response.text().then(function (text) {
        try { return JSON.parse(text); } catch (e) { return { ok: false, message: 'Réponse invalide du serveur.' }; }
      });
    });
  }

  function getJSON(url) {
    return fetch(url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (response) { return response.json(); });
  }

  /* ------------------------------ affichage ------------------------------ */

  function setKpis(stats) {
    if (!stats) return;
    Object.keys(stats).forEach(function (key) {
      var node = root.querySelector('[data-kpi="' + key + '"]');
      if (!node) return;
      if (key.indexOf('revenue') === 0) {
        node.textContent = money(stats[key]);
      } else {
        node.textContent = stats[key];
      }
    });
  }

  function ticketDetails(t) {
    return '' +
      '<div class="result-grid">' +
        '<div><small>Billet</small><strong>' + escapeHtml(t.code) + '</strong></div>' +
        '<div><small>Parking</small><strong>' + escapeHtml(t.parking) + '</strong></div>' +
        '<div><small>Place</small><strong>' + escapeHtml(t.spot) + '</strong></div>' +
        '<div><small>Conducteur</small><strong>' + escapeHtml(t.owner) + '</strong></div>' +
        '<div><small>Date</small><strong>' + escapeHtml(t.date_label) + '</strong></div>' +
        '<div><small>Créneau</small><strong>' + escapeHtml(t.slot) + '</strong></div>' +
        '<div><small>Montant</small><strong>' + escapeHtml(t.amount_label) + '</strong></div>' +
        '<div><small>Entrée</small><strong>' + escapeHtml(t.entry_label || '—') + '</strong></div>' +
      '</div>' +
      '<div class="result-status"><span class="badge ' + escapeHtml(t.status_tone) + '">' + escapeHtml(t.status) + '</span>' +
      (t.elapsed ? '<span class="tiny muted">Stationné depuis ' + escapeHtml(t.elapsed) + '</span>' : '') + '</div>';
  }

  function showResult(data, action) {
    result.classList.remove('hidden', 'ok', 'ko');
    var ok = !!data.ok;
    result.classList.add(ok ? 'ok' : 'ko');
    var actionLabel = action === 'in' ? 'Entrée' : action === 'out' ? 'Sortie' : 'Validation';
    var html = '<div class="result-banner">' +
      '<span class="result-icon">' + (ok ? '✓' : '!') + '</span>' +
      '<div><strong>' + escapeHtml(data.message || (ok ? actionLabel + ' validée.' : 'Validation refusée.')) + '</strong>' +
      '<small>' + escapeHtml(actionLabel) + ' · ' + escapeHtml(data.agent || 'Agent') + ' · ' + new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' }) + '</small></div>' +
      '</div>';
    if (data.ticket) {
      html += ticketDetails(data.ticket);
    }
    result.innerHTML = html;
    beep(ok);
    if (ok && navigator.vibrate) navigator.vibrate(60);
  }

  function renderParked(list) {
    if (!list || !list.length) {
      parkedList.innerHTML = '<div class="empty-mini">Aucun véhicule stationné pour le moment.</div>';
      if (parkedCount) parkedCount.textContent = '0';
      return;
    }
    if (parkedCount) parkedCount.textContent = String(list.length);
    parkedList.innerHTML = list.map(function (t) {
      return '<div class="parked-item" data-code="' + escapeHtml(t.code) + '">' +
        '<div class="parked-main"><span class="parked-code">' + escapeHtml(t.code) + '</span>' +
        '<strong>' + escapeHtml(t.parking) + '</strong>' +
        '<small>Place ' + escapeHtml(t.spot) + ' · ' + escapeHtml(t.owner) + '</small></div>' +
        '<div class="parked-side"><span class="badge mint">' + escapeHtml(t.elapsed) + '</span>' +
        '<button class="btn ghost sm" type="button" data-checkout="' + escapeHtml(t.code) + '">Sortie ↑</button></div></div>';
    }).join('');
  }

  function renderRecent(list) {
    if (!list || !list.length) {
      recentBody.innerHTML = '<tr><td colspan="7" class="muted">Aucune validation enregistrée.</td></tr>';
      return;
    }
    recentBody.innerHTML = list.map(function (t) {
      return '<tr><td><b>' + escapeHtml(t.code) + '</b></td>' +
        '<td>' + escapeHtml(t.parking) + '</td>' +
        '<td>' + escapeHtml(t.spot) + '</td>' +
        '<td>' + escapeHtml(t.owner) + '</td>' +
        '<td>' + escapeHtml(t.entry_label || '—') + '</td>' +
        '<td>' + escapeHtml(t.exit_label || '—') + '</td>' +
        '<td><span class="badge ' + escapeHtml(t.status_tone) + '">' + escapeHtml(t.status) + '</span></td></tr>';
    }).join('');
  }

  function refresh() {
    return getJSON(feedUrl).then(function (data) {
      if (!data || !data.ok) return;
      setKpis(data.stats);
      renderParked(data.parked);
      renderRecent(data.recent);
    }).catch(function () { /* mode silencieux */ });
  }

  /* ------------------------------ validation ------------------------------ */

  function validate(action) {
    if (busy) return;
    var code = input.value.trim();
    if (!code) {
      toast('Saisissez ou scannez un code billet.');
      input.focus();
      return;
    }
    busy = true;
    form.classList.add('loading');
    result.classList.add('hidden');
    post(validateUrl, { code: code, action: action }).then(function (data) {
      showResult(data, action);
      if (data.ok) {
        input.value = '';
        window.setTimeout(refresh, 250);
      }
    }).catch(function () {
      showResult({ ok: false, message: 'Connexion impossible. Vérifiez le réseau.' }, action);
    }).then(function () {
      busy = false;
      form.classList.remove('loading');
      input.focus();
    });
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      validate('auto');
    });
  }

  root.querySelectorAll('[data-action]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      validate(btn.getAttribute('data-action'));
    });
  });

  root.querySelectorAll('[data-demo]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      input.value = btn.getAttribute('data-demo');
      input.focus();
    });
  });

  parkedList.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-checkout]');
    if (!btn) return;
    input.value = btn.getAttribute('data-checkout');
    validate('out');
  });

  var clearBtn = document.getElementById('clear-btn');
  if (clearBtn) clearBtn.addEventListener('click', function () {
    input.value = '';
    result.classList.add('hidden');
    input.focus();
  });

  /* ------------------------------ horloge ------------------------------ */
  function tick() {
    if (!clock) return;
    clock.textContent = new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
  }
  tick();
  window.setInterval(tick, 30000);
  window.setInterval(refresh, 30000);

  /* ------------------------------ caméra ------------------------------ */
  var video = document.getElementById('camera');
  var cameraWrap = document.getElementById('camera-wrap');
  var cameraBtn = document.getElementById('camera-btn');
  var cameraStop = document.getElementById('camera-stop');
  var cameraStatus = document.getElementById('camera-status');
  var stream = null;
  var detector = null;
  var timer = null;

  function stopCamera() {
    if (timer) { clearInterval(timer); timer = null; }
    if (stream) {
      stream.getTracks().forEach(function (track) { track.stop(); });
      stream = null;
    }
    if (cameraWrap) cameraWrap.classList.add('hidden');
    if (cameraBtn) cameraBtn.textContent = '📷 Scanner avec la caméra';
  }

  function detect() {
    if (!detector || !video || video.readyState < 2) return;
    detector.detect(video).then(function (codes) {
      if (!codes || !codes.length) return;
      var raw = String(codes[0].rawValue || '');
      var match = raw.match(/SP-[A-Z0-9]{4,10}/i);
      var code = match ? match[0].toUpperCase() : raw.trim();
      stopCamera();
      input.value = code;
      validate('auto');
    }).catch(function () { /* image suivante */ });
  }

  function startCamera() {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
      toast('Caméra indisponible sur cet appareil.');
      return;
    }
    if (!('BarcodeDetector' in window)) {
      toast('Scan caméra non supporté par ce navigateur. Saisissez le code.');
      return;
    }
    try { detector = new window.BarcodeDetector({ formats: ['qr_code'] }); } catch (e) {
      toast('Scanner QR indisponible. Saisissez le code.');
      return;
    }
    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } }).then(function (s) {
      stream = s;
      video.srcObject = s;
      cameraWrap.classList.remove('hidden');
      if (cameraBtn) cameraBtn.textContent = '📷 Caméra active';
      if (cameraStatus) cameraStatus.textContent = 'Présentez le QR code dans le cadre…';
      return video.play();
    }).then(function () {
      timer = window.setInterval(detect, 650);
    }).catch(function () {
      toast('Impossible d’accéder à la caméra (autorisation refusée ?).');
      stopCamera();
    });
  }

  if (cameraBtn) cameraBtn.addEventListener('click', function () {
    if (stream) { stopCamera(); } else { startCamera(); }
  });
  if (cameraStop) cameraStop.addEventListener('click', stopCamera);
  window.addEventListener('pagehide', stopCamera);
})();
