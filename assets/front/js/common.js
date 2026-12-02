/* ============================================================
   common.js — helpers partagés par les pages du front office
   (stockage local, paramètres d'URL, échappement, toast, animations)
   ============================================================ */

/* ---------- 1. Stockage navigateur (localStorage) ---------- */
function storeGet(key, fallback) {
  try {
    const raw = localStorage.getItem('smartpark:' + key);
    return raw ? JSON.parse(raw) : fallback;
  } catch (e) {
    return fallback;
  }
}

function storeSet(key, value) {
  localStorage.setItem('smartpark:' + key, JSON.stringify(value));
}

/* ---------- 2. Lecture des paramètres d'URL (?q=...) ---------- */
function query(name) {
  return new URLSearchParams(window.location.search).get(name) || '';
}

/* ---------- 3. Échappement du texte avant insertion dans la page ---------- */
function esc(text) {
  return String(text).replace(/[&<>"']/g, function (c) {
    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
  });
}

/* ---------- 4. Petit message affiché en bas de l'écran (toast) ---------- */
function toast(message) {
  const old = document.getElementById('toast');
  if (old) old.remove();
  const box = document.createElement('div');
  box.id = 'toast';
  box.className = 'toast';
  box.textContent = '✓  ' + message;
  document.body.appendChild(box);
  setTimeout(function () { box.remove(); }, 3200);
}

/* ---------- 5. Animation d'apparition au défilement (reveal) ---------- */
function setupReveal() {
  const items = document.querySelectorAll('.reveal');
  if (!('IntersectionObserver' in window)) {
    items.forEach(function (el) { el.classList.add('visible'); });
    return;
  }
  const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.08 });
  items.forEach(function (el) { observer.observe(el); });
  /* filet de sécurité : si l'observer ne se déclenche pas, on affiche quand même. */
  setTimeout(function () {
    items.forEach(function (el) { el.classList.add('visible'); });
  }, 1200);
}

/* ---------- 6. Carte parking (utilisée par la page recherche) ---------- */
function parkingCardHTML(p) {
  const pct = Math.round(((p.total - p.free) / p.total) * 100);
  const color = p.status === 'Complet' ? '#ff6b6b' : p.status === 'Presque complet' ? '#ffb84d' : '#38e8d0';
  const tone = p.status === 'Disponible' ? 'mint' : p.status === 'Complet' ? 'red' : 'orange';
  return '<a class="card parking-card reveal" href="?page=parking&id=' + p.id + '">' +
    '<div class="parking-visual"><div class="blob" style="background:' + p.color + '"></div>' +
      '<span class="letter" style="color:' + p.color + '">P</span>' +
      '<span class="badge ' + tone + '">' + p.status + '</span></div>' +
    '<div class="parking-body"><h3>' + p.name + '</h3>' +
      '<p class="muted tiny mt8">' + p.address + ' · ' + p.distance + '</p>' +
      '<div class="flex gap8 wrap mt16"><span class="badge">' + (p.covered ? 'Couvert' : 'Plein air') + '</span>' +
      (p.ev ? '<span class="badge violet">⚡ Borne</span>' : '') +
      (p.open24 ? '<span class="badge">24h/24</span>' : '') + '</div>' +
      '<div class="occ"><span style="width:' + pct + '%;background:' + color + '"></span></div>' +
      '<div class="flex between tiny muted"><span><b style="color:var(--text)">' + p.free + '</b> places libres sur ' + p.total + '</span><span>' + pct + ' % occupé</span></div>' +
      '<div class="divider"></div><div class="flex between center">' +
      '<span class="price">' + dt(p.price) + '<small> / heure</small></span>' +
      '<span class="btn sm ' + (p.status === 'Complet' ? 'ghost' : '') + '">' + (p.status === 'Complet' ? 'Complet' : 'Réserver') + '</span>' +
    '</div></div></a>';
}
