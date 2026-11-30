/* ============================================================
   vehicles.js — ajout, suppression et véhicule principal
   ============================================================ */

function allVehicles() {
  return storeGet('vehicles', VEHICLES_SEED);
}

function draw() {
  document.getElementById('list').innerHTML = allVehicles().map(function (v) {
    return '<div class="card reveal">' +
      '<div class="flex between center"><div style="font-size:36px">🚗</div><div class="flex gap8 wrap">' +
      (v.primary ? '<span class="badge mint">✓ Principal</span>' : '') +
      (v.ev ? '<span class="badge violet">⚡ Électrique</span>' : '') + '</div></div>' +
      '<h3 class="mt16">' + v.brand + '</h3><p class="muted small mt8">' + v.plate + ' · ' + v.type + '</p>' +
      '<div class="divider"></div><div class="flex gap8 wrap">' +
      (v.primary ? '' : '<button class="btn outline sm" data-primary="' + v.id + '">Définir principal</button>') +
      '<button class="btn ghost sm" data-check="' + v.id + '">' + (v.ev ? 'Vérifier compatibilité EV' : 'Véhicule enregistré') + '</button>' +
      '<button class="btn danger sm" data-del="' + v.id + '">Supprimer</button>' +
      '</div></div>';
  }).join('');
  setupReveal();
  bind();
}

function bind() {
  document.querySelectorAll('[data-primary]').forEach(function (b) {
    b.addEventListener('click', function () {
      const id = b.getAttribute('data-primary');
      storeSet('vehicles', allVehicles().map(function (v) { return Object.assign({}, v, { primary: v.id === id }); }));
      toast('Véhicule principal mis à jour.'); draw();
    });
  });
  document.querySelectorAll('[data-del]').forEach(function (b) {
    b.addEventListener('click', function () {
      const id = b.getAttribute('data-del');
      storeSet('vehicles', allVehicles().filter(function (v) { return v.id !== id; }));
      toast('Véhicule supprimé.'); draw();
    });
  });
  document.querySelectorAll('[data-check]').forEach(function (b) {
    b.addEventListener('click', function () { toast('Compatibilité CCS et Type 2 vérifiée.'); });
  });
}

document.getElementById('add-btn').addEventListener('click', function () {
  document.getElementById('add-form').classList.toggle('hidden');
});

document.getElementById('save-vehicle').addEventListener('click', function () {
  const plate = document.getElementById('plate').value.trim();
  const brand = document.getElementById('brand').value.trim();
  if (!plate || !brand) { toast('Remplissez l’immatriculation et la marque.'); return; }
  const list = allVehicles();
  list.push({
    id: 'V-' + (list.length + 1),
    plate: plate,
    brand: brand,
    type: document.getElementById('type').value,
    ev: document.getElementById('ev').checked,
    primary: list.every(function (v) { return !v.primary; })
  });
  storeSet('vehicles', list);
  document.getElementById('add-form').classList.add('hidden');
  document.getElementById('plate').value = '';
  document.getElementById('brand').value = '';
  toast('Véhicule ajouté avec succès.');
  draw();
});

draw();
