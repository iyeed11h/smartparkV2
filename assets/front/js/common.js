/* ============================================================
   common.js — الحاجات اللي كيتكررو فكل صفحة
   (القائمة، التذييل، الحفظ، الرسائل، الأنيميشن)
   ============================================================ */

/* ---------- 1. التخزين فالمتصفح (localStorage) ----------
   كيف نحفظو الحجوزات واشتراكاتك حتى ila غلقت المتصفح */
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

/* ---------- 2. قراءة الروابط (?q=...) ---------- */
function query(name) {
  return new URLSearchParams(window.location.search).get(name) || '';
}

/* ---------- 3. تنظيف النص قبل ما نحطو فالصفحة ---------- */
function esc(text) {
  return String(text).replace(/[&<>"']/g, function (c) {
    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
  });
}

/* ---------- 4. القائمة والـfooter (كيتزادو تلقائيا فكل صفحة) ---------- */
const LINKS = [
  { href: 'index.php?page=legacy/index', label: 'Accueil' },
  { href: 'index.php?page=legacy/recherche', label: 'Rechercher' },
  { href: 'index.php?page=legacy/reservations', label: 'Mes réservations' },
  { href: 'index.php?page=legacy/vehicules', label: 'Mes véhicules' },
  { href: 'index.php?page=legacy/avis', label: 'Avis et réclamations' },
  { href: 'index.php?page=legacy/abonnement', label: 'Abonnement' },
  { href: 'index.php?page=legacy/services', label: 'Services' },
];

function currentPage() {
  return window.location.pathname.split('/').pop() || 'index.php?page=legacy/index';
}

function renderNav() {
  const here = currentPage();
  const links = LINKS.map(function (l) {
    const active = l.href === here ? ' active' : '';
    return '<a class="nav-link' + active + '" href="' + l.href + '">' + l.label + '</a>';
  }).join('');

  document.getElementById('site-nav').innerHTML =
    '<div class="container nav-inner">' +
      '<a class="logo" href="index.php?page=legacy/index"><span class="logo-mark">P</span>SmartPark</a>' +
      '<nav class="nav-links">' + links + '</nav>' +
      '<div class="nav-actions">' +
        '<a class="btn outline sm" href="index.php?page=legacy/admin">Admin</a>' +
        '<span class="avatar">KT</span>' +
      '</div>' +
    '</div>';

  window.addEventListener('scroll', function () {
    document.getElementById('site-nav').classList.toggle('scrolled', window.scrollY > 20);
  });
}

function renderFooter() {
  document.getElementById('site-footer').innerHTML =
    '<div class="container">' +
      '<div class="footer-grid">' +
        '<div><a class="logo" href="index.php?page=legacy/index"><span class="logo-mark">P</span>SmartPark</a>' +
        '<p class="muted mt16">Le parking intelligent de Tunis. Trouvez, réservez et payez votre place en ligne.</p></div>' +
        '<div><h4 class="mb16">Service</h4>' +
          '<a href="index.php?page=legacy/recherche">Rechercher</a><a href="index.php?page=legacy/reservations">Mes réservations</a>' +
          '<a href="index.php?page=legacy/abonnement">Abonnements</a><a href="index.php?page=legacy/services">Services</a></div>' +
        '<div><h4 class="mb16">Compte</h4>' +
          '<a href="index.php?page=legacy/vehicules">Mes véhicules</a><a href="index.php?page=legacy/avis">Avis et réclamations</a>' +
          '<a href="index.php?page=legacy/admin">Administration</a></div>' +
        '<div><h4 class="mb16">Contact</h4>' +
          '<a href="#">Tunis, Tunisie</a><a href="#">contact@smartpark.tn</a><a href="#">+216 71 000 000</a></div>' +
      '</div>' +
      '<div class="footer-bottom"><span>© 2026 SmartPark. Tous droits réservés.</span>' +
      '<span>Conçu pour des villes plus durables · Tunis</span></div>' +
    '</div>';
}

/* ---------- 5. رسالة صغيرة تظهر فالأسفل (toast) ---------- */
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

/* ---------- 6. الأنيميشن عند النزول للأسفل (reveal) ---------- */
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
  /* filet de sécurité: f certains navigateurs l'observer ne se déclenche pas */
  setTimeout(function () {
    items.forEach(function (el) { el.classList.add('visible'); });
  }, 1200);
}

/* ---------- 7. بطاقة parking (كيتستعملو فبزرب pages) ---------- */
function parkingCardHTML(p) {
  const pct = Math.round(((p.total - p.free) / p.total) * 100);
  const color = p.status === 'Complet' ? '#ff6b6b' : p.status === 'Presque complet' ? '#ffb84d' : '#38e8d0';
  const tone = p.status === 'Disponible' ? 'mint' : p.status === 'Complet' ? 'red' : 'orange';
  return '<a class="card parking-card reveal" href="index.php?page=legacy/parking?id=' + p.id + '">' +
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

/* ---------- 8. بداية كل صفحة ---------- */
function initPage() {
  renderNav();
  renderFooter();
  setupReveal();
}
