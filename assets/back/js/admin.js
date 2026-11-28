/* ============================================================
   admin.js — back office.
   - Sur les pages PHP : active le lien courant dans la sidebar.
   - Sur l'ancienne page statique (admin.html) : rend les onglets
     et les tableaux de démonstration (données localStorage).
   ============================================================ */
(function () {
  'use strict';

  function esc(v) {
    return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function storeGet(key, fallback) {
    try {
      var raw = localStorage.getItem('smartpark:' + key);
      return raw ? JSON.parse(raw) : fallback;
    } catch (e) { return fallback; }
  }
  function dt(n) { return Number(n).toFixed(2) + ' DT'; }
  function html(id, content) {
    var el = document.getElementById(id);
    if (el) el.innerHTML = content;
  }

  document.addEventListener('DOMContentLoaded', function () {
    /* Pages PHP : surligner la route active (comparaison exacte). */
    function routeOf(href) {
      var m = String(href).match(/[?&]page=([^&]+)/);
      return m ? decodeURIComponent(m[1]) : '';
    }
    var current = routeOf(window.location.search) || 'admin';
    var links = document.querySelectorAll('.admin-link[href]');
    links.forEach(function (a) {
      if (routeOf(a.getAttribute('href')) === current) a.classList.add('active');
    });
    if (!document.querySelector('.admin-link.active') && current.indexOf('admin/users') === 0) {
      links.forEach(function (a) {
        if (routeOf(a.getAttribute('href')) === 'admin/users') a.classList.add('active');
      });
    }

    /* Menu latéral sur petit écran. */
    var toggle = document.getElementById('menu-toggle');
    var overlay = document.getElementById('sidebar-overlay');
    function closeNav() { document.body.classList.remove('nav-open'); }
    if (toggle) {
      toggle.addEventListener('click', function () { document.body.classList.toggle('nav-open'); });
    }
    if (overlay) overlay.addEventListener('click', closeNav);
    links.forEach(function (a) { a.addEventListener('click', closeNav); });

    /* Ancienne page statique uniquement. */
    if (!document.getElementById('tab-dashboard')) return;

    var tabs = [
      { id: 'dashboard', label: '📊 Vue d’ensemble', title: 'Vue d’ensemble' },
      { id: 'parkings', label: '🅿️ Parkings', title: 'Parkings' },
      { id: 'reservations', label: '🧾 Réservations', title: 'Réservations' },
      { id: 'abonnements', label: '👤 Abonnements', title: 'Module Abonnement' },
      { id: 'services', label: '🔧 Services', title: 'Module Services' },
      { id: 'reclamations', label: '💬 Réclamations', title: 'Réclamations' }
    ];

    html('admin-nav', tabs.map(function (t, i) {
      return '<button class="admin-link ' + (i === 0 ? 'active' : '') + '" data-tab="' + t.id + '">' + t.label + '</button>';
    }).join(''));

    function showTab(id) {
      tabs.forEach(function (t) {
        var panel = document.getElementById('tab-' + t.id);
        if (panel) panel.classList.toggle('hidden', t.id !== id);
      });
      document.querySelectorAll('[data-tab]').forEach(function (b) {
        b.classList.toggle('active', b.getAttribute('data-tab') === id);
      });
      var found = tabs.filter(function (t) { return t.id === id; })[0];
      if (found) html('page-title', found.title);
    }
    document.querySelectorAll('[data-tab]').forEach(function (b) {
      b.addEventListener('click', function () { showTab(b.getAttribute('data-tab')); });
    });

    var kpis = [
      ['Utilisateurs', '3', '#38e8d0'], ['Réservations', '128', '#c6f24e'],
      ['Revenu du jour', '2 480 DT', '#8b7cff'], ['Taux d’occupation', '72 %', '#ffb84d']
    ];
    html('kpis', kpis.map(function (k) {
      return '<div class="card"><span class="badge">' + esc(k[0]) + '</span>' +
        '<div class="price mt16" style="color:' + k[2] + '">' + esc(k[1]) + '</div></div>';
    }).join(''));

    var days = ['Ven', 'Sam', 'Dim', 'Lun', 'Mar', 'Mer', 'Jeu'];
    var values = [42, 61, 38, 55, 70, 64, 82];
    html('chart', values.map(function (v, i) {
      return '<div class="chart-col"><div class="chart-bar" style="height:' + v + '%"></div><span>' + days[i] + '</span></div>';
    }).join(''));

    var bookings = storeGet('reservations', []);
    html('recent', bookings.slice(0, 4).map(function (r) {
      return '<div class="hist-row"><div><strong>' + esc(r.id) + '</strong>' +
        '<p class="tiny muted">' + esc(r.parking) + ' · ' + esc(r.date) + '</p></div></div>';
    }).join('') || '<p class="muted">Aucune réservation enregistrée.</p>');

    html('bookings-table', '<thead><tr><th>Réf.</th><th>Parking</th><th>Date</th><th>Statut</th></tr></thead><tbody>' +
      bookings.map(function (r) {
        return '<tr><td>' + esc(r.id) + '</td><td>' + esc(r.parking) + '</td><td>' + esc(r.date) + '</td><td>' + esc(r.status) + '</td></tr>';
      }).join('') + '</tbody>');

    html('parkings-table', '<thead><tr><th>Parking</th><th>Adresse</th><th>Tarif</th></tr></thead><tbody>' +
      '<tr><td>Lafayette</td><td>Centre Tunis</td><td>' + dt(5) + '</td></tr>' +
      '<tr><td>Marsa</td><td>Marsa, Tunis</td><td>' + dt(4) + '</td></tr></tbody>');

    html('plans-table', '<thead><tr><th>Plan</th><th>Tarif</th></tr></thead><tbody>' +
      '<tr><td>Mensuel</td><td>' + dt(60) + '</td></tr><tr><td>Trimestriel</td><td>' + dt(150) + '</td></tr></tbody>');

    var orders = storeGet('serviceOrders', []);
    html('orders-table', '<thead><tr><th>Réf.</th><th>Service</th><th>Montant</th></tr></thead><tbody>' +
      orders.map(function (o) {
        return '<tr><td>' + esc(o.id) + '</td><td>' + esc(o.service) + '</td><td>' + dt(o.amount) + '</td></tr>';
      }).join('') + '</tbody>');

    var complaints = storeGet('complaints', []);
    html('complaints-table', '<thead><tr><th>Réf.</th><th>Sujet</th><th>Priorité</th></tr></thead><tbody>' +
      complaints.map(function (c) {
        return '<tr><td>' + esc(c.id) + '</td><td>' + esc(c.subject) + '</td><td>' + esc(c.priority) + '</td></tr>';
      }).join('') + '</tbody>');
  });
})();
