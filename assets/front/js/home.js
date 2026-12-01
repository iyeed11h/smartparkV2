/* ============================================================
   home.js — remplplit les sections de la page d'accueil
   ============================================================ */

/* 1. Les 4 chiffres animés */
const STATS = [
  { n: 750, suffix: '', label: 'places connectées', color: '#38e8d0' },
  { n: 214, suffix: '', label: 'réservations aujourd’hui', color: '#c6f24e' },
  { n: 98, suffix: ' %', label: 'satisfaction conducteurs', color: '#8b7cff' },
  { n: 42, suffix: ' %', label: 'de CO₂ évité en moyenne', color: '#4da3ff' },
];

document.getElementById('stats').innerHTML = STATS.map(function (s) {
  return '<div class="stat"><b style="color:' + s.color + '">' + s.n + s.suffix + '</b><span>' + s.label + '</span></div>';
}).join('');

/* 2. Les 4 étapes du parcours */
const STEPS = [
  { n: '01', t: 'Trouvez votre place', d: 'Recherchez parmi des centaines de places en temps réel et visualisez le taux d’occupation avant de partir.', icon: '🔍' },
  { n: '02', t: 'Réservez en 3 clics', d: 'Choisissez votre niveau et votre place sur la carte, sélectionnez votre créneau et confirmez.', icon: '🅿️' },
  { n: '03', t: 'Payez en ligne', d: 'Carte bancaire, e-DINAR ou portefeuille mobile : payez en quelques secondes.', icon: '💳' },
  { n: '04', t: 'Arrivez et garez-vous', d: 'Présentez votre QR code à l’entrée, la barrière s’ouvre automatiquement.', icon: '📱' },
];

document.getElementById('steps').innerHTML = STEPS.map(function (s) {
  return '<div class="step reveal">' +
    '<div class="num">' + s.n + '</div>' +
    '<div><h3>' + s.t + '</h3><p class="muted mt8">' + s.d + '</p><a class="btn outline sm mt16" href="index.php?page=legacy/recherche">En savoir plus →</a></div>' +
    '<div class="visual">' + s.icon + '</div>' +
  '</div>';
}).join('');

/* 3. La grille Bento */
const BENTO = [
  { big: true, icon: '📊', color: '#38e8d0', t: 'Taux d’occupation en direct', d: 'Vous savez exactement combien de places sont libres avant de partir.', chart: true },
  { icon: '⚡', color: '#c6f24e', t: 'Recharge EV', d: 'Réservez une borne compatible avec votre véhicule électrique.' },
  { icon: '🔒', color: '#8b7cff', t: 'Paiement sécurisé', d: 'Vos données bancaires sont chiffrées et jamais conservées.' },
  { icon: '👤', color: '#4da3ff', t: 'Abonnements', d: 'Jusqu’à –30 % et une place garantie avec un plan mensuel ou annuel.' },
  { icon: '🔧', color: '#ffb84d', t: 'Services sur place', d: 'Lavage, maintenance, recharge pendant votre stationnement.' },
];

document.getElementById('bento').innerHTML = BENTO.map(function (b) {
  let extra = '';
  if (b.chart) {
    const heights = [38, 55, 42, 70, 60, 85, 68, 92, 74, 100];
    extra = '<div class="bar-wrap">' + heights.map(function (h, i) {
      return '<div class="bar" style="height:' + h + '%;background:' + (i === 7 ? b.color : 'rgba(56,232,208,.2)') + '"></div>';
    }).join('') + '</div>';
  }
  return '<div class="card reveal ' + (b.big ? 'big' : '') + '">' +
    '<div class="icon" style="background:' + b.color + '22;color:' + b.color + '">' + b.icon + '</div>' +
    '<h3>' + b.t + '</h3><p class="muted small mt8">' + b.d + '</p>' + extra +
  '</div>';
}).join('');

/* 4. Les 3 parkings à la une */
document.getElementById('home-parkings').innerHTML = PARKINGS.slice(0, 3).map(function (p) {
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
      (p.open24 ? '<span class="badge">24h/24</span>' : '') +
      (p.ev ? '<span class="badge violet">⚡ Borne</span>' : '') + '</div>' +
      '<div class="occ"><span style="width:' + pct + '%;background:' + color + '"></span></div>' +
      '<div class="flex between tiny muted"><span><b style="color:var(--text)">' + p.free + '</b> places libres sur ' + p.total + '</span><span>' + pct + ' % occupé</span></div>' +
      '<div class="divider"></div>' +
      '<div class="flex between center"><span class="price">' + dt(p.price) + '<small> / heure</small></span>' +
      '<span class="btn sm ' + (p.status === 'Complet' ? 'ghost' : '') + '">' + (p.status === 'Complet' ? 'Complet' : 'Réserver') + '</span></div>' +
    '</div></a>';
}).join('');

/* 5. Barres d'impact */
document.getElementById('impact').innerHTML = [
  { l: 'Trafic évité', v: 82, c: '#38e8d0' },
  { l: 'CO₂ économisé', v: 42, c: '#c6f24e' },
  { l: 'Places optimisées', v: 91, c: '#8b7cff' },
].map(function (b) {
  return '<div class="mb24"><div class="flex between small mb8"><span class="muted">' + b.l + '</span><strong>' + b.v + ' %</strong></div>' +
    '<div class="occ" style="margin:0"><span style="width:' + b.v + '%;background:' + b.c + '"></span></div></div>';
}).join('');

/* 6. Témoignages */
const REVIEWS = [
  { n: 'Ines Gharbi', r: 'Utilisatrice depuis 6 mois', t: 'Je réserve ma place avant même de quitter le bureau. À l’arrivée, mon QR code fonctionne du premier coup.', i: 'IG' },
  { n: 'Mehdi Jlassi', r: 'Abonné plan annuel', t: 'L’abonnement a changé mes habitudes. Je suis prioritaire et je paie 30 % moins cher.', i: 'MJ' },
  { n: 'Sarra Ben Youssef', r: 'Conductrice EV', t: 'La borne de recharge réservée en même temps que la place, c’est exactement ce qu’il me manquait.', i: 'SB' },
];
document.getElementById('testimonials').innerHTML = REVIEWS.map(function (r) {
  return '<div class="card reveal"><div style="font-size:60px;color:var(--mint);opacity:.3;line-height:.6">“</div>' +
    '<p style="font-size:18px">' + r.t + '</p><div class="divider"></div>' +
    '<div class="flex center gap12"><span class="avatar">' + r.i + '</span><div><strong style="font-size:13px">' + r.n + '</strong><p class="tiny muted">' + r.r + '</p></div></div>' +
    '<p class="mt16" style="color:var(--lime)">★★★★★</p></div>';
}).join('');

/* 7. FAQ — clic pour ouvrir/fermer */
const FAQS = [
  ['Comment fonctionne la réservation ?', 'Choisissez un parking, une place et un créneau. Payez en ligne et recevez un QR code à présenter à l’entrée.'],
  ['Puis-je annuler ma réservation ?', 'Oui, l’annulation est gratuite jusqu’à 1 heure avant l’arrivée. Le remboursement est automatique.'],
  ['Quels moyens de paiement acceptez-vous ?', 'Carte bancaire, carte e-DINAR et portefeuilles mobiles. Aucune donnée bancaire n’est conservée.'],
  ['Y a-t-il des bornes de recharge ?', 'Oui, plusieurs parkings en disposent. Vérifiez la compatibilité depuis le module Services complémentaires.'],
  ['Les abonnements sont-ils rentables ?', 'Un abonné bénéficie de –30 %, d’une réservation prioritaire et d’une place garantie.'],
];
document.getElementById('faq').innerHTML = FAQS.map(function (f, i) {
  return '<div class="faq-item' + (i === 0 ? ' open' : '') + '">' +
    '<button class="faq-q">' + f[0] + '<span>+</span></button>' +
    '<div class="faq-a"><p class="muted">' + f[1] + '</p></div></div>';
}).join('');

document.querySelectorAll('.faq-q').forEach(function (btn) {
  btn.addEventListener('click', function () {
    const item = btn.parentElement;
    const wasOpen = item.classList.contains('open');
    document.querySelectorAll('.faq-item').forEach(function (x) { x.classList.remove('open'); });
    if (!wasOpen) item.classList.add('open');
  });
});

/* 8. Le bouton Rechercher envoie vers index.php?page=legacy/recherche */
document.getElementById('search-form').addEventListener('submit', function (e) {
  e.preventDefault();
  const q = encodeURIComponent(document.getElementById('dest').value);
  window.location.href = 'index.php?page=legacy/recherche?q=' + q;
});
