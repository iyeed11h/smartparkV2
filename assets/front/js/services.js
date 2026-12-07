/* ============================================================
   services.js — Module Services Complémentaires
   ============================================================ */

let chosenService = SERVICES[0];
let chosenSlot = SLOTS[0];

function allServices() {
  return storeGet('serviceOrders', SERVICES_SEED);
}

/* 1. البطاقات */
document.getElementById('service-cards').innerHTML = SERVICES.map(function (s) {
  return '<div class="card reveal service-card" data-service="' + s.id + '">' +
    '<div class="flex between center"><div class="icon" style="background:' + s.color + '22;color:' + s.color + '">' + s.icon + '</div>' +
    '<span class="badge">' + s.category + '</span></div>' +
    '<h3 class="mt16">' + s.name + '</h3>' +
    '<p class="muted small mt8">' + s.desc + '</p>' +
    '<div class="divider"></div>' +
    '<div class="flex between center"><span class="price">' + dt(s.price) + '</span><span class="badge violet">' + s.duration + '</span></div>' +
  '</div>';
}).join('');

/* 2. اختيار الخدمة */
function paintServices() {
  document.getElementById('choose-service').innerHTML = SERVICES.map(function (s) {
    return '<button class="chip ' + (s.id === chosenService.id ? 'active' : '') + '" data-s="' + s.id + '">' + s.icon + ' ' + s.name + '</button>';
  }).join('');
  document.querySelectorAll('[data-s]').forEach(function (b) {
    b.addEventListener('click', function () {
      chosenService = SERVICES.find(function (s) { return s.id === b.getAttribute('data-s'); });
      paintServices();
      checkCompat();
    });
  });
}

/* 3. اختيار الوقت */
function paintSlots() {
  document.getElementById('choose-slot').innerHTML = SLOTS.map(function (t) {
    return '<button class="chip ' + (t === chosenSlot ? 'active' : '') + '" data-t="' + t + '">' + t + '</button>';
  }).join('');
  document.querySelectorAll('[data-t]').forEach(function (b) {
    b.addEventListener('click', function () { chosenSlot = b.getAttribute('data-t'); paintSlots(); });
  });
}

/* 4. قائمة الپاركينغات */
document.getElementById('parking').innerHTML = PARKINGS.map(function (p) {
  return '<option value="' + p.short + '">' + p.name + '</option>';
}).join('');

/* 5. فحص التوافق الكهربائي */
function checkCompat() {
  const box = document.getElementById('compat');
  if (chosenService.category !== 'Énergie') { box.classList.add('hidden'); return; }
  box.classList.remove('hidden');
  const vehicles = storeGet('vehicles', VEHICLES_SEED);
  const ev = vehicles.filter(function (v) { return v.ev; });
  const park = PARKINGS.find(function (p) { return p.short === document.getElementById('parking').value; });
  document.getElementById('compat-text').innerHTML = ev.length && park && park.ev
    ? '✓ Compatible avec ' + ev[0].brand + ' (CCS / Type 2) à ' + park.short + '.'
    : '⚠ Aucun véhicule électrique compatible ou parking sans borne. Choisissez un parking avec borne ⚡.';
}

document.getElementById('parking').addEventListener('change', checkCompat);

/* 6. السجل */
function drawHistory() {
  const list = allServices();
  document.getElementById('history-count').textContent = list.length;
  document.getElementById('history').innerHTML = list.map(function (o) {
    const tone = o.status === 'Terminé' ? 'mint' : 'orange';
    return '<div class="hist-row">' +
      '<div><strong style="font-size:13px">' + o.service + '</strong>' +
      '<p class="tiny muted mt8">' + o.date + ' · ' + o.spot + '</p></div>' +
      '<div class="text-right"><span class="badge ' + tone + '">' + o.status + '</span>' +
      '<p class="tiny muted mt8">' + dt(o.amount) + '</p></div></div>';
  }).join('');
}

/* 7. الطلب */
function updatePrice() {
  document.getElementById('order-price').textContent = dt(chosenService.price);
}

document.getElementById('order').addEventListener('click', function () {
  const compatText = document.getElementById('compat-text').textContent;
  if (chosenService.category === 'Énergie' && compatText.indexOf('⚠') === 0) {
    toast('Choisissez un parking avec borne de recharge.');
    return;
  }
  const order = {
    id: 'SR-' + (202 + allServices().length),
    service: chosenService.name,
    date: '17 nov. 2026 · ' + chosenSlot,
    spot: document.getElementById('parking').value,
    amount: chosenService.price,
    status: 'Confirmé'
  };
  const all = allServices();
  storeSet('serviceOrders', [order].concat(all));
  drawHistory();
  document.getElementById('done-text').textContent =
    chosenService.name + ' réservé le 17 nov. 2026 à ' + chosenSlot + ' — ' + order.spot + '.';
  document.getElementById('done').classList.remove('hidden');
  document.getElementById('done').previousElementSibling.classList.add('hidden');
  window.scrollTo({ top: 0, behavior: 'smooth' });
  toast('Service réservé avec succès !');
});

document.getElementById('again').addEventListener('click', function () {
  document.getElementById('done').classList.add('hidden');
  document.getElementById('done').previousElementSibling.classList.remove('hidden');
});

/* بطاقات الخدمة تختار كمان */
document.querySelectorAll('.service-card').forEach(function (card) {
  card.addEventListener('click', function () {
    chosenService = SERVICES.find(function (s) { return s.id === card.getAttribute('data-service'); });
    paintServices(); checkCompat(); updatePrice();
    document.getElementById('order').scrollIntoView({ behavior: 'smooth', block: 'center' });
  });
});

paintServices();
paintSlots();
checkCompat();
updatePrice();
drawHistory();
setupReveal();
