/* ============================================================
   reservations.js — liste, filtres et annulation
   ============================================================ */

const TABS = ['Toutes', 'À venir', 'Terminées', 'Annulées'];
let activeTab = 'Toutes';

function allBookings() {
  return storeGet('reservations', RESERVATIONS_SEED);
}

document.getElementById('tabs').innerHTML = TABS.map(function (t) {
  return '<button class="chip ' + (t === 'Toutes' ? 'active' : '') + '" data-tab="' + t + '">' + t + '</button>';
}).join('');

function belongs(r, tab) {
  if (tab === 'Toutes') return true;
  if (tab === 'À venir') return ['Confirmée', 'En attente', 'En cours'].indexOf(r.status) !== -1;
  if (tab === 'Terminées') return r.status === 'Terminée';
  return r.status === 'Annulée';
}

function badge(status) {
  const tone = status === 'Confirmée' ? 'mint' : status === 'Annulée' ? 'red' : status === 'Terminée' ? 'blue' : 'orange';
  return '<span class="badge ' + tone + '">' + status + '</span>';
}

function draw() {
  const list = allBookings().filter(function (r) { return belongs(r, activeTab); });
  document.getElementById('list').innerHTML = list.length ? list.map(function (r) {
    const canCancel = ['Confirmée', 'En attente'].indexOf(r.status) !== -1;
    return '<div class="card reveal">' +
      '<div class="flex between center wrap gap24">' +
        '<div class="flex gap16"><div class="panel" style="width:46px;height:46px;display:grid;place-items:center;font-size:20px">🧾</div>' +
        '<div><div class="flex center gap12 wrap"><h4>' + r.id + '</h4>' + badge(r.status) + '<span class="badge">Payée en ligne</span></div>' +
        '<h3 class="mt8" style="font-size:18px">' + r.parking + '</h3>' +
        '<p class="muted small mt8">📍 Place ' + r.spot + ' · 📅 ' + r.date + ' · 🕒 ' + r.slot + '</p></div></div>' +
        '<div style="text-align:right"><div class="price">' + dt(r.amount) + '</div><p class="tiny muted mt8">Total payé</p></div>' +
      '</div><div class="divider"></div><div class="flex gap8 wrap">' +
        '<button class="btn outline sm" data-action="map" data-id="' + r.id + '">🗺️ Itinéraire</button>' +
        '<button class="btn ghost sm" data-action="bill" data-id="' + r.id + '">⬇ Facture</button>' +
        (canCancel ? '<a class="btn ghost sm" href="index.php?page=legacy/parking?id=lafayette">Modifier</a>' +
          '<button class="btn danger sm" data-action="cancel" data-id="' + r.id + '">Annuler</button>' : '') +
      '</div></div>';
  }).join('') : '<div class="card text-center muted">Aucune réservation dans cet onglet.</div>';
  setupReveal();
  bindButtons();
}

function bindButtons() {
  document.querySelectorAll('#list [data-action]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const id = btn.getAttribute('data-id');
      const action = btn.getAttribute('data-action');
      if (action === 'cancel') {
        const list = allBookings().map(function (r) {
          return r.id === id ? Object.assign({}, r, { status: 'Annulée', payment: 'Remboursé' }) : r;
        });
        storeSet('reservations', list);
        toast('Réservation annulée — remboursement en cours.');
      } else if (action === 'map') {
        toast('Itinéraire ouvert pour la réservation ' + id);
      } else {
        toast('Facture ' + id + ' téléchargée');
      }
      draw();
    });
  });
}

document.querySelectorAll('#tabs .chip').forEach(function (btn) {
  btn.addEventListener('click', function () {
    activeTab = btn.getAttribute('data-tab');
    document.querySelectorAll('#tabs .chip').forEach(function (b) { b.classList.remove('active'); });
    btn.classList.add('active');
    draw();
  });
});

draw();
