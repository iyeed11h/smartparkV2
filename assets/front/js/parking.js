/* ============================================================
   parking.js — choix du niveau, de la place et du créneau
   ============================================================ */

const id = query('id') || 'habib-bourguiba';
const parking = PARKINGS.find(function (p) { return p.id === id; }) || PARKINGS[0];
let level = 0;
let selectedSpot = null;
let selectedTime = '14:00';
let selectedDuration = '2 h';

/* en-tête de la page */
document.getElementById('breadcrumb').textContent = parking.short;
document.getElementById('parking-name').textContent = parking.name;
document.getElementById('parking-address').textContent = parking.address + ' · à ' + parking.distance + ' de votre destination';
document.getElementById('sum-name').textContent = parking.name;
document.getElementById('parking-badges').innerHTML =
  (parking.guarded ? '<span class="badge mint">🛡️ Surveillé</span>' : '') +
  (parking.ev ? '<span class="badge violet">⚡ Borne de recharge</span>' : '') +
  (parking.open24 ? '<span class="badge">24h/24</span>' : '');

/* les 3 niveaux */
document.getElementById('levels').innerHTML = ['Niveau 0', 'Niveau 1', 'Niveau 2'].map(function (l, i) {
  return '<button class="chip ' + (i === 0 ? 'active' : '') + '" data-level="' + i + '">' + l + '</button>';
}).join('');

document.querySelectorAll('#levels .chip').forEach(function (btn) {
  btn.addEventListener('click', function () {
    level = Number(btn.getAttribute('data-level'));
    selectedSpot = null;
    document.querySelectorAll('#levels .chip').forEach(function (b) { b.classList.remove('active'); });
    btn.classList.add('active');
    drawSpots();
    updateSummary();
  });
});

/* les heures et durées */
document.getElementById('time-slots').innerHTML = SLOTS.map(function (t) {
  return '<button class="chip ' + (t === selectedTime ? 'active' : '') + '" data-time="' + t + '">' + t + '</button>';
}).join('');
document.querySelectorAll('#time-slots .chip').forEach(function (btn) {
  btn.addEventListener('click', function () {
    selectedTime = btn.getAttribute('data-time');
    document.querySelectorAll('#time-slots .chip').forEach(function (b) { b.classList.remove('active'); });
    btn.classList.add('active');
    updateSummary();
  });
});

document.getElementById('durations').innerHTML = DURATIONS.map(function (d) {
  return '<button class="chip ' + (d === selectedDuration ? 'active' : '') + '" data-duration="' + d + '">' + d + '</button>';
}).join('');
document.querySelectorAll('#durations .chip').forEach(function (btn) {
  btn.addEventListener('click', function () {
    selectedDuration = btn.getAttribute('data-duration');
    document.querySelectorAll('#durations .chip').forEach(function (b) { b.classList.remove('active'); });
    btn.classList.add('active');
    updateSummary();
  });
});

/* dessiner les 40 places dans les deux vues */
function drawSpots() {
  const spots = makeSpots(parking.free + level * 7);
  const html = spots.map(function (s) {
    const state = s.free ? 'free' : 'used';
    return '<button class="spot ' + state + '" data-spot="' + s.id + '">' + s.id + '</button>';
  }).join('');
  document.getElementById('plane').innerHTML = html;
  document.getElementById('plane2d').innerHTML = html;
  document.getElementById('free-count').textContent = spots.filter(function (s) { return s.free; }).length + ' places disponibles sur ce niveau';

  document.querySelectorAll('.spot.free').forEach(function (btn) {
    btn.addEventListener('click', function () {
      selectedSpot = btn.getAttribute('data-spot');
      document.querySelectorAll('.spot').forEach(function (b) { b.classList.remove('sel'); });
      /* il y a deux vues, on sélectionne les deux boutons qui ont le même id */
      document.querySelectorAll('.spot[data-spot="' + selectedSpot + '"]').forEach(function (b) { b.classList.add('sel'); });
      const txt = document.getElementById('selected-text');
      txt.textContent = '✓ Place ' + selectedSpot + ' sélectionnée · Niveau ' + level;
      txt.classList.remove('hidden');
      updateSummary();
    });
  });
}

/* bascule 3D / grille */
document.getElementById('view3d').addEventListener('click', function () {
  document.getElementById('map3d').classList.remove('hidden');
  document.getElementById('map2d').classList.add('hidden');
});
document.getElementById('view2d').addEventListener('click', function () {
  document.getElementById('map3d').classList.add('hidden');
  document.getElementById('map2d').classList.remove('hidden');
});

/* calcul du prix et mise à jour du récapitulatif */
function hoursCount() {
  return selectedDuration === 'Journée' ? 10 : parseInt(selectedDuration, 10);
}

const dateSelect = document.getElementById('date');

function selectedDateLabel() {
  const option = dateSelect.options[dateSelect.selectedIndex];
  return option ? option.textContent : dateSelect.value;
}

function updateSummary() {
  const hours = hoursCount();
  const end = String((parseInt(selectedTime, 10) + hours) % 24).padStart(2, '0') + ':00';
  const price = parking.price * hours + 0.5;

  document.getElementById('sum-spot').textContent = selectedSpot ? 'Place ' + selectedSpot + ' · Niveau ' + level : 'Choisissez votre place';
  document.getElementById('sum-date').textContent = selectedDateLabel();
  document.getElementById('sum-slot').textContent = selectedTime + ' – ' + end;
  document.getElementById('sum-duration').textContent = selectedDuration;
  document.getElementById('sum-price').textContent = dt(parking.price * hours);
  document.getElementById('sum-total').textContent = dt(price);
  document.getElementById('continue').disabled = !selectedSpot;
}

document.getElementById('date').addEventListener('change', updateSummary);

/* passage à la page de paiement avec les infos dans l'URL */
document.getElementById('continue').addEventListener('click', function () {
  const params = new URLSearchParams({
    parking: parking.id,
    spot: selectedSpot,
    level: level,
    date: selectedDateLabel(),
    date_iso: dateSelect.value,
    slot: selectedTime,
    duration: selectedDuration,
    hours: hoursCount()
  });
  window.location.href = '?page=paiement&' + params.toString();
});

drawSpots();
updateSummary();
