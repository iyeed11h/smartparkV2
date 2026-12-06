/* ============================================================
   tickets.js — billets QR : rendu, modale, téléchargement, impression
   ============================================================ */
(function () {
  'use strict';

  function byCode(code) {
    var list = window.SMARTPARK_TICKETS || [];
    for (var i = 0; i < list.length; i++) {
      if (String(list[i].code).toUpperCase() === String(code).toUpperCase()) return list[i];
    }
    return null;
  }

  function esc(value) {
    if (typeof window.esc === 'function') return window.esc(value);
    return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function payload(code) {
    return 'SMARTPARK:TICKET:' + String(code || '').toUpperCase();
  }

  /** Dessine un QR dans un conteneur. Repli visuel si la librairie manque. */
  function renderQR(container, code, size) {
    if (!container) return;
    var px = size || 168;
    container.innerHTML = '';
    container.classList.add('qr-box');
    if (window.QRCode) {
      try {
        new window.QRCode(container, {
          text: payload(code),
          width: px,
          height: px,
          colorDark: '#07101d',
          colorLight: '#ffffff',
          correctLevel: window.QRCode.CorrectLevel.H
        });
        return;
      } catch (e) { /* repli */ }
    }
    var canvas = document.createElement('canvas');
    canvas.width = px;
    canvas.height = px;
    var ctx = canvas.getContext('2d');
    ctx.fillStyle = '#fff';
    ctx.fillRect(0, 0, px, px);
    ctx.fillStyle = '#07101d';
    var cells = 21;
    var cell = px / cells;
    var seed = 7;
    function rnd() { seed = (seed * 9301 + 49297) % 233280; return seed / 233280; }
    for (var y = 0; y < cells; y++) {
      for (var x = 0; x < cells; x++) {
        if (rnd() > 0.52) ctx.fillRect(x * cell, y * cell, cell, cell);
      }
    }
    function finder(fx, fy) {
      ctx.fillStyle = '#fff'; ctx.fillRect(fx * cell - cell, fy * cell - cell, cell * 8, cell * 8);
      ctx.fillStyle = '#07101d'; ctx.fillRect(fx * cell, fy * cell, cell * 5, cell * 5);
      ctx.fillStyle = '#fff'; ctx.fillRect((fx + 1) * cell, (fy + 1) * cell, cell * 3, cell * 3);
      ctx.fillStyle = '#07101d'; ctx.fillRect((fx + 1.6) * cell, (fy + 1.6) * cell, cell * 1.8, cell * 1.8);
    }
    finder(1, 1); finder(cells - 6, 1); finder(1, cells - 6);
    container.appendChild(canvas);
  }

  function detailRows(t) {
    if (!t) return '';
    return '' +
      '<div class="ticket-detail"><small>Parking</small><strong>' + esc(t.parking) + '</strong></div>' +
      '<div class="ticket-detail"><small>Place</small><strong>' + esc(t.spot) + '</strong></div>' +
      '<div class="ticket-detail"><small>Date</small><strong>' + esc(t.date_label || t.date) + '</strong></div>' +
      '<div class="ticket-detail"><small>Créneau</small><strong>' + esc(t.slot) + '</strong></div>' +
      '<div class="ticket-detail"><small>Montant</small><strong>' + esc(t.amount_label) + '</strong></div>' +
      '<div class="ticket-detail"><small>Statut</small><strong><span class="badge ' + esc(t.status_tone || 'mint') + '">' + esc(t.status) + '</span></strong></div>';
  }

  function ensureModal() {
    var modal = document.getElementById('ticket-modal');
    if (modal) return modal;
    modal = document.createElement('div');
    modal.id = 'ticket-modal';
    modal.className = 'ticket-modal';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.setAttribute('aria-label', 'Billet SmartPark');
    modal.innerHTML = '<div class="ticket-modal-backdrop" data-ticket-close></div>' +
      '<div class="ticket-modal-card" role="document">' +
        '<button class="ticket-modal-close" type="button" data-ticket-close aria-label="Fermer">×</button>' +
        '<div class="ticket-modal-head"><span class="badge mint">Billet QR</span><h3 id="ticket-modal-title">Votre billet</h3><p class="muted small">Présentez ce code à l’entrée du parking.</p></div>' +
        '<div class="ticket-modal-body"><div id="ticket-modal-qr" class="qr-box"></div><div class="ticket-modal-info" id="ticket-modal-info"></div></div>' +
        '<div class="ticket-modal-actions">' +
          '<button class="btn sm" type="button" data-ticket-download>⬇ Télécharger PNG</button>' +
          '<button class="btn outline sm" type="button" data-ticket-print>🖨 Imprimer</button>' +
          '<button class="btn ghost sm" type="button" data-ticket-close>Fermer</button>' +
        '</div>' +
      '</div>';
    document.body.appendChild(modal);
    modal.addEventListener('click', function (e) {
      if (e.target.closest('[data-ticket-close]')) close();
      if (e.target.closest('[data-ticket-download]')) download();
      if (e.target.closest('[data-ticket-print]')) print();
    });
    return modal;
  }

  var current = null;

  function open(code) {
    var ticket = byCode(code) || { code: code, status: 'Réservé', status_tone: 'violet' };
    current = ticket;
    var modal = ensureModal();
    document.getElementById('ticket-modal-title').textContent = 'Billet ' + ticket.code;
    document.getElementById('ticket-modal-info').innerHTML = detailRows(ticket) +
      '<div class="ticket-code-line">Code : <b>' + esc(ticket.code) + '</b></div>';
    renderQR(document.getElementById('ticket-modal-qr'), ticket.code, 180);
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
    var closeBtn = modal.querySelector('.ticket-modal-close');
    if (closeBtn) closeBtn.focus();
  }

  function close() {
    var modal = document.getElementById('ticket-modal');
    if (modal) modal.classList.remove('open');
    document.body.style.overflow = '';
  }

  function qrImage() {
    var modal = document.getElementById('ticket-modal');
    if (!modal) return '';
    var canvas = modal.querySelector('#ticket-modal-qr canvas');
    if (canvas) return canvas.toDataURL('image/png');
    var img = modal.querySelector('#ticket-modal-qr img');
    return img ? img.src : '';
  }

  function download() {
    var src = qrImage();
    if (!src || !current) return;
    var a = document.createElement('a');
    a.href = src;
    a.download = 'smartpark-billet-' + current.code + '.png';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    if (typeof window.toast === 'function') window.toast('QR code téléchargé.');
  }

  function print() {
    if (!current) return;
    var img = qrImage();
    var t = current;
    var w = window.open('', '_blank', 'width=520,height=720');
    if (!w) return;
    w.document.write('<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Billet ' + esc(t.code) + '</title>' +
      '<style>body{font-family:system-ui,Arial,sans-serif;color:#0b1220;padding:28px;text-align:center}h1{font-size:20px;margin:0 0 4px}p{color:#60708a;font-size:12px;margin:4px 0 18px}img{width:220px;height:220px;image-rendering:pixelated;border:1px solid #dbe4f2;border-radius:12px;padding:8px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;text-align:left;margin:20px 0;font-size:12px}.grid small{display:block;color:#7b8aa3;text-transform:uppercase;font-size:9px;letter-spacing:.08em}.grid b{display:block;margin-top:2px}.code{font-family:ui-monospace,Consolas,monospace;letter-spacing:.16em;font-size:16px;margin-top:12px}</style></head><body>' +
      '<h1>SmartPark — Billet de stationnement</h1><p>Présentez ce QR code à l’entrée et à la sortie.</p>' +
      (img ? '<img src="' + img + '" alt="QR ' + esc(t.code) + '">' : '') +
      '<div class="code">' + esc(t.code) + '</div>' +
      '<div class="grid">' +
        '<div><small>Parking</small><b>' + esc(t.parking) + '</b></div>' +
        '<div><small>Place</small><b>' + esc(t.spot) + '</b></div>' +
        '<div><small>Date</small><b>' + esc(t.date_label || t.date) + '</b></div>' +
        '<div><small>Créneau</small><b>' + esc(t.slot) + '</b></div>' +
        '<div><small>Montant</small><b>' + esc(t.amount_label) + '</b></div>' +
        '<div><small>Statut</small><b>' + esc(t.status) + '</b></div>' +
      '</div><script>window.onload=function(){window.print();}<\/script></body></html>');
    w.document.close();
  }

  /** Affiche un billet fraîchement créé dans la page de paiement. */
  function show(ticket) {
    if (!ticket) return;
    window.SMARTPARK_TICKETS = (window.SMARTPARK_TICKETS || []).filter(function (t) { return t.code !== ticket.code; });
    window.SMARTPARK_TICKETS.unshift(ticket);
    var fields = {
      code: ticket.code,
      parking: ticket.parking,
      spot: ticket.spot,
      date: ticket.date_label || ticket.date,
      slot: ticket.slot,
      amount: ticket.amount_label,
      status: ticket.status
    };
    Object.keys(fields).forEach(function (key) {
      document.querySelectorAll('[data-ticket-field="' + key + '"]').forEach(function (node) {
        node.textContent = fields[key];
      });
    });
    renderQR(document.getElementById('ticket-qr'), ticket.code, 150);
    var chip = document.getElementById('ticket-status');
    if (chip) {
      chip.textContent = ticket.status;
      chip.className = 'badge ' + (ticket.status_tone || 'mint');
    }
    document.querySelectorAll('[data-ticket-qr]').forEach(function (node) {
      node.setAttribute('data-ticket-qr', ticket.code);
    });
  }

  document.addEventListener('click', function (e) {
    var trigger = e.target.closest('[data-ticket-qr]');
    if (trigger) {
      e.preventDefault();
      open(trigger.getAttribute('data-ticket-qr'));
    }
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') close();
  });

  window.SmartParkTickets = { open: open, close: close, renderQR: renderQR, show: show, download: download, print: print };
  window.spOpenTicket = open;
})();
