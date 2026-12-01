/* ============================================================
   subscription.js — Module Abonnement côté conducteur
   ============================================================ */

function currentSub() { return storeGet('subscription', null); }
let chosenPlan = null;

/* les 3 plans */
document.getElementById('plans').innerHTML = PLANS.map(function (p) {
  return '<div class="card reveal ' + (p.popular ? '' : '') + '" style="position:relative">' +
    (p.popular ? '<span class="badge lime" style="position:absolute;top:16px;right:16px">★ Populaire</span>' : '') +
    '<span class="badge" style="color:' + p.color + '">' + p.tag + '</span>' +
    '<h3 class="mt16">' + p.name + '</h3>' +
    '<div class="price mt8" style="color:' + p.color + '">' + p.price + ' DT<small> ' + p.period + '</small></div>' +
    '<div class="divider"></div><ul style="list-style:none;padding:0;margin:0;display:grid;gap:10px">' +
    p.perks.map(function (perk) { return '<li style="font-size:13px">✓ ' + perk + '</li>'; }).join('') +
    '</ul><button class="btn full mt24" data-plan="' + p.id + '">' + (currentSub() ? 'Changer de plan' : 'Choisir ce plan') + '</button>' +
  '</div>';
}).join('');

/* les 6 avantages */
const ADVANTAGES = [
  ['💰', 'Tarifs préférentiels', 'Jusqu’à –30 % sur chaque réservation.'],
  ['⚡', 'Réservation prioritaire', 'Votre place est retenue avant les autres.'],
  ['📅', 'Place garantie 24 h', 'Même aux heures de pointe.'],
  ['🎧', 'Support prioritaire', 'Une équipe dédiée vous répond.'],
  ['🎁', 'Services à prix réduit', '–15 % sur le lavage et la recharge.'],
  ['🧾', 'Facturation simplifiée', 'Une seule facture groupée.'],
];
document.getElementById('advantages').innerHTML = ADVANTAGES.map(function (a) {
  return '<div class="card reveal"><div style="font-size:26px">' + a[0] + '</div><h3 class="mt16" style="font-size:18px">' + a[1] + '</h3><p class="muted small mt8">' + a[2] + '</p></div>';
}).join('');

/* afficher l'abonnement en cours s'il existe */
function showActive() {
  const sub = currentSub();
  const box = document.getElementById('active');
  if (!sub) { box.classList.add('hidden'); return; }
  box.classList.remove('hidden');
  document.getElementById('active-title').textContent = 'Plan ' + sub.name + ' · ' + dt(sub.price) + sub.period;
  document.getElementById('active-info').textContent = 'Depuis le ' + sub.startDate + ' · Renouvellement automatique activé';
}
showActive();

/* choix d'un plan */
document.querySelectorAll('[data-plan]').forEach(function (btn) {
  btn.addEventListener('click', function () {
    chosenPlan = PLANS.find(function (p) { return p.id === btn.getAttribute('data-plan'); });
    document.getElementById('pay-plan').textContent = chosenPlan.name;
    document.getElementById('pay-total').textContent = dt(chosenPlan.price);
    document.getElementById('step-choose').classList.add('hidden');
    document.getElementById('step-pay').classList.remove('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
});

document.getElementById('back').addEventListener('click', function () {
  document.getElementById('step-pay').classList.add('hidden');
  document.getElementById('step-choose').classList.remove('hidden');
});

document.getElementById('confirm').addEventListener('click', function () {
  storeSet('subscription', Object.assign({}, chosenPlan, { startDate: '17 nov. 2026', status: 'Active' }));
  document.getElementById('step-pay').classList.add('hidden');
  document.getElementById('step-done').classList.remove('hidden');
  toast('Abonnement ' + chosenPlan.name + ' activé !');
});

document.getElementById('see').addEventListener('click', function () {
  document.getElementById('step-done').classList.add('hidden');
  document.getElementById('step-choose').classList.remove('hidden');
  showActive();
});

document.getElementById('renew').addEventListener('click', function () {
  const sub = currentSub();
  storeSet('subscription', Object.assign({}, sub, { startDate: '17 déc. 2026' }));
  toast('Abonnement renouvelé pour une nouvelle période.');
  showActive();
});

document.getElementById('cancel').addEventListener('click', function () {
  storeSet('subscription', null);
  toast('Abonnement résilié.');
  showActive();
});
