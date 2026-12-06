/* ============================================================
   search.js — filtres, tri, résultats et carte de la recherche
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

  /* les cartes n'ont pas d'identifiant dans common.js : on l'ajoute ici. */
  const cards = document.querySelectorAll('#results .parking-card');
  list.forEach(function (p, i) {
    if (cards[i]) cards[i].setAttribute('data-parking-id', p.id);
  });

  /* la carte suit exactement la liste filtrée / triée. */
  if (window.SmartParkMap && typeof window.SmartParkMap.setParkings === 'function') {
    window.SmartParkMap.setParkings(list);
  }

  setupReveal();
}

/* ---------- survol / focus d'une carte résultat -> marqueur ---------- */
const resultsEl = document.getElementById('results');

function cardFromEvent(event) {
  if (!event || !event.target || !event.target.closest) return null;
  return event.target.closest('.parking-card[data-parking-id]');
}

function setCardActive(card, on) {
  if (!card) return;
  if (on) {
    document.querySelectorAll('#results .parking-card.is-map-active').forEach(function (other) {
      if (other !== card) other.classList.remove('is-map-active');
    });
    card.classList.add('is-map-active');
  } else {
    card.classList.remove('is-map-active');
  }
}

if (resultsEl) {
  let hoveredCard = null;

  resultsEl.addEventListener('mouseover', function (event) {
    const card = cardFromEvent(event);
    if (!card || card === hoveredCard) return;
    if (card.contains(event.relatedTarget)) return;

    hoveredCard = card;
    setCardActive(card, true);
    if (window.SmartParkMap) {
      window.SmartParkMap.highlight(card.getAttribute('data-parking-id'), true);
      window.SmartParkMap.open(card.getAttribute('data-parking-id'));
    }
  });

  resultsEl.addEventListener('mouseout', function (event) {
    const card = cardFromEvent(event);
    if (!card || card !== hoveredCard) return;
    if (card.contains(event.relatedTarget)) return;

    hoveredCard = null;
    setCardActive(card, false);
    if (window.SmartParkMap) {
      window.SmartParkMap.highlight(card.getAttribute('data-parking-id'), false);
    }
  });

  resultsEl.addEventListener('focusin', function (event) {
    const card = cardFromEvent(event);
    if (!card) return;
    setCardActive(card, true);
    if (window.SmartParkMap) {
      window.SmartParkMap.highlight(card.getAttribute('data-parking-id'), true);
      window.SmartParkMap.open(card.getAttribute('data-parking-id'));
    }
  });

  resultsEl.addEventListener('focusout', function (event) {
    const card = cardFromEvent(event);
    if (!card) return;
    if (card.contains(event.relatedTarget)) return;
    setCardActive(card, false);
    if (window.SmartParkMap) {
      window.SmartParkMap.highlight(card.getAttribute('data-parking-id'), false);
    }
  });
}

/* ---------- bouton carte : afficher / masquer élégamment ---------- */
const mapBtn = document.getElementById('map-btn');
const mapPanel = document.getElementById('smartpark-map-panel');

function setMapExpanded(expanded) {
  if (!mapBtn) return;
  mapBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
  mapBtn.classList.toggle('is-active', expanded);
  const label = mapBtn.querySelector('.map-btn-label');
  if (label) label.textContent = expanded ? 'Masquer la carte' : 'Afficher la carte';
}

if (mapBtn && mapPanel) {
  setMapExpanded(!mapPanel.classList.contains('is-collapsed'));

  mapBtn.addEventListener('click', function () {
    const collapsed = mapPanel.classList.toggle('is-collapsed');
    setMapExpanded(!collapsed);

    if (!collapsed && window.SmartParkMap && window.SmartParkMap.invalidate) {
      setTimeout(function () { window.SmartParkMap.invalidate(); }, 420);
    }
  });
}

document.getElementById('search-form').addEventListener('submit', function (e) { e.preventDefault(); draw(); });

draw();
