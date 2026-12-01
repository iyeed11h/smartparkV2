/* ============================================================
   search.js — filtres, tri et carte de la page recherche
   ============================================================ */

document.getElementById('dest').value = query('q');

const FILTERS = [
  { id: 'all', label: 'Tous' },
  { id: 'covered', label: 'Couvert' },
  { id: 'outdoor', label: 'Ouvert' },
  { id: 'open24', label: '24h/24' },
  { id: 'ev', label: '⚡ Borne de recharge' },
  { id: 'free', label: 'Places libres maintenant' },
];

let activeFilter = 'all';

/* on dessine les boutons de filtre */
document.getElementById('filters').innerHTML = FILTERS.map(function (f) {
  return '<button class="chip ' + (f.id === activeFilter ? 'active' : '') + '" data-filter="' + f.id + '">' + f.label + '</button>';
}).join('');

document.querySelectorAll('#filters .chip').forEach(function (btn) {
  btn.addEventListener('click', function () {
    activeFilter = btn.getAttribute('data-filter');
    document.querySelectorAll('#filters .chip').forEach(function (b) { b.classList.remove('active'); });
    btn.classList.add('active');
    draw();
  });
});

document.getElementById('sort').addEventListener('change', draw);

/* fonction principale: on choisit les parkings puis on les affiche */
function draw() {
  const q = document.getElementById('dest').value.trim().toLowerCase();
  const sort = document.getElementById('sort').value;
  let list = PARKINGS.slice();

  if (q) {
    list = list.filter(function (p) {
      return (p.name + ' ' + p.address).toLowerCase().indexOf(q) !== -1 || 'tunis'.indexOf(q) !== -1;
    });
  }
  if (activeFilter === 'covered') list = list.filter(function (p) { return p.covered; });
  if (activeFilter === 'outdoor') list = list.filter(function (p) { return !p.covered; });
  if (activeFilter === 'open24') list = list.filter(function (p) { return p.open24; });
  if (activeFilter === 'ev') list = list.filter(function (p) { return p.ev; });
  if (activeFilter === 'free') list = list.filter(function (p) { return p.free > 0; });

  if (sort === 'price') list.sort(function (a, b) { return a.price - b.price; });
  if (sort === 'free') list.sort(function (a, b) { return b.free - a.free; });
  if (sort === 'distance') list.sort(function (a, b) { return parseFloat(a.distance) - parseFloat(b.distance); });

  document.getElementById('count').textContent = list.length;
  document.getElementById('results').innerHTML = list.length
    ? list.map(parkingCardHTML).join('')
    : '<div class="card text-center">Aucun parking ne correspond à votre recherche.</div>';
  setupReveal();
}

/* la carte: on place les 6 parkings avec des pastilles colorées */
function drawMap() {
  const positions = [[18, 30], [40, 20], [64, 22], [82, 46], [30, 66], [58, 76]];
  const html = PARKINGS.map(function (p, i) {
    const pos = positions[i];
    return '<a href="index.php?page=legacy/parking?id=' + p.id + '" title="' + p.name + '" style="position:absolute;left:' + pos[0] + '%;top:' + pos[1] + '%;transform:translate(-50%,-50%);width:38px;height:38px;border-radius:50%;border:2px solid ' + p.color + ';background:' + p.color + '22;color:' + p.color + ';display:grid;place-items:center;font-weight:900;box-shadow:0 0 18px ' + p.color + '55">P</a>';
  }).join('');
  document.getElementById('map').innerHTML = html + '<div style="position:absolute;bottom:10px;left:10px;font-size:11px;color:var(--muted)">Carte simplifiée des parkings de Tunis</div>';
}

document.getElementById('map-btn').addEventListener('click', function () {
  const map = document.getElementById('map');
  map.classList.toggle('hidden');
  if (!map.classList.contains('hidden')) drawMap();
});

document.getElementById('search-form').addEventListener('submit', function (e) { e.preventDefault(); draw(); });

draw();
