/* ============================================================
   payment.js — paiement simulé + enregistrement de la réservation
   ============================================================ */

/* on relit les infos envoyées par index.php?page=parking dans l'URL */
const pid = query('parking') || 'lafayette';
const chosen = PARKINGS.find(function (p) { return p.id === pid; }) || PARKINGS[1];
const spot = query('spot') || 'B04';
const level = query('level') || '0';
const date = query('date') || 'Aujourd’hui';
const now = new Date();
const dateIso = query('date_iso') || [
  now.getFullYear(),
  String(now.getMonth() + 1).padStart(2, '0'),
  String(now.getDate()).padStart(2, '0')
].join('-');
const time = query('slot') || '14:00';
const duration = query('duration') || '2 h';
const hours = Number(query('hours')) || 2;
const end = String((parseInt(time, 10) + hours) % 24).padStart(2, '0') + ':00';
const total = chosen.price * hours + 0.5;

document.getElementById('r-name').textContent = chosen.name;
document.getElementById('r-spot').textContent = 'Place ' + spot + ' · Niveau ' + level;
document.getElementById('r-date').textContent = date;
document.getElementById('r-slot').textContent = time + ' – ' + end;
document.getElementById('r-price').textContent = dt(chosen.price * hours);
document.getElementById('r-total').textContent = dt(total);
document.getElementById('pay-amount').textContent = dt(total);

/* les 3 moyens de paiement */
const METHODS = [
  { id: 'card', label: '💳 Carte bancaire' },
  { id: 'edinar', label: '🎫 Carte e-DINAR' },
  { id: 'wallet', label: '📱 Portefeuille mobile' },
];
document.getElementById('methods').innerHTML = METHODS.map(function (m, i) {
  return '<button class="card ' + (i === 0 ? '' : '') + '" data-method="' + m.id + '" style="padding:14px;font-size:13px;font-weight:700">' + m.label + '</button>';
}).join('');

let method = 'card';
document.querySelectorAll('#methods [data-method]').forEach(function (btn) {
  btn.addEventListener('click', function () {
    method = btn.getAttribute('data-method');
    document.querySelectorAll('#methods [data-method]').forEach(function (b) { b.style.borderColor = 'var(--line)'; });
    btn.style.borderColor = 'var(--mint)';
    document.getElementById('card-fields').classList.toggle('hidden', method !== 'card');
    document.getElementById('other-fields').classList.toggle('hidden', method === 'card');
    checkForm();
  });
});

/* validation simple du formulaire */
['holder', 'number', 'expiry', 'cvv'].forEach(function (idField) {
  document.getElementById(idField).addEventListener('input', checkForm);
});
document.getElementById('other-number').addEventListener('input', checkForm);

function checkForm() {
  const ok = method === 'card'
    ? document.getElementById('holder').value.trim() &&
      document.getElementById('number').value.replace(/\s/g, '').length >= 12 &&
      document.getElementById('expiry').value.length >= 4 &&
      document.getElementById('cvv').value.length >= 3
    : document.getElementById('other-number').value.trim().length >= 6;
  document.getElementById('pay').disabled = !ok;
}

/* petit compte à rebours */
let seconds = 582;
setInterval(function () {
  seconds = Math.max(seconds - 1, 0);
  document.getElementById('timer').textContent =
    String(Math.floor(seconds / 60)).padStart(2, '0') + ':' + String(seconds % 60).padStart(2, '0');
}, 1000);

/* paiement : on crée le billet QR côté serveur */
document.getElementById('pay').addEventListener('click', function () {
  const btn = this;
  const original = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '⏳ Validation du paiement…';

  const body = new FormData();
  const csrf = document.querySelector('meta[name="csrf-token"]');
  body.append('csrf_token', csrf ? csrf.getAttribute('content') : '');
  body.append('parking', chosen.name);
  body.append('parking_id', chosen.id);
  body.append('spot', spot);
  body.append('date', dateIso);
  body.append('slot', time + ' – ' + end);
  body.append('hours', String(hours));
  body.append('amount', String(total));
  body.append('reservation_ref', new URLSearchParams(window.location.search).get('ref') || '');

  fetch('?page=ticket/create', {
    method: 'POST',
    body: body,
    credentials: 'same-origin',
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  }).then(function (response) {
    return response.text().then(function (text) {
      try { return JSON.parse(text); } catch (e) { return { ok: false, message: 'Réponse serveur invalide.' }; }
    });
  }).then(function (data) {
    if (!data.ok || !data.ticket) {
      throw new Error(data.message || 'Le billet n’a pas pu être créé.');
    }
    const ticket = data.ticket;

    if (window.SmartParkTickets) {
      window.SmartParkTickets.show(ticket);
    }
    const status = document.getElementById('ticket-status');
    if (status) {
      status.textContent = ticket.status;
      status.className = 'badge ' + (ticket.status_tone || 'mint');
    }

    const booking = {
      id: ticket.code,
      driver: 'Karim Trabelsi',
      parking: ticket.parking_short || chosen.short,
      spot: ticket.spot,
      date: ticket.date_label || date,
      slot: ticket.slot,
      amount: ticket.amount,
      payment: 'Payé',
      status: 'Confirmée'
    };
    const mine = storeGet('reservations', RESERVATIONS_SEED);
    storeSet('reservations', [booking].concat(mine));

    document.getElementById('step-pay').classList.add('hidden');
    document.getElementById('recap').classList.add('hidden');
    document.getElementById('step-done').classList.remove('hidden');
    toast('Paiement accepté — billet QR ' + ticket.code + ' généré !');
  }).catch(function (error) {
    btn.disabled = false;
    btn.innerHTML = original;
    toast(error.message || 'Paiement impossible. Réessayez.');
  });
});
